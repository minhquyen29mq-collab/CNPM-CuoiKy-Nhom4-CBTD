<section class="ui-hero">
    <div class="ui-hero-copy">
        <div class="ui-welcome">Xin chào,</div>
        <h1><?= htmlspecialchars($nhan_vai_tro) ?></h1>
        <?php if ($u['role'] === 'teacher'): ?>
            <p>Tổng quan hệ thống chấm điểm tự động môn Tin học</p>
            <a class="hero-link" href="<?= BASE_URL ?>/teacher/submissions.php">Xem bài nộp <span aria-hidden="true">→</span></a>
        <?php else: ?>
            <p>Theo dõi bài tập, hạn nộp và kết quả của bạn.</p>
            <a class="hero-link" href="<?= BASE_URL ?>/student/assignments.php">Xem tất cả bài tập <span aria-hidden="true">→</span></a>
        <?php endif; ?>
    </div>
</section>
