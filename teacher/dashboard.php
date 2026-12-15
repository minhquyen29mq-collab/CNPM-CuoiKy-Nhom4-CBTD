<?php
// =============================================
// TRANG CHỦ GIÁO VIÊN: tổng quan + việc cần làm
// Mục "Sắp hết hạn": "Đã nộp x/y" với y = số học sinh của CÁC LỚP ĐƯỢC GIAO bài đó
//   (cộng học sinh đã nộp nhưng lớp đã bị bỏ khỏi bài, để x không lớn hơn y) - giống submissions.php
// Yêu cầu CSDL: bảng assignment_classes (đã có trong chamdiem.sql)
// PHÂN QUYỀN: mọi số liệu trên trang (số lớp, học sinh, bài tập, bài nộp, cần chấm tay, sắp hết hạn,
//   thiếu test case, bài nộp gần đây) chỉ tính trên BÀI TẬP DO MÌNH TẠO và học sinh thuộc các LỚP MÌNH PHỤ TRÁCH.
//   Quản trị viên: tất cả. (Các hàm loc_lop_sql / loc_bai_tap_sql nằm trong includes/auth.php)
// =============================================
require_once __DIR__ . '/../includes/auth.php';
require_role('teacher');

$now = date('Y-m-d H:i:s');   // dùng giờ PHP để thống nhất với các trang khác

// ---- Số liệu tổng quan (1 truy vấn) ----
$tk = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM classes c WHERE " . loc_lop_sql('c.id') . ") AS so_lop,
        (SELECT COUNT(*) FROM users u WHERE u.role='student' AND " . loc_lop_sql('u.class_id') . ") AS so_hs,
        (SELECT COUNT(*) FROM assignments a WHERE " . loc_bai_tap_sql('a.created_by') . ") AS so_bai,
        (SELECT COUNT(*) FROM submissions s
           JOIN assignments a2 ON a2.id = s.assignment_id
           JOIN users us ON us.id = s.student_id AND us.role = 'student'
          WHERE " . loc_bai_tap_sql('a2.created_by') . " AND " . loc_lop_sql('us.class_id') . ") AS so_da_nop"
)->fetch();
$so_hs = (int)$tk['so_hs'];

// ---- Bài chấm tay đang chờ giáo viên chấm ----
$cho_cham = $pdo->query(
    "SELECT s.id AS submission_id, s.submitted_at, a.title, u.fullname, c.name AS ten_lop
     FROM submissions s
     JOIN assignments a ON a.id = s.assignment_id AND a.grading_mode = 'manual'
     JOIN users u       ON u.id = s.student_id
     LEFT JOIN classes c ON c.id = u.class_id
     LEFT JOIN manual_grades mg ON mg.assignment_id = s.assignment_id AND mg.student_id = s.student_id
     WHERE mg.id IS NULL
       AND " . loc_bai_tap_sql('a.created_by') . " AND " . loc_lop_sql('u.class_id') . "
     ORDER BY s.submitted_at ASC"
)->fetchAll();   // cũ nhất lên trước để chấm theo thứ tự nộp

// ---- Bài tập sắp hết hạn trong 7 ngày tới (chưa khóa) ----
// so_nop    : số học sinh đã nộp
// so_hs_giao: số học sinh được giao bài = học sinh của các lớp được giao
//             + học sinh đã nộp nhưng lớp không (còn) được giao
// so_lop    : số lớp được giao bài
$stmt = $pdo->prepare(
    "SELECT a.id, a.title, a.deadline,
            (SELECT COUNT(*) FROM submissions s
               JOIN users us ON us.id = s.student_id AND us.role = 'student'
              WHERE s.assignment_id = a.id AND " . loc_lop_sql('us.class_id') . ") AS so_nop,
            ((SELECT COUNT(*) FROM assignment_classes ac
                JOIN users u ON u.class_id = ac.class_id AND u.role = 'student'
               WHERE ac.assignment_id = a.id AND " . loc_lop_sql('ac.class_id') . ")
             +
             (SELECT COUNT(*) FROM submissions s2
                JOIN users u2 ON u2.id = s2.student_id AND u2.role = 'student'
               WHERE s2.assignment_id = a.id
                 AND NOT EXISTS (SELECT 1 FROM assignment_classes ac2
                                  WHERE ac2.assignment_id = a.id AND ac2.class_id = u2.class_id)
                 AND " . loc_lop_sql('u2.class_id') . ")
            ) AS so_hs_giao,
            (SELECT COUNT(*) FROM assignment_classes ac3 WHERE ac3.assignment_id = a.id AND " . loc_lop_sql('ac3.class_id') . ") AS so_lop
     FROM assignments a
     WHERE a.is_locked = 0 AND a.deadline > ? AND a.deadline <= DATE_ADD(?, INTERVAL 7 DAY)
       AND " . loc_bai_tap_sql('a.created_by') . "
     ORDER BY a.deadline"
);
$stmt->execute([$now, $now]);
$sap_het_han = $stmt->fetchAll();

// ---- Bài chấm tự động còn mở nhưng chưa có test case ----
$thieu_test = $pdo->query(
    "SELECT a.id, a.title FROM assignments a
     WHERE a.grading_mode = 'auto' AND a.is_locked = 0 AND " . loc_bai_tap_sql('a.created_by') . "
       AND NOT EXISTS (SELECT 1 FROM testcases t WHERE t.assignment_id = a.id)
     ORDER BY a.created_at DESC"
)->fetchAll();

// ---- Bài nộp gần đây ----
$gan_day = $pdo->query(
    "SELECT s.id AS submission_id, s.submitted_at, a.title, a.grading_mode,
            u.fullname, c.name AS ten_lop,
            mg.score AS diem_tay,
            (SELECT SUM(r.earned_points) FROM submission_results r WHERE r.submission_id = s.id) AS diem_tu_dong
     FROM submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN users u       ON u.id = s.student_id
     LEFT JOIN classes c ON c.id = u.class_id
     LEFT JOIN manual_grades mg ON mg.assignment_id = s.assignment_id AND mg.student_id = s.student_id
     WHERE " . loc_bai_tap_sql('a.created_by') . " AND " . loc_lop_sql('u.class_id') . "
     ORDER BY s.submitted_at DESC
     LIMIT 8"
)->fetchAll();

$fmt = fn($n) => rtrim(rtrim(number_format((float)$n, 2), '0'), '.');

if (!function_exists('con_lai')) {
    function con_lai($deadline) {
        $s = strtotime($deadline) - time();
        if ($s > 86400) return floor($s / 86400) . ' ngày';
        return floor($s / 3600) . ' giờ ' . floor($s % 3600 / 60) . ' phút';
    }
}

$page_title = 'Trang chủ';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<?php require __DIR__ . '/../includes/dashboard_intro.php'; ?>

<!-- CẢNH BÁO: BÀI CHƯA CÓ TEST CASE -->
<?php if ($thieu_test): ?>
<div class="alert alert-warning">
    <strong>Bài chấm tự động chưa có test case:</strong>
    <?php foreach ($thieu_test as $i => $t): ?>
        <?= $i ? ', ' : '' ?><a href="/chamdiem/teacher/testcases.php?assignment_id=<?= $t['id'] ?>">
            <?= htmlspecialchars($t['title']) ?></a>
    <?php endforeach; ?>
    — học sinh nộp bài sẽ không có điểm.
</div>
<?php endif; ?>

<!-- THẺ SỐ LIỆU TỔNG QUAN HIỆN ĐẠI -->
<div class="ui-stats">
    <a class="ui-stat ui-stat-blue" href="<?= BASE_URL ?>/teacher/classes.php">
        <span class="ui-stat-icon"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#cap"></use></svg></span>
        <span class="ui-stat-data"><strong><?= $tk['so_lop'] ?></strong><small>Lớp học</small></span>
    </a>

    <!-- Học sinh -->
    <a class="ui-stat ui-stat-green" href="<?= BASE_URL ?>/teacher/students.php">
        <span class="ui-stat-icon"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#bi-people"></use></svg></span>
        <span class="ui-stat-data"><strong><?= $so_hs ?></strong><small>Học sinh</small></span>
    </a>

    <!-- Bài tập -->
    <a class="ui-stat ui-stat-orange" href="<?= BASE_URL ?>/teacher/assignments.php">
        <span class="ui-stat-icon"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#bi-journal-code"></use></svg></span>
        <span class="ui-stat-data"><strong><?= $tk['so_bai'] ?></strong><small>Bài tập</small></span>
    </a>

    <!-- Bài đã nộp -->
    <a class="ui-stat ui-stat-purple" href="<?= BASE_URL ?>/teacher/submissions.php">
        <span class="ui-stat-icon"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#bi-inbox"></use></svg></span>
        <span class="ui-stat-data"><strong><?= $tk['so_da_nop'] ?></strong><small>Bài đã nộp</small></span>
    </a>
</div>

<div class="row dashboard-tasks">
    <!-- CẦN CHẤM TAY -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100"><div class="card-body">
            <h5 class="card-title"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#bi-check2-square"></use></svg> 
                Cần chấm
                <span class="badge bg-<?= $cho_cham ? 'danger' : 'success' ?>"><?= count($cho_cham) ?></span>
            </h5>
            <?php if ($cho_cham): ?>
                <ul class="list-group list-group-flush">
                <?php foreach (array_slice($cho_cham, 0, 6) as $r): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <?= htmlspecialchars($r['fullname']) ?>
                            <span class="text-muted">(<?= htmlspecialchars($r['ten_lop'] ?? '-') ?>)</span>
                            <div class="small text-muted">
                                <?= htmlspecialchars($r['title']) ?> · <?= date('d/m H:i', strtotime($r['submitted_at'])) ?>
                            </div>
                        </div>
                        <a class="btn btn-sm btn-info"
                           href="/chamdiem/teacher/view_submission.php?submission_id=<?= $r['submission_id'] ?>">Chấm</a>
                    </li>
                <?php endforeach; ?>
                </ul>
                <?php if (count($cho_cham) > 6): ?>
                    <p class="small text-muted mt-2 mb-0">… và <?= count($cho_cham) - 6 ?> bài khác.
                        <a href="/chamdiem/teacher/submissions.php">Xem theo bài tập</a></p>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-muted mb-0">Không có bài nào đang chờ chấm.</p>
            <?php endif; ?>
        </div></div>
    </div>

    <!-- SẮP HẾT HẠN -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100"><div class="card-body">
            <h5 class="card-title"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#clock"></use></svg> Sắp hết hạn (7 ngày tới)</h5>
            <?php if ($sap_het_han): ?>
                <ul class="list-group list-group-flush">
                <?php foreach ($sap_het_han as $r): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <a href="/chamdiem/teacher/assignment_submissions.php?assignment_id=<?= $r['id'] ?>">
                                <?= htmlspecialchars($r['title']) ?></a>
                            <div class="small text-muted">
                                <?php if ((int)$r['so_lop'] === 0 && (int)$r['so_hs_giao'] === 0): ?>
                                    <span class="text-danger">Chưa giao lớp nào</span>
                                <?php else: ?>
                                    Đã nộp <?= (int)$r['so_nop'] ?>/<?= (int)$r['so_hs_giao'] ?>
                                    (<?= (int)$r['so_lop'] ?> lớp)
                                <?php endif; ?>
                                · Hạn <?= date('d/m/Y H:i', strtotime($r['deadline'])) ?>
                            </div>
                        </div>
                        <span class="badge bg-danger"><?= con_lai($r['deadline']) ?></span>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted mb-0">Không có bài tập nào sắp đến hạn.</p>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<!-- BÀI NỘP GẦN ĐÂY -->
<section class="ui-recent" aria-labelledby="recent-title">
    <div class="ui-recent-title">
        <h2 id="recent-title"><svg class="ui-icon" aria-hidden="true"><use href="<?= BASE_URL ?>/assets/img/icons.svg#bi-journal-code"></use></svg> Bài nộp gần đây</h2>
        <a href="<?= BASE_URL ?>/teacher/submissions.php">Xem tất cả <span aria-hidden="true">→</span></a>
    </div>
<div class="table-scroll" role="region" aria-label="Bài nộp gần đây" tabindex="0">
<table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
        <tr><th>Học sinh</th><th>Lớp</th><th>Bài tập</th><th>Nộp lúc</th><th>Điểm</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($gan_day as $r):
        $diem = $r['diem_tay'] ?? $r['diem_tu_dong'];
    ?>
        <tr>
            <td><?= htmlspecialchars($r['fullname']) ?></td>
            <td><?= htmlspecialchars($r['ten_lop'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['title']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['submitted_at'])) ?></td>
            <td>
                <?php if ($diem !== null): ?>
                    <strong><?= $fmt($diem) ?></strong>
                    <?php if ($r['diem_tay'] !== null): ?><span class="badge bg-warning text-dark">Chấm tay</span><?php endif; ?>
                <?php elseif ($r['grading_mode'] === 'manual'): ?>
                    <span class="badge bg-danger">Chưa chấm</span>
                <?php else: ?>
                    <span class="text-muted">Chưa có kết quả</span>
                <?php endif; ?>
            </td>
            <td><a class="btn btn-sm btn-primary"
                   href="/chamdiem/teacher/view_submission.php?submission_id=<?= $r['submission_id'] ?>">Xem / Chấm</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$gan_day): ?>
        <tr><td colspan="6" class="text-center text-muted">Chưa có bài nộp nào.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>