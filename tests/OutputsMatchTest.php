<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/judge/utils.php';
require_once __DIR__ . '/data.php';

#[CoversFunction('outputs_match')]
final class OutputsMatchTest extends TestCase
{
    // Arrange. Mỗi hàng cung cấp hai chuỗi và một dự đoán boolean độc lập.
    public static function cases(): iterable
    {
        foreach (outputCases() as $id => $case) {
            yield $id . ' ' . $case['name'] => [
                $case['actual'], $case['reference'], $case['expected']
            ];
        }
    }

    #[DataProvider('cases')]
    public function testOutputsMatch(string $actual, string $reference, bool $expected): void
    {
        // Act. Chỉ hai chuỗi đi vào hàm của ứng dụng.
        $observed = outputs_match($actual, $reference);

        // Assert. FAIL nếu sai giá trị hoặc sai kiểu (ví dụ số 1 thay cho true).
        self::assertSame($expected, $observed, sprintf(
            'Học sinh in %s | Đáp án %s | Kỳ vọng %s | Hàm trả %s',
            showValue($actual), showValue($reference), showValue($expected), showValue($observed)
        ));
    }
}
