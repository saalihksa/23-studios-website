<?php
$lang = $_GET['lang'] ?? '';
$target = '/contact';
if ($lang) $target .= '?lang=' . urlencode($lang);
header('Location: ' . $target, true, 301);
exit;
