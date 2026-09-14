<?php
/**
 * ============================================================================
 * KỊCH BẢN TẠO DỮ LIỆU MẪU PHỤC VỤ BẢO VỆ ĐỒ ÁN (DEFENSE DEMO SEEDER)
 * ============================================================================
 * Chạy lệnh: php database/seed_defense_demo.php
 * 
 * Mục đích chuẩn bị sẵn sàng dữ liệu cho 4 phân hệ giảng viên / quản lý / học viên:
 * 1. Buổi học HÔM NAY (Sẵn sàng điểm danh trực tiếp 1-click "✓ Có mặt hết").
 * 2. Buổi học 10 NGÀY TRƯỚC (Đã khóa điểm danh quá hạn 7 ngày - hiện cảnh báo đỏ cho GV,
 *    đồng thời cho phép Quản lý / Admin mở khóa kèm ghi log kiểm toán ATTENDANCE_OVERRIDE_LOCKED).
 * 3. Bài kiểm tra có học viên được "Reset làm lại":
 *    - Bài làm cũ được lưu trữ an toàn (trạng thái 'archived' kèm ghi chú kiểm toán).
 *    - Cấp thêm 1 lượt làm mới qua bảng quiz_extra_attempts.
 *    - Hiển thị nhãn 'Đã reset' trên danh sách bài nộp và học viên được phép làm lại.
 * ============================================================================
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/core/Database.php';

echo "\n================================================================\n";
echo "   KHOI TAO DU LIEU DEMO BAO VE DO AN (DEFENSE DEMO SEEDER)\n";
echo "================================================================\n\n";

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // 1. Xác định Lớp học & Giáo viên Demo
    // Class #12: IELTS-PRE-K01 (GV: Vũ Hoàng Nam - id: 2)
    $classId = 12;
    $class = $db->queryOne("SELECT id, name, teacher_id FROM classes WHERE id = ?", [$classId]);
    if (!$class) {
        $classId = (int)$db->queryOne("SELECT id FROM classes WHERE status = 'active' LIMIT 1")['id'];
        $class = $db->queryOne("SELECT id, name, teacher_id FROM classes WHERE id = ?", [$classId]);
    }
    $teacherId = (int)($class['teacher_id'] ?? 2);
    $studentId = 3; // Đặng Minh Quân (student@educentre.vn)

    echo "[1/3] Thiet lap du lieu Diem danh & Khoa 7 ngay cho Lop #{$class['id']}: {$class['name']}...\n";

    // Đảm bảo học viên #3 được ghi danh vào lớp (tránh tạo bản ghi trùng lặp)
    $existingEnroll = $db->queryOne("SELECT id FROM enrollments WHERE student_id = ? AND class_id = ?", [$studentId, $classId]);
    if (!$existingEnroll) {
        $courseId = (int)($class['course_id'] ?? 0);
        $pdo->prepare("INSERT INTO enrollments (student_id, course_id, class_id, status, enrolled_at) 
                       VALUES (?, ?, ?, 'active', NOW())")
            ->execute([$studentId, $courseId ?: null, $classId]);
    } else {
        $pdo->prepare("UPDATE enrollments SET status = 'active' WHERE id = ?")
            ->execute([(int)$existingEnroll['id']]);
    }

    // A. Buổi học Hôm nay (Sẵn sàng điểm danh)
    $todayDate = date('Y-m-d');
    $existingToday = $db->queryOne("SELECT id FROM class_sessions WHERE class_id = ? AND session_date = ?", [$classId, $todayDate]);
    if ($existingToday) {
        $todaySessionId = (int)$existingToday['id'];
        $pdo->prepare("UPDATE class_sessions SET topic = 'Demo Bao Ve: Buoi hoc hom nay (San sang diem danh)', status = 'upcoming' WHERE id = ?")
            ->execute([$todaySessionId]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO class_sessions (class_id, session_date, start_time, end_time, topic, room, status) 
                               VALUES (?, ?, '18:00:00', '20:00:00', 'Demo Bao Ve: Buoi hoc hom nay (San sang diem danh)', 'P.302', 'upcoming')");
        $stmt->execute([$classId, $todayDate]);
        $todaySessionId = (int)$pdo->lastInsertId();
    }
    // Xóa điểm danh cũ của buổi hôm nay để sẵn sàng thao tác demo trực tiếp
    $pdo->prepare("DELETE FROM attendances WHERE lesson_id = ?")->execute([$todaySessionId]);
    echo "  + Buoi HOM NAY (Mo diem danh): ID #{$todaySessionId} ngay {$todayDate}\n";

    // B. Buổi học 10 ngày trước (Quá hạn 7 ngày -> Khóa điểm danh cho GV)
    $pastDate = date('Y-m-d', strtotime('-10 days'));
    $existingPast = $db->queryOne("SELECT id FROM class_sessions WHERE class_id = ? AND session_date = ?", [$classId, $pastDate]);
    if ($existingPast) {
        $pastSessionId = (int)$existingPast['id'];
        $pdo->prepare("UPDATE class_sessions SET topic = 'Demo Bao Ve: Buoi hoc 10 ngay truoc (Khoa diem danh)', status = 'upcoming' WHERE id = ?")
            ->execute([$pastSessionId]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO class_sessions (class_id, session_date, start_time, end_time, topic, room, status) 
                               VALUES (?, ?, '18:00:00', '20:00:00', 'Demo Bao Ve: Buoi hoc 10 ngay truoc (Khoa diem danh)', 'P.302', 'upcoming')");
        $stmt->execute([$classId, $pastDate]);
        $pastSessionId = (int)$pdo->lastInsertId();
    }
    // Xóa điểm danh của buổi quá hạn để hiện cảnh báo vi phạm
    $pdo->prepare("DELETE FROM attendances WHERE lesson_id = ?")->execute([$pastSessionId]);
    echo "  + Buoi QUA HAN 10 NGAY (Bi khoa): ID #{$pastSessionId} ngay {$pastDate}\n";

    // 2. Thiết lập Bài kiểm tra & Quy trình Reset lượt làm (Maker-Checker / Extra Attempt)
    echo "\n[2/3] Thiet lap du lieu Bai thi & Khoi phuc luot lam lai cho Hoc vien #{$studentId}...\n";
    $quizId = 3; // IELTS Academic Writing Practice Test 1
    $quiz = $db->queryOne("SELECT id, title, max_attempts FROM quizzes WHERE id = ?", [$quizId]);
    if (!$quiz) {
        $quiz = $db->queryOne("SELECT id, title, max_attempts FROM quizzes LIMIT 1");
        $quizId = (int)$quiz['id'];
    }

    // Gắn bài kiểm tra vào lớp nếu chưa gắn
    $existingQC = $db->queryOne("SELECT id FROM quiz_classes WHERE quiz_id = ? AND class_id = ?", [$quizId, $classId]);
    if (!$existingQC) {
        $pdo->prepare("INSERT INTO quiz_classes (quiz_id, class_id) VALUES (?, ?)")
            ->execute([$quizId, $classId]);
    }

    // Tạo lượt làm cũ ở trạng thái 'archived' (đã reset)
    $oldAttempt = $db->queryOne("SELECT id FROM quiz_attempts WHERE quiz_id = ? AND student_id = ? AND status = 'archived' LIMIT 1", [$quizId, $studentId]);
    if (!$oldAttempt) {
        $stmt = $pdo->prepare("INSERT INTO quiz_attempts (quiz_id, student_id, total_questions, correct_count, score, status, disqualification_reason, started_at, submitted_at) 
                               VALUES (?, ?, 2, 1, 5.5, 'archived', 'Đã lưu trữ khi cấp quyền làm lại (Demo bảo vệ)', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY))");
        $stmt->execute([$quizId, $studentId]);
        $archivedAttemptId = (int)$pdo->lastInsertId();
    } else {
        $archivedAttemptId = (int)$oldAttempt['id'];
    }

    // Đảm bảo có bài tự luận đính kèm trong lượt làm đã lưu trữ
    $oldSub = $db->queryOne("SELECT id FROM writing_submissions WHERE attempt_id = ?", [$archivedAttemptId]);
    if (!$oldSub) {
        $pdo->prepare("INSERT INTO writing_submissions (attempt_id, task_num, answer_text, word_count, score_task_achievement, score_coherence, score_lexical, score_grammar, score, feedback, graded_at, submitted_at)
                       VALUES (?, 1, 'Sample student essay submission preserved during attempt reset.', 180, 5.5, 5.5, 5.5, 5.5, 5.5, 'Bai lam luu tru phuc vu doi soat ket qua', NOW(), NOW())")
            ->execute([$archivedAttemptId]);
    }

    // Cấp quyền làm lại thông qua bảng quiz_extra_attempts nếu chưa cấp
    $existingExtra = $db->queryOne("SELECT id FROM quiz_extra_attempts WHERE quiz_id = ? AND student_id = ?", [$quizId, $studentId]);
    if (!$existingExtra) {
        $pdo->prepare("INSERT INTO quiz_extra_attempts (quiz_id, student_id, granted_by, note, created_at) 
                       VALUES (?, ?, ?, 'Cho phép học viên thi cải thiện điểm số (Demo bảo vệ)', NOW())")
            ->execute([$quizId, $studentId, $teacherId]);
    }

    echo "  + Bai thi: ID #{$quizId} ({$quiz['title']})\n";
    echo "  + Luot lam cu da luu tru (Archived): ID #{$archivedAttemptId} (Kem bai viet & diem so bao toan)\n";
    echo "  + Da cap them 1 luot lam lai (Extra Attempt) cho hoc vien!\n";

    // 3. Hoàn tất & In hướng dẫn kịch bản demo
    echo "\n[3/3] HOAN TAT KHOI TAO DU LIEU DEMO!\n";
    echo "================================================================\n";
    echo "       HUONG DAN TRINH BAY DEMO DANG NHAP TUNG TAI KHOAN        \n";
    echo "================================================================\n";
    echo "1. TAI KHOAN GIANG VIEN (TEACHER):\n";
    echo "   - Email: teacher@educentre.vn  |  Mat khau: 123456\n";
    echo "   - Thao tac 1: Vao Diem danh Lop #{$classId} (url: teacher/classes/{$classId})\n";
    echo "     * Buoi hom nay (#{$todaySessionId}): Bam 'Co mat het' -> Bam 'Luu diem danh' -> Thanh cong!\n";
    echo "     * Buoi qua han (#{$pastSessionId}): Xuat hien khung do canh bao 'Da qua han 7 ngay diem danh. Buoi hoc da bi khoa...'\n";
    echo "   - Thao tac 2: Vao 'Bai kiem tra & De thi' (url: teacher/quizzes/{$quizId}/submissions)\n";
    echo "     * Xem danh sach bai nop co huy hieu 'Da reset', du lieu bai cu van nguyen ven.\n\n";

    echo "2. TAI KHOAN QUAN LY (MANAGER):\n";
    echo "   - Email: manager@educentre.vn  |  Mat khau: 123456\n";
    echo "   - Thao tac 1: Xem Dashboard (url: manager/dashboard)\n";
    echo "     * 3 The KPI lon: Quy mo & Hoc vien, Danh gia, Diem danh.\n";
    echo "     * Trung tam Dieu hanh: 6 tham quyen theo thu tu uu tien.\n";
    echo "     * Bieu do tuyen sinh: Bam cac nut [1T] [3T] [6T] [1N] de chuyen doi khoang thoi gian.\n";
    echo "   - Thao tac 2: Mo khoa diem danh buoi qua han kem ghi nhan Audit Log (url: manager/classes/{$classId}).\n\n";

    echo "3. TAI KHOAN HOC VIEN (STUDENT):\n";
    echo "   - Email: student@educentre.vn  |  Mat khau: 123456\n";
    echo "   - Menu goc hoc tap da bo sung 'Bai tap ve nha' va 'Bai kiem tra & Thi thu'.\n";
    echo "   - Vao thi bai thi #{$quizId}: Khong bi chan gioi han luot thi nho da duoc cap Extra Attempt.\n";
    echo "================================================================\n\n";

} catch (Throwable $e) {
    echo "LOI: " . $e->getMessage() . "\n";
    exit(1);
}
