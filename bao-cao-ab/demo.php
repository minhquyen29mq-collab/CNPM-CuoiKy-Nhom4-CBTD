<?php
declare(strict_types=1);
/**
 * Dữ liệu thử cho trang Thống kê báo cáo của Chấm điểm Tin học (CNPM 23SPT).
 * Chỉ dùng trên bản thực hành ở localhost. Không chạy bất cứ mã nào từ người dùng.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
ini_set('display_errors', 'stderr');
const CLASS_NAME = 'DEMO-TONG-AB';
const STATE_FILE = __DIR__ . '/du-lieu-mau.json';
const MARK = '[DEMO AB] ';
const TEST_DIR = 'uploads/testcases/';

function checkAB(bool $ok, string $message): void {
    if (!$ok) throw new RuntimeException($message);
}
function askAB(string $msg): string {
    echo $msg;
    $answer = fgets(STDIN);
    checkAB($answer !== false, 'Đã ngừng trước khi xác nhận.');
    return trim($answer);
}
function stmtAB(string $sql, array $args = []): PDOStatement {
    global $db;
    $st = $db->prepare($sql);
    $st->execute($args);
    return $st;
}
function valAB(string $sql, array $args = []): mixed {
    return stmtAB($sql, $args)->fetchColumn();
}
function putAB(string $sql, array $args): int {
    global $db;
    stmtAB($sql, $args);
    return (int)$db->lastInsertId();
}

// judge_submission mở giao dịch riêng. Dùng savepoint bên trong giao dịch của cả lô.
// Nếu Python lỗi, lô đang tạo sẽ được hoàn tác, không để lại nửa lớp.
final class BatchAB extends PDO {
    private bool $inner = false;
    public function beginTransaction(): bool {
        if (!parent::inTransaction()) return parent::beginTransaction();
        if ($this->inner) throw new LogicException('Giao dịch lồng quá sâu.');
        $this->exec('SAVEPOINT ab_judge');
        $this->inner = true;
        return true;
    }
    public function commit(): bool {
        if (!$this->inner) return parent::commit();
        $this->exec('RELEASE SAVEPOINT ab_judge');
        $this->inner = false;
        return true;
    }
    public function rollBack(): bool {
        if (!$this->inner) return parent::rollBack();
        $this->exec('ROLLBACK TO SAVEPOINT ab_judge');
        $this->inner = false;
        return true;
    }
    public function cancelAll(): void {
        if (parent::inTransaction()) parent::rollBack();
    }
}

// Chỉ hiện mã số và hướng xử lý. Bỏ chuỗi lỗi PDO vì có thể chứa thông tin tài khoản.
function dbProblemAB(?PDOException $err=null,string $output=''): string {
    $num=(int)($err?->errorInfo[1]??0);
    if (!$num && $err && preg_match('/^[0-9]{4}$/D',(string)$err->getCode())) $num=(int)$err->getCode();
    if (!$num && preg_match('/SQLSTATE\[[A-Z0-9]+\]\s*\[([0-9]{4})\]/',$output,$m)) $num=(int)$m[1];
    $label=$num ? "MySQL $num. " : "MySQL. ";
    return $label.match ($num) {
        2002,2003,2005 => 'Không liên lạc được với MySQL. Kiểm tra MySQL đang chạy, cổng hoặc socket mà PHP CLI sử dụng. Nếu website đang chạy, hãy dùng đúng PHP đi kèm website.',
        1045,1698 => 'MySQL đã phản hồi nhưng từ chối đăng nhập. Kiểm tra tài khoản, mật khẩu và máy chủ trong config/database.php của dự án. Không sửa mysql.php của gói chạy riêng.',
        1044 => 'Tài khoản chưa truy cập được CSDL của dự án. Kiểm tra quyền trên đúng CSDL cục bộ.',
        1049 => 'Không tìm thấy CSDL mà website chỉ định. Kiểm tra DB_NAME và máy chủ đang chạy. Không nhập lại SQL lên dữ liệu hiện có.',
        1142,1143,1227 => 'MySQL từ chối thao tác trên dữ liệu. Kiểm tra quyền đọc, thêm, cập nhật và xóa trong CSDL thực hành. Công cụ không cần tạo CSDL mới.',
        1040,1203,1226 => 'Đã chạm giới hạn kết nối. Đóng các lượt chạy khác rồi thử lại.',
        1146,1054 => 'Cấu trúc bảng của website khác phiên bản hỗ trợ. Không ghi đè CSDL hiện có.',
        2006,2013 => 'Mất kết nối giữa chừng. Kiểm tra máy chủ và tình trạng lớp mẫu trước khi thử lại.',
        default => 'Kiểm tra website có đăng nhập được bằng cấu hình hiện tại, dịch vụ MySQL và PHP CLI. Không gửi mật khẩu khi báo lỗi.'
    };
}

function loadProjectAB(): string {
    $roots = [dirname(__DIR__), dirname(__DIR__,2)];
    foreach ($roots as $dir) {
        if (is_file($dir.'/judge/judge.php') && is_file($dir.'/config/database.php')
            && is_file($dir.'/teacher/reports.php')) {
            checkAB(!is_file(dirname($dir,2).'/init.php') || !is_file(dirname($dir,2).'/mysql.php'),
                'Bạn đang ở gói chạy riêng. Hãy đưa bao-cao-ab vào thư mục chamdiem của website gốc, cạnh config và teacher.');
            return realpath($dir);
        }
    }
    throw new RuntimeException('Hãy đặt thư mục bao-cao-ab cạnh các thư mục judge và teacher trong dự án chamdiem.');
}
// Bản cũ dùng define trong database.php. Đọc khai báo tĩnh trước khi nạp mã
// kết nối. Không chạy database.php để thử xem có phải máy cục bộ hay không.
function localConfiguredHostAB(string $root): string {
    $path=$root.'/config/';
    $source=file_get_contents($path.'database.php');
    checkAB($source!==false,'Không đọc được config/database.php.');
    if (function_exists('token_get_all')) {
        $code='';
        foreach (token_get_all($source) as $part) {
            if (!is_array($part)) { $code.=$part; continue; }
            if (!in_array($part[0],[T_COMMENT,T_DOC_COMMENT],true)) $code.=$part[1];
        }
    } else {
        // PHP CLI tối giản có thể không kèm tokenizer.
        $code=preg_replace('~^\h*(?://|#)[^\r\n]*|/\*.*?\*/~ms','',$source);
    }
    if (str_contains($code,'database.example.php') && str_contains($code, '$settings[')) {
        checkAB(is_file($path.'database.example.php'),
            'Chính website yêu cầu database.example.php nhưng thiếu tệp này. Kiểm tra lại đúng thư mục website gốc.');
        $cfg=require $path.'database.example.php';
        if (is_file($path.'database.local.php')) $cfg=array_replace($cfg,require $path.'database.local.php');
        $host=$cfg['host']??'';
        $type='cấu hình tách tệp';
    } else {
        $count=preg_match_all('~(?:\bdefine\s*\(\s*["\x27]DB_HOST["\x27]\s*,\s*|\bconst\s+DB_HOST\s*=\s*)["\x27]([^"\x27]+)["\x27]\s*(?:\)|;)~i',$code,$matches);
        checkAB($count===1,'Chưa xác định được máy chủ từ config/database.php. Hãy chọn đúng thư mục website cục bộ.');
        $host=$matches[1][0];
        $type='cấu hình trực tiếp trong database.php';
    }
    checkAB(is_string($host) && in_array(strtolower($host),['127.0.0.1','localhost','::1'],true),
        'Cấu hình đang trỏ ra ngoài máy cục bộ. Chưa kết nối hoặc ghi dữ liệu. Chỉ sử dụng bản thực hành cục bộ.');
    fwrite(STDOUT,"Đã nhận $type.\n");
    return $host;
}
function copiedTextAB(string $name): string {
    global $root;
    $dir = realpath($root.'/'.TEST_DIR);
    $path = realpath($root.'/'.$name);
    checkAB($dir !== false && $path !== false && str_starts_with($path, $dir.DIRECTORY_SEPARATOR)
        && is_file($path) && filesize($path) <= 1048576, 'Thiếu tệp test hợp lệ trong uploads/testcases. Hãy dùng đề mẫu kèm sẵn.');
    $s = file_get_contents($path);
    checkAB($s !== false, 'Không đọc được test gốc.');
    return $s;
}
function pickAB(): array {
    echo "\nĐề Python đang có (nhập mã để sao chép đề và bộ test):\n";
    $choices = stmtAB("SELECT a.id,a.created_by,a.title,a.description,u.username,
            (SELECT COUNT(*) FROM testcases t WHERE t.assignment_id=a.id) n
            FROM assignments a JOIN users u ON a.created_by=u.id
            WHERE u.role='teacher' AND u.is_active=1 AND a.language='python' AND a.grading_mode='auto'
            ORDER BY a.id")->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
    foreach ($choices as $id=>$a) {
        printf("  %d | %s | %s | %d test\n",$id,preg_replace('/[\x00-\x1f]/u',' ',$a['title']),$a['username'],$a['n']);
    }
    $choice = askAB("Mã bài a + b có sẵn (Enter = dùng đề mẫu 5 test): ");
    $tests = [];
    if ($choice !== '') {
        checkAB(ctype_digit($choice) && isset($choices[(int)$choice]),'Mã bài Python không có trong danh sách.');
        $a = $choices[(int)$choice];
        checkAB((int)$a['n']>0,'Đề chưa có test. Chạy lại và nhấn Enter để dùng đề mẫu.');
        foreach (stmtAB("SELECT * FROM testcases WHERE assignment_id=? ORDER BY id", [(int)$choice]) as $t) {
            $in=copiedTextAB($t['input_file']); $out=copiedTextAB($t['output_file']);
            $values=preg_split('/\s+/',trim($in));
            checkAB(count($values)===2 && is_numeric($values[0]) && is_numeric($values[1])
                && is_numeric(trim($out)), 'Mỗi test cần đúng hai số a, b và một số đáp án. Có thể dùng đề mẫu khi chạy lại.');
            $tests[]=[$in,$out,$t['points'],$t['label'],$t['is_visible']];
        }
        checkAB(array_sum(array_column($tests,2))>0,'Tổng điểm của bộ test phải lớn hơn 0.');
        return [(int)$a['created_by'],$a['username'],MARK.mb_substr($a['title'],0,185,'UTF-8'),
            (string)$a['description'],$tests,(int)$choice];
    }
    $teachers=stmtAB("SELECT username,id FROM users WHERE role='teacher' AND is_active=1 ORDER BY is_admin, id")->fetchAll(PDO::FETCH_KEY_PAIR);
    checkAB((bool)$teachers,'Cần có sẵn một tài khoản giáo viên đang hoạt động.');
    echo 'Giáo viên: '.implode(', ',array_keys($teachers))."\n";
    $default=isset($teachers['giaovien'])?'giaovien':(string)array_key_first($teachers);
    $who=askAB("Tên đăng nhập giáo viên sẽ xem báo cáo (Enter = $default): ");
    if ($who==='') $who=$default;
    checkAB(isset($teachers[$who]),'Không tìm thấy giáo viên đã chọn.');
    $pairs=[[2,3],[7,0],[-7.5,4.25],[-4,-5],[0,0]];
    foreach ($pairs as $i=>[$a,$b]) {
        $tests[]=[$i===1 ? "$a\n$b\n" : "$a $b\n",($a+$b)."\n",2,['sample','normal','normal','corner','boundary'][$i],(int)($i===0)];
    }
    return [(int)$teachers[$who],$who,MARK.'Tính tổng 2 số a và b bất kỳ nhập từ bàn phím',
        'Đọc hai số a và b, cách nhau bởi dấu cách hoặc xuống dòng. Chỉ in tổng a + b. Ví dụ đầu vào 2 3, kết quả 5.',
        $tests,0];
}
function writeTestAB(string $name,string $value): void {
    global $root,$created;
    checkAB(!is_link($root.'/uploads'),'Thư mục uploads không được là liên kết ngoài.');
    $dir=$root.'/'.rtrim(TEST_DIR,'/');
    if (!is_dir($dir)) {
        checkAB(@mkdir($dir,0755,true) || is_dir($dir),'Không tạo được thư mục uploads/testcases. Kiểm tra quyền ghi của dự án.');
    }
    checkAB(!is_link($dir),'Đường dẫn tệp test không được là liên kết ngoài.');
    $path = $root.'/'.$name;
    $f=fopen($path,'xb');
    checkAB($f!==false, 'Không tạo được tệp test mới. Kiểm tra quyền ghi uploads/testcases.');
    $created[]=$path;
    $n=fwrite($f,$value);
    fclose($f);
    checkAB($n===strlen($value),'Không ghi đủ dữ liệu test.');
}
function makeAB(array $plan): array {
    [$owner,$teacher,$title,$desc,$tests,$origin]=$plan;
    $token=bin2hex(random_bytes(6));
    $yr=(int)date('Y') - ((int)date('n')<8 ? 1:0);
    $cid=putAB('INSERT INTO classes (name,school_year) VALUES (?,?)',[CLASS_NAME,$yr.'-'.($yr+1)]);
    stmtAB('INSERT INTO teacher_classes (teacher_id,class_id) VALUES (?,?)',[$owner,$cid]);
    $aid=putAB("INSERT INTO assignments(title,description,language,grading_mode,deadline,max_attempts,created_by)
        VALUES (?,?,'python','auto',DATE_ADD(NOW(), INTERVAL 30 DAY),3,?)",[$title,"Dữ liệu thực hành $token. Lớp ".CLASS_NAME.".\n".$desc,$owner]);
    stmtAB("INSERT INTO assignment_classes (assignment_id,class_id) VALUES (?,?)",[$aid,$cid]);
    $files=[];
    foreach ($tests as $k=>[$input,$output,$pts,$label,$show]) {
        $base=TEST_DIR."bcab_".$token."_".($k+1);
        foreach (['.inp'=>$input,'.out'=>$output] as $ext=>$text) {
            writeTestAB($base.$ext,$text);
            $files[$base.$ext]=hash('sha256',$text);
        }
        stmtAB("INSERT INTO testcases(assignment_id,input_file,output_file,points,label,is_visible) VALUES (?,?,?,?,?,?)",
            [$aid,$base.'.inp',$base.'.out',$pts,$label,$show]);
    }
    $students=[];
    // Các tài khoản mô phỏng bị khóa, không sử dụng mật khẩu chung đã biết.
    $hash=password_hash(bin2hex(random_bytes(24)),PASSWORD_DEFAULT);
    for ($n=1;$n<=20;$n++) {
        $idx=sprintf('%02d',$n);
        $students[$n]=putAB("INSERT INTO users(username,password,fullname,role,class_id,must_change_password,is_active)
            VALUES (?,?,?,'student',?,1,0)",["demoab_".$token."_".$idx,$hash,"Học sinh mẫu ".$idx,$cid]);
    }
    return compact('cid','aid','owner','teacher','token','origin','files','students','title');
}
function pythonAB(int $i): string {
    $expr=match(true) {
        $i<=6 || $i>16 => 'a + b',
        $i<=9 => 'a + abs(b)',
        $i<=12 => 'abs(a + b)',
        $i<=14 => 'a - b',
        $i===15 => 'a * b',
        default => 'a + b + 1',
    };
    return "from decimal import Decimal\nvalues = []\nwhile len(values) < 2:\n    values.extend(input().split())\na, b = map(Decimal, values)\nprint($expr)\n";
}
function submitAB(array $s,int $first,int $last): void {
    global $db;
    $num=(int)valAB("SELECT COUNT(*) FROM testcases WHERE assignment_id=?",[$s['aid']]);
    printf("Đang chấm %d bài × %d test bằng judge_submission() của dự án.\n",$last-$first+1,$num);
    for ($n=$first;$n<=$last;$n++) {
        $sid=putAB("INSERT INTO submissions(assignment_id,student_id,source_code,attempts)
            VALUES (?,?,?,1)",[$s['aid'],$s['students'][$n],pythonAB($n)]);
        printf("  HS %02d ... ",$n);
        $res=judge_submission($db,$sid);
        checkAB(is_array($res) && count($res['results'])===$num,'Bộ chấm trả thiếu kết quả.');
        $statuses=array_column($res['results'],'status');
        $bad=array_diff($statuses,['AC','WA']);
        checkAB(!$bad, 'Có lỗi chạy Python ('.implode(',',array_unique($bad)).'). Kiểm tra Python 3 trong config/judge_config.php.');
        checkAB($n!==1 || !in_array('WA',$statuses,true),
            'Lời giải a+b chưa khớp mọi test. Kiểm tra đúng đề, định dạng nhập/đáp án hoặc dùng đề mẫu kèm sẵn.');
        checkAB((int)valAB('SELECT COUNT(*) FROM submission_history WHERE submission_id=? AND attempt_no=1',[$sid])===1,'Thiếu bản ghi lịch sử nộp bài.');
        $max=array_sum(array_map(fn($r)=>$r['testcase']['points'],$res['results']));
        printf("%d/%d AC, %.2f/10\n",count(array_filter($statuses,fn($x)=>$x==='AC')),$num,$res['total']*10/$max);
        set_time_limit(0);
    }
}
// So dấu vân tay của toàn bộ phạm vi mẫu trước khi nộp thêm hoặc dọn.
// Phát hiện cả trường hợp người dùng dùng lại lớp/đề với tài khoản thật.
function signatureAB(array $s): string {
    global $root;
    $c=(int)$s['cid']; $a=(int)$s['aid']; $tag=$s['token'];
    checkAB($c>0 && $a>0 && preg_match('/^[0-9a-f]{12}$/D',$tag),'Mã đợt thử không hợp lệ.');
    $users=stmtAB("SELECT * FROM users WHERE class_id=? ORDER BY id FOR UPDATE",[$c])->fetchAll();
    checkAB(count($users)===20 && count($s['students'])===20,'Sĩ số lớp mẫu đã bị thay đổi.');
    foreach ($users as $j=>$u) {
        checkAB($u['role']==='student' && (int)$u['id']===(int)$s['students'][$j+1]
            && $u['username']==="demoab_".$tag.'_'.sprintf('%02d',$j+1) && !(int)$u['is_active'],
            'Có tài khoản ngoài nhóm mẫu hoặc tài khoản đã thay đổi.');
    }
    $own=stmtAB("SELECT * FROM assignments WHERE id=? FOR UPDATE",[$a])->fetch();
    checkAB($own && str_starts_with($own['title'],MARK) && str_contains($own['description'],$tag)
        && (int)$own['created_by']===(int)$s['owner'],'Không xác minh được đề mẫu.');
    checkAB(valAB("SELECT name FROM classes WHERE id=? FOR UPDATE",[$c])===CLASS_NAME,'Không xác minh được lớp mẫu.');
    foreach ($s['files'] as $file=>$hash) {
        checkAB((bool)preg_match('#^uploads/testcases/bcab_'.$tag.'_[0-9]+\.(inp|out)$#D',$file)
            && is_file($root.'/'.$file) && !is_link($root.'/'.$file) && hash_file('sha256',$root.'/'.$file)===$hash,'Tệp test mẫu đã thay đổi.');
    }
    $ids=implode(',',array_map('intval',array_column($users,'id')));
    $rows=[$users,$own];
    foreach ([
        "SELECT * FROM classes WHERE id=$c",
        "SELECT * FROM teacher_classes WHERE class_id=$c OR teacher_id IN ($ids) ORDER BY teacher_id,class_id",
        "SELECT * FROM assignment_classes WHERE class_id=$c OR assignment_id=$a ORDER BY assignment_id,class_id",
        "SELECT * FROM testcases WHERE assignment_id=$a ORDER BY id",
        "SELECT * FROM submissions WHERE assignment_id=$a OR student_id IN ($ids) ORDER BY id",
        "SELECT * FROM submission_results WHERE submission_id IN (SELECT id FROM submissions WHERE assignment_id=$a) OR testcase_id IN (SELECT id FROM testcases WHERE assignment_id=$a) ORDER BY id",
        "SELECT * FROM submission_history WHERE assignment_id=$a OR student_id IN ($ids) OR submission_id IN (SELECT id FROM submissions WHERE assignment_id=$a) ORDER BY id",
        "SELECT * FROM manual_grades WHERE assignment_id=$a OR student_id IN ($ids) OR graded_by IN ($ids) ORDER BY id",
        "SELECT id FROM assignments WHERE created_by IN ($ids) ORDER BY id"
    ] as $sql) $rows[]=stmtAB($sql.' FOR UPDATE')->fetchAll();
    return hash('sha256',serialize($rows));
}
function summaryAB(array $s): void {
    $a=(int)$s['aid']; $c=(int)$s['cid'];
    $scores=stmtAB("SELECT s.id, 10*SUM(r.earned_points)/(SELECT SUM(points) FROM testcases WHERE assignment_id=$a) AS score
        FROM submissions s JOIN submission_results r ON r.submission_id=s.id
        WHERE s.assignment_id=$a GROUP BY s.id ORDER BY s.id")->fetchAll(PDO::FETCH_KEY_PAIR);
    $n=count($scores);
    if (!$n) return;
    echo "\nĐề: ".$s['title']."\nLớp: ".CLASS_NAME."  |  Giáo viên: ".$s['teacher']."\n";
    printf("Đã nộp %d/20 (%d%%)  |  Chưa nộp %d  |  TB %.2f  |  Cao %.2f  |  Thấp %.2f\n",
        $n,5*$n,20-$n,array_sum($scores)/$n,max($scores),min($scores));
    echo "Mở mục Thống kê báo cáo và lọc lớp ".CLASS_NAME.".\n";
    echo "Nếu dùng XAMPP mặc định: http://localhost/chamdiem/teacher/reports.php?class_id=$c\n";
}
function readAB(): array {
    checkAB(is_file(STATE_FILE),'Chưa có dữ liệu mẫu tại thư mục này. Hãy chạy bước 1.');
    $s=json_decode(file_get_contents(STATE_FILE),true,512,JSON_THROW_ON_ERROR);
    checkAB($s['target']===hash('sha256',DB_HOST.':'.DB_PORT.'/'.DB_NAME),'Cấu hình CSDL đã đổi. Không tự chuyển dữ liệu sang máy khác.');
    return $s;
}
function saveAB(array $s): void {
    $s['target']=hash('sha256',DB_HOST.':'.DB_PORT.'/'.DB_NAME);
    $s['hash']=signatureAB($s);
    $text=json_encode($s,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    $tmp=STATE_FILE.'.tmp';
    checkAB(file_put_contents($tmp,$text,LOCK_EX)===strlen($text) && rename($tmp,STATE_FILE),
        'Không lưu được thông tin đợt mẫu. Kiểm tra quyền ghi thư mục bao-cao-ab.');
}
function startAB(string $action): void {
    global $db,$root,$created;
    checkAB(in_array($action,['create','more','clean','status','check'],true),'Chọn check, create, more, status hoặc clean.');
    if ($action!=='check') checkAB((bool)valAB("SELECT GET_LOCK(?,3)",['demo_ab_'.md5(DB_NAME)]),'Đang có một lượt tạo dữ liệu khác.');
    $count=(int)valAB("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()
        AND TABLE_NAME IN ('users','classes','teacher_classes','assignments','assignment_classes','testcases',
        'submissions','submission_results','submission_history','manual_grades') AND ENGINE='InnoDB'");
    checkAB($count===10,'Cần đúng 10 bảng InnoDB của dự án CNPM Nhóm 4. Không nhập lại SQL lên dữ liệu có sẵn.');
    echo "\nDự án: $root\nMáy cục bộ: ".DB_HOST.':'.DB_PORT.'  |  CSDL: '.DB_NAME."\n";
    if ($action==='check') {
        echo "Kết nối OK. Có đủ 10 bảng InnoDB. Chưa ghi dữ liệu.\n";
        $tc=(int)valAB("SELECT COUNT(*) FROM users WHERE role='teacher' AND is_active=1");
        $ac=(int)valAB("SELECT COUNT(*) FROM assignments a JOIN users u ON a.created_by=u.id
            WHERE u.role='teacher' AND u.is_active=1 AND a.language='python' AND a.grading_mode='auto'");
        echo "Giáo viên đang hoạt động: $tc  |  Đề Python có thể chọn: $ac\n";
        checkAB($tc>0,'Cần có giáo viên đang hoạt động để xem báo cáo.');
        if (!$ac) echo "Chưa có đề Python. Chọn đề mẫu bằng phím Enter ở bước 1.\n";
        echo "Chỉ tiếp tục nếu đây là bản thực hành. 1-TAO-LOP.bat sẽ thêm lớp mẫu vào chính CSDL trên sau khi xác nhận TAO.\n";
        return;
    }
    if ($action==='create' && is_file(STATE_FILE)) {
        echo "Đã có lớp mẫu. Không tạo trùng.\n";
        $action='status';
    }
    if (in_array($action,['create','more'],true)) {
        checkAB(function_exists('proc_open'),'Cần bật proc_open trong PHP CLI để chạy bộ chấm.');
    }
    if ($action==='create') {
        checkAB(!valAB('SELECT COUNT(*) FROM classes WHERE name=?',[CLASS_NAME]),'Lớp DEMO-TONG-AB đã tồn tại. Không ghi đè, hãy dùng lại thư mục ban đầu.');
        $plan=pickAB();
        echo "\nTạo một đề thực hành riêng: ".$plan[2]."\nGiáo viên: ".$plan[1].". Tạo lớp DEMO-TONG-AB, 20 HS mẫu bị khóa, 16 bài nộp.\n";
        echo "Dữ liệu sẽ được ghi vào CSDL cục bộ nêu trên và tính vào tổng Tất cả lớp cho tới khi dọn.\n";
        checkAB(strtoupper(askAB("Chỉ dùng trên bản thử. Gõ TAO rồi Enter để tiếp tục: "))==='TAO','Đã hủy.');
        $db->beginTransaction();
        $s=makeAB($plan);
        submitAB($s,1,16);
        $s['n']=16;
    } else {
        $s=readAB();
        if ($action==='clean') {
            echo "Chỉ dọn lớp ".CLASS_NAME.", 20 tài khoản mẫu, đề ".$s['title']." và bài nộp đi kèm.\n";
            checkAB(askAB('Gõ XOA để xác nhận: ')==='XOA','Đã hủy dọn.');
        }
        $db->beginTransaction();
        checkAB(hash_equals($s['hash'],signatureAB($s)),
            'Dữ liệu mẫu hoặc liên kết của lớp đã thay đổi bên ngoài công cụ. Dừng để tránh tác động dữ liệu khác.');
        if ($action==='status' || ($action==='more' && $s['n']===20)) {
            $db->commit();
            summaryAB($s);
            return;
        }
        if ($action==='clean') {
            // Chỉ xóa đúng những id của đợt đã được xác thực. Không tắt khóa ngoại.
            $ids=implode(',',array_map('intval',$s['students']));
            $a=(int)$s['aid']; $c=(int)$s['cid'];
            checkAB(!(int)valAB("SELECT COUNT(*) FROM testcases WHERE assignment_id<>? AND
                (input_file LIKE ? OR output_file LIKE ?)",[$a,'%'.$s['token'].'%','%'.$s['token'].'%']),
                'Có bài khác đang tham chiếu tệp thử.');
            checkAB(stmtAB('DELETE FROM assignments WHERE id=? AND created_by=?',[$a,$s['owner']])->rowCount()===1,'Không dọn được đề thử.');
            checkAB(stmtAB("DELETE FROM users WHERE id IN ($ids) AND class_id=? AND role='student' AND is_active=0",[$c])->rowCount()===20,'Không đủ 20 tài khoản mẫu.');
            checkAB(stmtAB("DELETE FROM classes WHERE id=? AND name=?",[$c,CLASS_NAME])->rowCount()===1,'Không dọn được lớp thử.');
            $db->commit();
            foreach ($s['files'] as $name=>$hash) {
                if (!unlink($root.'/'.$name)) echo "Không xóa được $name.\n";
            }
            if (!unlink(STATE_FILE)) echo "Không xóa được du-lieu-mau.json.\n";
            echo "Đã dọn xong các bản ghi của đợt mẫu.\n";
            return;
        }
        checkAB($s['n']===16,'Số lượt không phù hợp.');
        submitAB($s,17,20);
        $s['n']=20;
    }
    $prev=is_file(STATE_FILE) ? file_get_contents(STATE_FILE) : null;
    saveAB($s);
    try { $db->commit(); }
    catch (Throwable $e) {
        if ($prev===null) @unlink(STATE_FILE); else file_put_contents(STATE_FILE,$prev);
        throw $e;
    }
    $created=[];
    summaryAB($s);
}
$created=[];
register_shutdown_function(function() {
    global $created;
    if (empty($created)) return;
    if (is_file(STATE_FILE)) return;
    foreach ($created as $path) if (is_file($path)) @unlink($path);
});
try {
    checkAB(PHP_VERSION_ID>=80200 && extension_loaded('pdo_mysql') && extension_loaded('mbstring'),
        'Cần PHP CLI 8.2+ có pdo_mysql và mbstring.');
    $root=loadProjectAB();
    fwrite(STDOUT,"Báo cáo a + b  |  v3  |  Dùng cấu hình website\n");
    fwrite(STDOUT,"Cấu hình: $root".DIRECTORY_SEPARATOR."config".DIRECTORY_SEPARATOR."database.php\n");
    fwrite(STDOUT,"PHP CLI: ".PHP_BINARY."  |  PHP ".PHP_VERSION."\n");
    $hostAB=localConfiguredHostAB($root);
    session_save_path(sys_get_temp_dir());
    // Có bản database.php gọi die khi MySQL tắt. Trả mã lỗi cho .bat và
    // không hiện thông tin tài khoản trong lỗi kết nối của bản cũ.
    $bootAB=true;
    ob_start();
    register_shutdown_function(function () use (&$bootAB) {
        if (!$bootAB) return;
        $msg=(string)ob_get_clean();
        $ex=$GLOBALS['e']??null;
        fwrite(STDERR,"\nDừng: ".dbProblemAB($ex instanceof PDOException ? $ex : null,$msg)."\n");
        exit(1);
    });
    try {
        require_once $root.'/judge/judge.php';
    } finally {
        $bootAB=false;
        ob_end_clean();
    }
    if (session_status()===PHP_SESSION_ACTIVE) session_destroy();
    checkAB(defined('DB_HOST') && DB_HOST===$hostAB && isset($pdo) && $pdo instanceof PDO,
        'Kết nối của website khác cấu hình đã kiểm tra. Kiểm tra lại bản thực hành cục bộ.');
    if (!defined('DB_PORT')) define('DB_PORT',(int)$pdo->query('SELECT @@port')->fetchColumn() ?: 3306);
    checkAB((string)$pdo->query('SELECT DATABASE()')->fetchColumn()===DB_NAME,'CSDL hiện tại không khớp cấu hình website.');
    // Không giữ hai kết nối đồng thời. Lệnh check chỉ dùng chính PDO của website.
    $opAB=$argv[1]??'create';
    if ($opAB==='check') {
        $db=$pdo;
        startAB('check');
        exit(0);
    }
    unset($pdo);
    $db=new BatchAB('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES=>false,PDO::MYSQL_ATTR_INIT_COMMAND=>"SET time_zone='+07:00'"]);
    checkAB((string)valAB('SELECT DATABASE()')===DB_NAME && (int)valAB('SELECT @@port')===(int)DB_PORT,'Máy chủ khác với kết nối ban đầu. Đã dừng trước khi ghi.');
    startAB($opAB);
} catch (Throwable $e) {
    if (isset($db) && $db instanceof BatchAB) $db->cancelAll();
    foreach ($created as $path) if (is_file($path)) @unlink($path);
    $msg=$e instanceof PDOException ? dbProblemAB($e) : $e->getMessage();
    if (defined('DB_PASS') && DB_PASS!=='') $msg=str_replace((string)DB_PASS,'***',$msg);
    fwrite(STDERR,"\nDừng: ".$msg."\n");
    exit(1);
}
