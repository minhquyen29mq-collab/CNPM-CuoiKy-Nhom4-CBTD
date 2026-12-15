<?php
$current = basename($_SERVER['PHP_SELF']);
$base    = defined('BASE_URL') ? BASE_URL : '/chamdiem';

if (!function_exists('nav_active')) {
    function nav_active($pages) {
        global $current;
        return in_array($current, (array)$pages, true) ? 'active' : '';
    }
}

$la_quan_tri = !empty($u['is_admin']);

// Mỗi mục: [nhãn, icon, đường dẫn, các file thuộc mục này]
if ($u['role'] === 'teacher') {
    $menu = [
        ['Trang chủ',         'house',           'teacher/dashboard.php',   ['dashboard.php']],
        ['Quản lý lớp',           'bi-people',         'teacher/classes.php',     ['classes.php', 'students.php', 'import.php']],
        ['Quản lý bài tập',           'bi-journal-code',   'teacher/assignments.php', ['assignments.php', 'testcases.php']],
        ['Xem bài nộp',           'bi-inbox',          'teacher/submissions.php', ['submissions.php', 'assignment_submissions.php', 'view_submission.php']],
        ['Thống kê báo cáo',           'bi-bar-chart',      'teacher/reports.php',     ['reports.php', 'export_grades.php']],
    ];
    if ($la_quan_tri) {
        $menu[] = ['Quản lý giáo viên', 'bi-shield-check', 'teacher/teachers.php', ['teachers.php']];
    }
    $nhan_vai_tro = $la_quan_tri ? 'Quản trị viên' : 'Giáo viên';
} else {
    $menu = [
        ['Trang chủ',         'house',           'student/dashboard.php',   ['dashboard.php']],
        ['Bài tập của tôi',           'bi-journal-code',   'student/assignments.php', ['assignments.php', 'view_assignment.php']],
        ['Kết quả',           'bi-check2-square',  'student/results.php',     ['results.php']],
    ];
    $nhan_vai_tro = 'Học sinh';
}
?>
<aside id="sidebar" class="ui-sidebar">
    <div class="sidebar-head">
        <a class="ui-brand sidebar-brand" href="<?= $base ?>/index.php">
            <span class="ui-brand-icon"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#cap"></use></svg></span>
            <span>Chấm điểm<br> Tin học<small aria-hidden="true"></small></span>
        </a>
        <button id="menu-toggle" class="menu-toggle" type="button" hidden aria-controls="menu-links" aria-expanded="true">
            <svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#menu"></use></svg> Danh mục
        </button>
    </div>
    <nav id="menu-links" class="ui-navigation" aria-label="Điều hướng chính">
        <?php foreach ($menu as [$label, $icon, $path, $pages]): ?>
            <a class="ui-nav-link <?= nav_active($pages) ?>" <?= nav_active($pages) ? 'aria-current="location"' : '' ?> href="<?= $base ?>/<?= $path ?>">
                <svg class="ui-icon" aria-hidden="true"><use href="<?= $base ?>/assets/img/icons.svg#<?= $icon ?>"></use></svg>
                <span><?= $label ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>
<script src="<?= $base ?>/assets/js/navigation.js"></script>
<div class="ui-main">
    <header class="ui-topbar">
        <details class="ui-account-menu">
            <summary class="ui-account">
                <span class="ui-avatar"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#person"></use></svg></span>
                <span><?= htmlspecialchars($nhan_vai_tro) ?></span>
                <svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#down"></use></svg>
            </summary>
            <div class="ui-account-dropdown">
                <strong><?= htmlspecialchars($u['fullname']) ?></strong>
                <div class="small text-muted"><?= htmlspecialchars($nhan_vai_tro) ?></div>
                <hr class="my-2">
                <a class="dropdown-item" href="<?= $base ?>/change_password.php"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#bi-key"></use></svg> Đổi mật khẩu</a>
                <a class="dropdown-item text-danger" href="<?= $base ?>/logout.php"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#bi-box-arrow-right"></use></svg> Đăng xuất</a>
            </div>
        </details>
    </header>
    <main class="app-content" id="main-content" tabindex="-1">
