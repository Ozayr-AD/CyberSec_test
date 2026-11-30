<?php
if (!defined('SITE')) { http_response_code(404); exit; }
/** Small bilingual copy helper for English and Hungarian routes. */
function site_locale(): string
{
  return 'en';
}

function site_text(string $english, string $hungarian): string
{
  return site_locale() === 'hu' ? $hungarian : $english;
}
