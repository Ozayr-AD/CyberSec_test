<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
/**
 * Decorative icons for research areas. data/research.json refers to them by
 * their key ("ai", "cloud", ...); the markup stays here, not in the data file.
 */
function research_icon(string $key): string
{
  $icons = [
    'ai' => '<span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 8v24M8 15l12 5 12-5M8 27l12-7 12 7"/><circle cx="20" cy="8" r="3"/><circle cx="8" cy="15" r="3"/><circle cx="32" cy="15" r="3"/><circle cx="8" cy="27" r="3"/><circle cx="20" cy="20" r="3"/><circle cx="32" cy="27" r="3"/><circle cx="20" cy="32" r="3"/></svg></span>',
    'cloud' => '<span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M11 29h19a6 6 0 0 0 .4-12A10 10 0 0 0 11 16a6.5 6.5 0 0 0 0 13Z"/></svg></span>',
    'blockchain' => '<span class="research-icon research-bitcoin" aria-hidden="true">₿</span>',
    'crypto' => '<span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><rect x="10" y="18" width="20" height="15" rx="3"/><path d="M14 18v-5a6 6 0 0 1 12 0v5M20 24v4"/></svg></span>',
    'math' => '<span class="research-icon research-math-icon" aria-hidden="true">∑</span>',
    'network' => '<span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 11v8M10 29l10-10 10 10M10 29h20"/><circle cx="20" cy="8" r="3"/><circle cx="10" cy="31" r="3"/><circle cx="20" cy="19" r="3"/><circle cx="30" cy="31" r="3"/></svg></span>',
  ];
  return $icons[$key] ?? '';
}
