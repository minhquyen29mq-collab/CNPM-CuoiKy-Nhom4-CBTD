<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

// Mỗi lần chỉ thay một biểu thức trên bản sao trong thư mục tạm.
// Một lỗi cú pháp, thiếu dữ liệu hay lỗi khởi chạy KHÔNG tính là phát hiện đột biến.
function runCopy(string $folder, string $code, int $count): array
{
    if (file_put_contents($folder . '/judge/utils.php', $code) !== strlen($code)) {
        throw new RuntimeException('Không ghi được bản sao.');
    }
    $child = proc_open([PHP_BINARY, $folder . '/tests/run.php'],
        [0=>STDIN, 1=>['pipe', 'w'], 2=>STDERR], $pipes, $folder);
    if (!is_resource($child)) { throw new RuntimeException('Không mở được PHP con.'); }
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $status = proc_close($child);
    preg_match_all('/^FAIL ([A-F][0-9]{2}) /m', $output, $fails);
    if (!preg_match('/^TOTAL=(\d+) PASS=(\d+) FAIL=(\d+)\s*$/m', $output, $sum)
        || (int)$sum[1] !== $count || (int)$sum[2]+(int)$sum[3] !== $count
        || (int)$sum[3] !== count($fails[1]) || $status !== (int)((int)$sum[3] > 0)) {
        throw new RuntimeException('Lỗi thực thi hoặc số ca không khớp.');
    }
    return $fails[1];
}

require_once __DIR__ . '/data.php';
$tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cnpm4_' . bin2hex(random_bytes(10));
$exitCode = 2;
try {
    $count = count(outputCases());
    $code = file_get_contents(dirname(__DIR__) . '/judge/utils.php');
    $sig = 'function outputs_match($actual, $expected) {';
    $edits = [
        'M01' => [$sig, $sig . ' return true;', 'Luôn chấp nhận'],
        'M02' => [$sig, $sig . ' return false;', 'Luôn từ chối'],
        'M03' => ['<= 1e-5', '< 1e-5', 'Loại hai đầu biên'],
        'M04' => ['<= 1e-5', '<= 1e-4', 'Nới ngưỡng lên mười lần'],
        'M05' => ['abs((float)$a - (float)$e)', '((float)$a - (float)$e)', 'Bỏ trị tuyệt đối'],
        'M06' => ['is_numeric($a) && is_numeric($e)', 'is_numeric($a) || is_numeric($e)', 'Chỉ cần một bên là số'],
        'M07' => ['if ($a === $e) continue;', 'if ($a === $e) return true;', 'Dừng ở cặp đầu khớp'],
        'M08' => ['if ($a === $e) continue;', 'if (strcasecmp($a, $e) === 0) continue;', 'Bỏ phân biệt hoa thường'],
        'M09' => ['count($act_tokens) !== count($exp_tokens)', 'count($act_tokens) < count($exp_tokens)', 'Bỏ qua phần thừa'],
        'M10' => ['<= 1e-5) continue;', '<= 1e-5) return true;', 'Dừng ngay khi hai số gần nhau'],
    ];
    if (!mkdir($tmp, 0700) || !mkdir($tmp . '/judge') || !mkdir($tmp . '/tests')) {
        throw new RuntimeException('Không tạo được thư mục tạm.');
    }
    foreach (['run.php', 'cases.json', 'data.php'] as $file) {
        if (!copy(__DIR__ . '/' . $file, $tmp . '/tests/' . $file)) {
            throw new RuntimeException('Thiếu tệp ' . $file);
        }
    }
    if (runCopy($tmp, $code, $count)) {
        throw new RuntimeException('Bản gốc chưa đạt. Hãy chạy tests/run.php trước.');
    }
    echo "BASE PASS=$count\n";
    $caught = 0;
    foreach ($edits as $id => [$original, $replacement, $label]) {
        $mutated = str_replace($original, $replacement, $code, $replaced);
        if ($replaced !== 1) { throw new RuntimeException("$id cần đúng một vị trí thay đổi."); }
        $failures = runCopy($tmp, $mutated, $count);
        $caught += (int)(count($failures) > 0);
        printf("%s %s fails=%d first=%s %s\n", $id, $failures ? 'DETECTED' : 'SURVIVED',
            count($failures), $failures[0] ?? '-', $label);
    }
    echo 'DETECTED=' . $caught . '/' . count($edits) . PHP_EOL;
    $exitCode = $caught === count($edits) ? 0 : 1;
} catch (Throwable $e) {
    fwrite(STDERR, 'ERROR ' . $e->getMessage() . PHP_EOL);
} finally {
    foreach (['tests/run.php','tests/cases.json','tests/data.php','judge/utils.php'] as $file) {
        if (is_file($tmp . '/' . $file)) { unlink($tmp . '/' . $file); }
    }
    foreach (['/judge', '/tests', ''] as $dir) {
        if (is_dir($tmp . $dir)) { rmdir($tmp . $dir); }
    }
}
exit($exitCode);
