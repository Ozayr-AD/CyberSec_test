<?php

$newsJson = file_get_contents(__DIR__ . '/news-data.json');
$decodedNewsItems = is_string($newsJson) ? json_decode($newsJson, true) : null;
$newsItems = is_array($decodedNewsItems) ? $decodedNewsItems : [];

// Keep homepage highlights and the news archive in date order.
usort($newsItems, static function (array $a, array $b): int {
    return strcmp((string) ($b['date_value'] ?? ''), (string) ($a['date_value'] ?? ''));
});
