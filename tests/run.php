<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/judge/utils.php';
require_once __DIR__ . '/data.php';

try {
    if ($argc === 5 && $argv[1] === '--try' && in_array($argv[4], ['true','false'], true)) {
        $cases = ['LIVE' => [
            'name'=>'Dữ liệu nhập trực tiếp', 'actual'=>$argv[2], 'reference'=>$argv[3],
            'expected'=>$argv[4] === 'true',
        ]];
    } elseif ($argc === 2 && $argv[1] === '--grid') {
        $cases = gridCases();
    } elseif ($argc === 1 || ($argc === 3 && $argv[1] === '--id')) {
        $cases = outputCases();
        if ($argc === 3) {
            $id = strtoupper($argv[2]);
            if (!isset($cases[$id])) { throw new InvalidArgumentException("Không có mã $id."); }
            $cases = [$id => $cases[$id]];
        }
    } else {
        throw new InvalidArgumentException('Dùng php tests/run.php [--id A05 | --grid | --try "0.00001" "0" true]');
    }
    $pass = $fail = 0;
    foreach ($cases as $id => $case) {
        [$observed, $ok] = checkOutput($case);
        if ($ok) { ++$pass; } else { ++$fail; }
        printf("%s %-4s expected=%-5s observed=%-5s %s\n", $ok ? 'PASS' : 'FAIL',
            $id, showValue($case['expected']), showValue($observed), $case['name']);
        if (!$ok || count($cases) === 1) {
            echo '     actual=', showValue($case['actual']),
                 ' reference=', showValue($case['reference']), PHP_EOL;
        }
    }
    printf("TOTAL=%d PASS=%d FAIL=%d\n", count($cases), $pass, $fail);
    exit($fail === 0 ? 0 : 1);
} catch (Throwable $error) {
    fwrite(STDERR, 'ERROR ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
