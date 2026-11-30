<?php
// Stops the folder from being listed in a browser; the attempt is logged as "blocked".
// The access log files here (access-YYYY-MM-DD.php) contain IP addresses: never commit or share them.
require __DIR__ . '/../includes/deny.php';
