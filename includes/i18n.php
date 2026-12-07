<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
/**
 * Language and URL helpers.
 *
 * English pages live in the site root (news.php), Hungarian pages in hu/
 * (hu/news.php). Each hu/ file only defines SITE_LOCALE and loads the root
 * page, so no URL rewriting or router is needed.
 */

function site_locale(): string
{
  return defined('SITE_LOCALE') && SITE_LOCALE === 'hu' ? 'hu' : 'en';
}

/** Returns the English or Hungarian text as-is (may contain trusted HTML). */
function site_text(string $english, string $hungarian): string
{
  return site_locale() === 'hu' ? $hungarian : $english;
}

/** Escapes text for HTML output. */
function e(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/** Returns the English or Hungarian plain text, escaped for HTML. */
function t(string $english, string $hungarian): string
{
  return e(site_text($english, $hungarian));
}

/** Web path of the site root, for example "/" or "/lab/". Always ends with "/". */
function site_base(): string
{
  static $base = null;
  if ($base !== null) return $base;
  $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/'));
  $directory = rtrim(str_replace('\\', '/', dirname($script)), '/');
  if (defined('SITE_URL_DEPTH')) {
    // includes/folder-guard.php runs from a subfolder such as assets/css/.
    for ($level = 0; $level < SITE_URL_DEPTH; $level++) {
      $directory = rtrim(str_replace('\\', '/', dirname($directory)), '/');
    }
  } elseif (basename($directory) === 'hu') {
    $directory = rtrim(str_replace('\\', '/', dirname($directory)), '/');
  }
  $directory = trim($directory, '/.');
  return $base = $directory === '' ? '/' : '/' . $directory . '/';
}

/** URL of a page in a given language, for example locale_url('hu', 'news.php'). */
function locale_url(string $locale, string $page = ''): string
{
  return site_base() . ($locale === 'hu' ? 'hu/' : '') . ltrim($page, '/');
}

/**
 * Public address of a page on SITE_ORIGIN, for canonical, hreflang and social links.
 * Unlike locale_url() it never contains the folder a test copy runs in.
 */
function public_url(string $locale, string $page = ''): string
{
  return SITE_ORIGIN . '/' . ($locale === 'hu' ? 'hu/' : '') . ltrim($page, '/');
}

/** URL of a page in the current language. */
function page_url(string $page = ''): string
{
  return locale_url(site_locale(), $page);
}

/** URL of a file in assets/ or another shared folder (never language specific). */
function asset_url(string $path): string
{
  return site_base() . ltrim($path, '/');
}

/** Cache-busting URL for a CSS or JS file under assets/. */
function versioned_asset_url(string $path): string
{
  $file = dirname(__DIR__) . '/' . ltrim($path, '/');
  $version = (string) (@filemtime($file) ?: 1);
  return asset_url($path) . '?v=' . rawurlencode($version);
}

/** "2026-06" or "2026-06-15" -> "June 2026" / "2026. június". */
function format_month(string $date): string
{
  if (!preg_match('/^(\d{4})-(\d{2})/', $date, $match)) return $date;
  $year = $match[1];
  $month = max(1, min(12, (int) $match[2]));
  $english = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  $hungarian = ['január', 'február', 'március', 'április', 'május', 'június', 'július', 'augusztus', 'szeptember', 'október', 'november', 'december'];
  return site_locale() === 'hu'
    ? $year . '. ' . $hungarian[$month - 1]
    : $english[$month - 1] . ' ' . $year;
}

/** Month name only: "June" / "június". */
function format_month_name(string $date): string
{
  $label = format_month($date);
  return site_locale() === 'hu'
    ? (string) preg_replace('/^\d{4}\.\s*/', '', $label)
    : (string) preg_replace('/\s+\d{4}$/', '', $label);
}

/** "2027-02-09" -> "9 February 2027" / "2027. február 9." */
function format_day(string $date): string
{
  if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $match)) return format_month($date);
  $day = (int) $match[3];
  return site_locale() === 'hu'
    ? format_month($date) . ' ' . $day . '.'
    : $day . ' ' . format_month($date);
}
