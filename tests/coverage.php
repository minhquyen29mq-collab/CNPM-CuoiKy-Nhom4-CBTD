<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

// Chạy khi có Xdebug ở chế độ coverage. Chỉ lấy dòng trong phạm vi hàm thật.
if (!function_exists('xdebug_start_code_coverage')
    || !in_array('coverage', xdebug_info('mode'), true)) {
    fwrite(STDERR, "Cần Xdebug 3 với xdebug.mode=coverage cho bước đo tùy chọn.\n");
    exit(2);
}
$source = realpath(__DIR__ . '/../judge/utils.php');
require_once __DIR__ . '/data.php';
$cases = outputCases();
xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);
require_once $source;
$wrong = [];
foreach ($cases as $id=>$case) {
    if (outputs_match($case['actual'], $case['reference']) !== $case['expected']) {
        $wrong[] = $id;
    }
}
$file = xdebug_get_code_coverage()[$source] ?? [];
xdebug_stop_code_coverage();
$fn = new ReflectionFunction('outputs_match');
$start = $fn->getStartLine();
$end = $fn->getEndLine();
$rows = array_filter($file['lines'] ?? [], static fn($hit, $n) =>
    $n >= $start && $n <= $end && $hit !== -2, ARRAY_FILTER_USE_BOTH);
$covered = count(array_filter($rows, static fn($hit) => $hit > 0));
printf("PHP %s, Xdebug %s, %d cases, %d failures\n", PHP_VERSION, phpversion('xdebug'), count($cases), count($wrong));
printf("judge/utils.php outputs_match lines %d-%d\n", $start, $end);
printf("Executable lines hit: %d/%d\n", $covered, count($rows));
foreach ($rows as $line=>$hit) {
    printf("L%-3d  %s\n", $line, $hit > 0 ? 'HIT' : 'MISS');
}
// Đếm riêng khối lệnh của hàm và hàm ẩn danh chuẩn hóa nằm bên trong.
$blocks = $visited = 0;
foreach ($file['functions'] ?? [] as $name => $info) {
    if ($name !== 'outputs_match' && !str_contains($name, '{closure')) { continue; }
    foreach ($info['branches'] as $b) {
        if ($b['line_start'] < $start || $b['line_start'] > $end) { continue; }
        $blocks++;
        $visited += (int)($b['hit'] > 0);
    }
}
printf("Basic blocks entered: %d/%d\n", $visited, $blocks);
if (empty($rows) || !$blocks) { exit(2); }
exit(!$wrong && $covered === count($rows) && $visited === $blocks ? 0 : 1);
