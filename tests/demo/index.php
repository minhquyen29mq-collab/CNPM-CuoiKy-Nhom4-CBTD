<?php
declare(strict_types=1);

// Chỉ phục vụ giao diện này bằng PHP CLI cục bộ. Không chạy mã do người xem nhập.
if (PHP_SAPI !== 'cli-server' || !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)) {
    http_response_code(404); exit;
}

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
require_once dirname(__DIR__, 2) . '/judge/utils.php';
require_once dirname(__DIR__) . '/data.php';

function h(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
// Cho phép nhập tab và các kiểu xuống dòng ngay trong cùng một ô.
function visible(string $text): string {
    return strtr($text, ["\\" => "\\\\", "\t" => "\\t", "\n" => "\\n", "\r" => "\\r"]);
}
function readField(string $key): string {
    $text = $_POST[$key] ?? null;
    if (!is_string($text) || strlen($text) > 16384 || !preg_match('//u', $text)) {
        throw new InvalidArgumentException('Mỗi ô cần là văn bản UTF-8, tối đa 16 384 byte.');
    }
    return strtr($text, ["\\\\" => "\\", "\\t" => "\t", "\\n" => "\n", "\\r" => "\r"]);
}
try {
    $cases = outputCases();
    $id = $_GET['id'] ?? 'A05';
    if (!is_string($id) || !isset($cases[$id])) {
        throw new InvalidArgumentException('Không có mã ca này.');
    }
    $original = $cases[$id];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!in_array($_POST['expected'] ?? null, ['true','false'], true)) {
            throw new InvalidArgumentException('Hãy chọn kỳ vọng true hoặc false.');
        }
        $cases[$id]['actual'] = readField('actual');
        $cases[$id]['reference'] = readField('reference');
        $cases[$id]['expected'] = $_POST['expected'] === 'true';
    }
    $selected = $cases[$id];
    $changed = $original !== $selected;
    $results = [];
    $pass = 0;
    foreach ($cases as $key => $case) {
        [$observed, $ok] = checkOutput($case);
        $results[$key] = [$observed, $ok];
        if ($ok) { $pass++; }
    }
    $total = count($cases);
    [$observed, $ok] = $results[$id];
    $fn = new ReflectionFunction('outputs_match');
    $lines = file($fn->getFileName());
    $source = implode('', array_slice($lines, $fn->getStartLine()-1, $fn->getEndLine()-$fn->getStartLine()+1));
} catch (Throwable $e) {
    http_response_code(400);
    echo '<meta charset="UTF-8"><h2>Không thể chạy bộ kiểm thử</h2><p>', h($e->getMessage()),
         '</p><a href="./">Đọc lại dữ liệu</a>'; exit;
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>So sánh đầu ra · Unit Test · Nhóm 4</title>
<link rel="stylesheet" href="style.css">
<script defer src="screen.js"></script>
</head>
<body>
<header><div class="wrap strip"><div class="brand"><svg width="27" height="27" viewBox="0 0 28 28" aria-hidden="true"><path d="M14 8 3 4v17l11 4 11-4V4L14 8v17" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="2"/><path d="m6 12 2 2 3-4m6 2 5-2m-5 6 5-2" stroke="#8fe4c2" stroke-width="2" fill="none"/></svg>Chấm điểm Tin học</div>
<div class="meta">CNPM 23SPT <span>NHÓM 4</span></div></div></header>
<main class="wrap">
<div class="head"><div><div class="eyebrow">KIỂM THỬ ĐƠN VỊ</div><h1>So sánh đầu ra</h1>
<p>Hàm <code>outputs_match()</code> trong <code>judge/utils.php</code></p></div>
<div class="stats" aria-label="Kết quả lần chạy gần nhất">
 <div><strong id="total"><?= $total ?></strong> Tổng số ca</div>
 <div class="pass"><strong id="passed"><?= $pass ?></strong> Đạt</div>
 <div class="<?= $total > $pass ? 'fail' : '' ?>"><strong id="failed"><?= $total - $pass ?></strong> Thất bại</div>
</div></div>
<div class="layout">
<aside class="card">
 <div class="sidehead"><h2>Danh sách ca</h2><button type="button" id="showFail" aria-pressed="false">Chỉ FAIL</button></div>
 <div class="search"><input type="search" id="search" placeholder="Tìm mã hoặc tên ca…" aria-label="Tìm ca kiểm thử"></div>
 <nav aria-label="Chọn một ca để thay dữ liệu">
 <?php foreach ($cases as $key => $row): ?>
 <a class="case" href="?id=<?= h($key) ?>" <?= $key === $id ? 'aria-current="true"' : '' ?> data-state="<?= $results[$key][1] ? 'pass':'fail' ?>"><b><?= h($key) ?></b><span><?= h($row['name']) ?></span><i title="<?= $results[$key][1] ? 'PASS':'FAIL' ?>"><?= $results[$key][1] ? '✓':'✕' ?></i></a>
 <?php endforeach; ?>
 <p id="empty" hidden>Không có ca phù hợp.</p>
 </nav>
</aside>
<section>
<form method="post" action="?id=<?= h($id) ?>" class="card edit" autocomplete="off">
 <div class="casehead"><b class="id"><?= h($id) ?></b><h2><?= h($selected['name']) ?></h2><span id="mode"><?= $changed ? 'Dữ liệu đã sửa' : 'Dữ liệu gốc' ?></span></div>
 <p class="tip">Thử đổi một ký tự ở ô đầu, giữ nguyên đáp án và kỳ vọng, rồi chạy lại.</p>
 <div class="values">
 <?php foreach (['actual'=>'Đầu ra học sinh','reference'=>'Đáp án của đề'] as $key => $label): ?>
 <label><?= $label ?> <small><?= $key ?></small>
 <textarea spellcheck="false" rows="2" id="<?= $key ?>" name="<?= $key ?>" placeholder="Chuỗi rỗng"><?= h(visible($selected[$key])) ?></textarea></label>
 <?php endforeach; ?>
 </div>
 <p class="hint">Dùng <code>\n</code> để xuống dòng, <code>\t</code> cho tab, <code>\r</code> cho CR và <code>\\</code> để nhập dấu gạch chéo ngược.</p>
 <div class="run"><label>Kỳ vọng của test <small>expected</small>
 <select name="expected" id="expected">
 <option value="true" <?= $selected['expected'] ? 'selected':'' ?>>true · Khớp</option>
 <option value="false" <?= !$selected['expected'] ? 'selected':'' ?>>false · Không khớp</option>
 </select></label>
 <button type="submit" id="run">Chạy lại <?= $total ?> ca</button><a class="reset" href="?id=<?= h($id) ?>">Khôi phục</a></div>
 <div role="status" class="result <?= $ok ? 'pass':'fail' ?>" id="result">
 <div class="out"><b id="verdict"><?= $ok ? 'PASS':'FAIL' ?></b><div>Hàm trả về <strong id="observed"><?= h(showValue($observed)) ?></strong></div>
 <div>Kỳ vọng <strong id="want"><?= h(showValue($selected['expected'])) ?></strong></div></div>
 <p><?= $ok ? 'Kết quả thực tế trùng cả giá trị và kiểu với kỳ vọng.' : 'Kết quả thực tế khác kỳ vọng. Hãy đối chiếu lại dữ liệu và quy tắc so sánh.' ?></p>
 </div>
 <p class="pending" id="pending" hidden>Đã sửa dữ liệu. Chạy lại để cập nhật kết quả và tổng số ca đạt.</p>
 <p class="hint bottom">Chỉ thay ca đang chọn trong lần chạy này. Khôi phục hoặc chọn ca khác để đọc lại tệp gốc.</p>
</form>
<details class="card"><summary>Xem hàm PHP đang chạy</summary>
 <p>Đọc trực tiếp từ <code>judge/utils.php</code> · dòng <?= $fn->getStartLine() ?>–<?= $fn->getEndLine() ?>.</p>
 <pre><?= h($source) ?></pre></details>
</section>
</div>
<footer>PHP <?= h(PHP_VERSION) ?> &nbsp; / &nbsp; Dữ liệu từ tests/cases.json và tests/data.php &nbsp; / &nbsp; PHPUnit dùng cùng bộ ca trong tests/OutputsMatchTest.php.</footer>
</main></body></html>
