<?php

$newsJson = file_get_contents(__DIR__ . '/news-data.json');
$decodedNewsItems = is_string($newsJson) ? json_decode($newsJson, true) : null;
$newsItems = is_array($decodedNewsItems) ? $decodedNewsItems : [];
