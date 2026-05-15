<?php
$lang = $_GET['lang'] ?? '';
$target = '/services';
if ($lang) $target .= '?lang=' . urlencode($lang);
header('Location: ' . $target, true, 301);
exit;
