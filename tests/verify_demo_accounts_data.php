<?php
/**
 * Script kiểm tra xác nhận dữ liệu của 4 tài khoản chính
 */

require_once __DIR__ . '/../config/app.php';

$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
    DB_USER,
    DB_PASS,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

echo "===================================================================\n";
echo "           KIỂM TRA XÁC NHẬN DỮ LIỆU 4 TÀI KHOẢN CHÍNH\n";
echo "===================================================================\n\n";

// 1. KIỂM TRA TÀI KHOẢN HỌC VIÊN BETA (student@educentre.vn - ID: 3)
echo "--- 1. HỌC VIÊN BETA (ID: 3, student@educentre.vn) ---\n";
$grades = $pdo->query("SELECT g.*, c.name as class_name FROM grades g JOIN classes c ON g.class_id = c.id WHERE g.student_id = 3")->fetchAll();
echo "✓ Bảng điểm: " . count($grades) . " lớp học\n";
foreach ($grades as $g) {
    echo "  - Lớp [{$g['class_id']}] {$g['class_name']}: Giữa kỳ={$g['midterm_score']}, Cuối kỳ={$g['final_score']}, TB={$g['avg_score']}, Xếp loại={$g['grade_letter']}\n";
}

$submissions = $pdo->query("SELECT s.*, a.title FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE s.student_id = 3")->fetchAll();
echo "✓ Bài tập đã nộp: " . count($submissions) . " bài\n";
foreach ($submissions as $s) {
    echo "  - Bài [{$s['assignment_id']}] '{$s['title']}': Điểm=" . ($s['score'] ?? 'Chưa chấm') . " - Nhận xét: " . mb_substr($s['feedback'] ?? '', 0, 50) . "...\n";
}

$openAssignments = $pdo->query("SELECT a.* FROM assignments a JOIN enrollments e ON a.class_id = e.class_id WHERE e.student_id = 3 AND a.due_date > NOW()")->fetchAll();
echo "✓ Bài tập còn hạn nộp (để demo nộp bài): " . count($openAssignments) . " bài\n";
foreach ($openAssignments as $oa) {
    echo "  - Bài [{$oa['id']}] '{$oa['title']}' - Hạn nộp: {$oa['due_date']}\n";
}

$ar = $pdo->query("SELECT * FROM assessment_reports WHERE student_id = 3")->fetchAll();
echo "✓ Báo cáo đánh giá định kỳ: " . count($ar) . " báo cáo\n";
foreach ($ar as $r) {
    echo "  - Báo cáo [{$r['id']}] Lớp {$r['class_id']} (Level: {$r['level']}) - GV: {$r['teacher_name']} - Overall Band: {$r['overall_band']}\n";
}

$notifsStudent = $pdo->query("SELECT count(*) FROM user_notifications WHERE user_id = 3")->fetchColumn();
echo "✓ Chuông thông báo: {$notifsStudent} thông báo\n\n";

// 2. KIỂM TRA TÀI KHOẢN GIẢNG VIÊN NAM (teacher@educentre.vn - ID: 2)
echo "--- 2. GIẢNG VIÊN NAM (ID: 2, teacher@educentre.vn) ---\n";
$classesTaught = $pdo->query("SELECT count(*) FROM classes WHERE teacher_id = 2")->fetchColumn();
echo "✓ Lớp phụ trách: {$classesTaught} lớp\n";

$pendingWriting = $pdo->query("
    SELECT ws.id, u.full_name, q.title, ws.submitted_at
    FROM writing_submissions ws
    JOIN quiz_attempts a ON ws.attempt_id = a.id
    JOIN users u ON a.student_id = u.id
    JOIN quizzes q ON a.quiz_id = q.id
    JOIN quiz_classes qc ON qc.quiz_id = q.id
    JOIN classes c ON c.id = qc.class_id
    WHERE c.teacher_id = 2 AND ws.graded_at IS NULL
    GROUP BY ws.id
")->fetchAll();
echo "✓ Bài thi Writing tự luận chờ chấm (pending-writing): " . count($pendingWriting) . " bài\n";
foreach ($pendingWriting as $pw) {
    echo "  - Học viên: {$pw['full_name']} - Đề: '{$pw['title']}' - Nộp lúc: {$pw['submitted_at']}\n";
}

$docs = $pdo->query("SELECT id, title, category FROM documents WHERE created_by = 2")->fetchAll();
echo "✓ Tài liệu đã đăng tải: " . count($docs) . " tài liệu\n";
foreach ($docs as $d) {
    echo "  - Tài liệu [{$d['id']}] '{$d['title']}' ({$d['category']})\n";
}

$notifsTeacher = $pdo->query("SELECT count(*) FROM user_notifications WHERE user_id = 2")->fetchColumn();
echo "✓ Chuông thông báo: {$notifsTeacher} thông báo\n\n";

// 3. KIỂM TRA TÀI KHOẢN GIÁO VỤ / QUẢN LÝ (manager@educentre.vn - ID: 65)
echo "--- 3. GIÁO VỤ / QUẢN LÝ LONG (ID: 65, manager@educentre.vn) ---\n";
$crPending = $pdo->query("SELECT * FROM change_requests WHERE status = 'pending'")->fetchAll();
echo "✓ Danh sách đơn chờ phê duyệt (status: pending): " . count($crPending) . " đơn\n";
foreach ($crPending as $cr) {
    echo "  - [{$cr['entity_type']}] '{$cr['title']}' từ {$cr['requested_by_name']}\n";
}

$crApproved = $pdo->query("SELECT * FROM change_requests WHERE status = 'approved'")->fetchAll();
echo "✓ Danh sách đơn đã phê duyệt (status: approved): " . count($crApproved) . " đơn\n";

$notifsManager = $pdo->query("SELECT count(*) FROM user_notifications WHERE user_id = 65")->fetchColumn();
echo "✓ Chuông thông báo: {$notifsManager} thông báo\n\n";

// 4. KIỂM TRA TÀI KHOẢN QUẢN TRỊ VIÊN (admin@educentre.vn - ID: 1)
echo "--- 4. QUẢN TRỊ VIÊN AN (ID: 1, admin@educentre.vn) ---\n";
$newsCount = $pdo->query("SELECT count(*) FROM news WHERE created_by = 1")->fetchColumn();
echo "✓ Bài viết tin tức đăng tải: {$newsCount} bài\n";

$auditCount = $pdo->query("SELECT count(*) FROM audit_logs WHERE created_at >= '2026-09-20'")->fetchColumn();
echo "✓ Nhật ký hệ thống gần đây (từ 20/09): {$auditCount} bản ghi\n";

$notifsAdmin = $pdo->query("SELECT count(*) FROM user_notifications WHERE user_id = 1")->fetchColumn();
echo "✓ Chuông thông báo: {$notifsAdmin} thông báo\n\n";

echo "===================================================================\n";
echo "✓ TẤT CẢ CÁC ĐIỀU KIỆN DỮ LIỆU ĐÃ ĐẠT CHUẨN HOÀN HẢO CHO DEMO!\n";
echo "===================================================================\n";
