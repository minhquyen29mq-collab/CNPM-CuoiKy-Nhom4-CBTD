<?php
if (!function_exists('require_login')) {
    require_once __DIR__ . '/auth.php';
}
require_login();
$u = current_user();

$page_title = $page_title ?? 'Hệ thống chấm điểm tự động';
$base = defined('BASE_URL') ? BASE_URL : '/chamdiem';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page_title) ?> | Chấm điểm Tin học</title>
    <?php require __DIR__ . '/ui_assets.php'; ?>
</head>
<body>
<a class="skip-link" href="#main-content">Đến nội dung chính</a>
<div id="wrapper">