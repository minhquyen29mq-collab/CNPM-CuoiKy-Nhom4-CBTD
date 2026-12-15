<?php
declare(strict_types=1);

/**
 * Đọc oracle (kết quả mong đợi) độc lập với thuật toán đang được kiểm tra.
 * Lỗi dữ liệu phải làm hỏng lần chạy, kể cả khi chọn một ca riêng lẻ.
 */
function outputCases(): array
{
    $json = file_get_contents(__DIR__ . '/cases.json');
    if ($json === false) { throw new RuntimeException('Không đọc được cases.json'); }
    // Một số trình soạn thảo Windows lưu UTF-8 có BOM.
    if (str_starts_with($json, "\xEF\xBB\xBF")) { $json = substr($json, 3); }
    $rows = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($rows) || !array_is_list($rows) || !$rows) {
        throw new RuntimeException('cases.json phải là danh sách có dữ liệu.');
    }
    $cases = [];
    foreach ($rows as $i => $row) {
        if (!is_array($row) || count($row) !== 5) {
            throw new RuntimeException('Mỗi ca cần đúng 5 trường. Kiểm tra mục ' . ($i + 1));
        }
        $id = $row['id'] ?? null;
        if (!is_string($id) || !preg_match('/^[A-E][0-9]{2}$/D', $id) || isset($cases[$id])
            || !is_string($row['name'] ?? null) || trim($row['name']) === ''
            || !is_string($row['actual'] ?? null) || !is_string($row['reference'] ?? null)
            || !is_bool($row['expected'] ?? null)) {
            throw new RuntimeException('Kiểm tra kiểu dữ liệu hoặc mã trùng ở mục ' . ($i + 1));
        }
        $cases[$id] = $row;
    }
    // Không để việc xóa nhầm một dòng làm cả bộ test có vẻ vẫn đạt.
    foreach (range('A', 'E') as $group) {
        foreach (range(1, 10) as $n) {
            $id = sprintf('%s%02d', $group, $n);
            if (!isset($cases[$id])) {
                throw new RuntimeException('Thiếu ca bắt buộc ' . $id);
            }
        }
    }
    // Buộc duyệt đến phần tử thứ 1024. Không tính expected từ hàm đang xét.
    $prefix = str_repeat("x\t", 1023);
    $reference = str_repeat("x ", 1023) . '7';
    $cases['F01'] = ['id'=>'F01', 'name'=>'1 024 phần tử, cuối bằng nhau',
        'actual'=>$prefix . '07', 'reference'=>$reference, 'expected'=>true];
    $cases['F02'] = ['id'=>'F02', 'name'=>'1 024 phần tử, sai ở cuối',
        'actual'=>$prefix . '8', 'reference'=>$reference, 'expected'=>false];
    return $cases;
}

function showValue(mixed $value): string
{
    $text = json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    if (strlen($text) <= 120) { return $text; }
    $ascii = json_encode($value, JSON_THROW_ON_ERROR);
    return substr($ascii, 0, 54) . ' ... ' . substr($ascii, -48);
}

// Dùng chung cho dòng lệnh và bản trình diễn. PHPUnit gọi trực tiếp hàm gốc.
function checkOutput(array $case): array
{
    $observed = outputs_match($case['actual'], $case['reference']);
    return [$observed, $observed === $case['expected']];
}

// Kiểm tra bổ sung. Tự chọn 8 chuỗi rồi gán nhóm bằng tay trước khi chạy.
// Các nhóm số ở đây cách xa ngưỡng sai số. Không áp dụng bắc cầu cho số gần nhau.
function gridCases(): array
{
    $samples = [
        ['5', 'five'], ['005', 'five'], ['5.0', 'five'], ['6', 'six'],
        ['YES', 'upper'], ['yes', 'lower'], ['A B', 'pair'], ["A\tB", 'pair'],
    ];
    $cases = [];
    foreach ($samples as $i => [$left, $groupLeft]) {
        foreach ($samples as $j => [$right, $groupRight]) {
            $id = 'G' . ($i + 1) . ($j + 1);
            $cases[$id] = [
                'id' => $id, 'name' => showValue($left) . ' / ' . showValue($right),
                'actual' => $left, 'reference' => $right,
                'expected' => $groupLeft === $groupRight,
            ];
        }
    }
    return $cases;
}
