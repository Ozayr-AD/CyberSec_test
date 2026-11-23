<?php
require_once __DIR__ . '/auth/AdminAuth.php';
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  http_response_code(405);
  header('Allow: POST');
  exit('Method not allowed.');
}

AdminAuth::requireLogin();
if (!AdminAuth::validCsrfToken($_POST['csrf_token'] ?? null)) {
  http_response_code(403);
  exit('Request rejected. Refresh the page and try again.');
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '' && (parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . $host, PHP_URL_HOST))) {
  http_response_code(403);
  exit('Request rejected.');
}

$rawTitle = $_POST['title'] ?? null;
$rawHomeTitle = $_POST['home_title'] ?? null;
$category = $_POST['category'] ?? null;
$dateValue = $_POST['date_value'] ?? null;
if (!is_string($rawTitle) || !is_string($rawHomeTitle) || !is_string($category) || !is_string($dateValue)) {
  http_response_code(400);
  exit('Complete all update fields with valid values.');
}

$title = trim($rawTitle);
$homeTitle = trim($rawHomeTitle);
$allowedCategories = ['Publication', 'Community', 'Conference', 'Tools', 'Event', 'Other'];
$titleLength = preg_match_all('/./us', $title);
$homeTitleLength = preg_match_all('/./us', $homeTitle);
$parsedDate = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $dateValue)
  ? DateTimeImmutable::createFromFormat('!Y-m', $dateValue)
  : false;
$dateErrors = DateTimeImmutable::getLastErrors();
$validDate = $parsedDate !== false
  && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
  && $parsedDate->format('Y-m') === $dateValue;

if ($title === '' || $titleLength === false || $titleLength > 300) {
  http_response_code(400);
  exit('Enter a title with no more than 300 characters.');
}
if ($homeTitleLength === false || $homeTitleLength > 160) {
  http_response_code(400);
  exit('The homepage title must be 160 characters or fewer.');
}
if (!in_array($category, $allowedCategories, true)) {
  http_response_code(400);
  exit('Choose a valid category.');
}
if (!$validDate) {
  http_response_code(400);
  exit('Choose a valid month and year.');
}

$jsonPath = __DIR__ . '/includes/news-data.json';
$lockHandle = @fopen($jsonPath . '.lock', 'c');
if ($lockHandle === false || !flock($lockHandle, LOCK_EX)) {
  if (is_resource($lockHandle)) {
    fclose($lockHandle);
  }
  http_response_code(500);
  exit('The news feed is temporarily unavailable.');
}

try {
  $currentJson = file_get_contents($jsonPath);
  $items = is_string($currentJson) ? json_decode($currentJson, true, 512, JSON_THROW_ON_ERROR) : null;
  if (!is_array($items)) {
    throw new RuntimeException('The news feed is invalid.');
  }

  $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
  $baseId = ($slug !== '' ? $slug : 'update') . '-' . $dateValue;
  $newId = $baseId;
  $suffix = 2;
  $existingIds = array_column($items, 'id');
  while (in_array($newId, $existingIds, true)) {
    $newId = $baseId . '-' . $suffix++;
  }

  array_unshift($items, [
    'id' => $newId,
    'date' => $parsedDate->format('M Y'),
    'category' => $category,
    'title' => $title,
    'home_title' => $homeTitle !== '' ? $homeTitle : $title,
    'date_value' => $dateValue,
  ]);

  $updatedJson = json_encode(
    $items,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
  ) . PHP_EOL;
  if (file_put_contents($jsonPath, $updatedJson, LOCK_EX) === false) {
    throw new RuntimeException('Could not save the news update.');
  }
} catch (Throwable $exception) {
  flock($lockHandle, LOCK_UN);
  fclose($lockHandle);
  http_response_code(500);
  exit($exception instanceof JsonException
    ? 'The news feed is invalid and could not be updated.'
    : 'The news update could not be saved.');
}

flock($lockHandle, LOCK_UN);
fclose($lockHandle);
header('Location: ' . AdminAuth::baseUrl() . 'news.php?news_update=added', true, 303);
exit;
