<?php
/**
 * Seed dữ liệu nghiệp vụ chuẩn xác cho 4 tài khoản chính phục vụ báo cáo đồ án:
 * - Admin (id: 1, email: admin@educentre.vn)
 * - Manager (id: 65, email: manager@educentre.vn)
 * - Teacher (id: 2, email: teacher@educentre.vn)
 * - Student (id: 3, email: student@educentre.vn)
 */

require_once __DIR__ . '/../config/app.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    echo ">>> Bắt đầu nạp dữ liệu nghiệp vụ cho 4 tài khoản chính...\n";
    $pdo->beginTransaction();

    // =========================================================================
    // 1. CẬP NHẬT / BỔ SUNG BẢNG ĐIỂM (GRADES)
    // =========================================================================
    echo "1. Nạp bảng điểm (grades)...\n";
    
    // Xóa điểm cũ nếu có để nạp lại chuẩn xác cho học viên 3
    $pdo->prepare("DELETE FROM grades WHERE student_id = 3")->execute();

    // Điểm cho Học viên Beta ở Lớp 12 (IELTS-PRE-K01 do Teacher Nam dạy)
    $stmtGrade = $pdo->prepare("
        INSERT INTO grades (student_id, class_id, midterm_score, final_score, avg_score, grade_letter, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmtGrade->execute([3, 12, 7.50, 7.00, 7.25, 'A']);

    // Điểm cho Học viên Beta ở Lớp 10 (IELTS-BEG-K01)
    $stmtGrade->execute([3, 10, 8.00, 8.50, 8.25, 'A']);

    // Đảm bảo các học viên khác trong Lớp 12 cũng có điểm đầy đủ để bảng điểm lớp không bị khuyết
    $studentsInClass12 = $pdo->query("SELECT student_id FROM enrollments WHERE class_id = 12 AND student_id != 3")->fetchAll(PDO::FETCH_COLUMN);
    $mockScores = [
        ['mid' => 6.5, 'fin' => 7.0, 'avg' => 6.75, 'let' => 'B+'],
        ['mid' => 7.0, 'fin' => 7.5, 'avg' => 7.25, 'let' => 'A'],
        ['mid' => 8.0, 'fin' => 8.0, 'avg' => 8.00, 'let' => 'A'],
        ['mid' => 6.0, 'fin' => 6.5, 'avg' => 6.25, 'let' => 'B'],
        ['mid' => 7.5, 'fin' => 8.0, 'avg' => 7.75, 'let' => 'A'],
        ['mid' => 5.5, 'fin' => 6.0, 'avg' => 5.75, 'let' => 'C+'],
        ['mid' => 7.0, 'fin' => 7.0, 'avg' => 7.00, 'let' => 'B+'],
    ];

    $i = 0;
    foreach ($studentsInClass12 as $stId) {
        $exists = $pdo->query("SELECT id FROM grades WHERE student_id = $stId AND class_id = 12")->fetchColumn();
        if (!$exists) {
            $sc = $mockScores[$i % count($mockScores)];
            $stmtGrade->execute([$stId, 12, $sc['mid'], $sc['fin'], $sc['avg'], $sc['let']]);
            $i++;
        }
    }
    echo "   -> Đã nạp bảng điểm lớp 12 và lớp 10 thành công.\n";

    // =========================================================================
    // 2. BÀI TẬP VÀ BÀI NỘP (ASSIGNMENTS & SUBMISSIONS)
    // =========================================================================
    echo "2. Nạp bài tập & bài nộp (assignments & submissions)...\n";

    // 2.1 Tạo bài tập mới còn hạn nộp cho lớp 12 (để demo thao tác nộp bài của học viên)
    $stmtFindAssign = $pdo->prepare("SELECT id FROM assignments WHERE class_id = 12 AND title LIKE '%IELTS Speaking Part 2%'");
    $stmtFindAssign->execute();
    $newAssignId = $stmtFindAssign->fetchColumn();

    if (!$newAssignId) {
        $stmtNewAssign = $pdo->prepare("
            INSERT INTO assignments (class_id, teacher_id, title, description, due_date, max_score, created_at)
            VALUES (12, 2, 'IELTS Speaking Part 2: Describe an environmental problem in your hometown', 
                    'Chuẩn bị bài nói 2 phút theo cue card. Nộp file ghi âm MP3 hoặc văn bản phác thảo dàn ý chi tiết (bullet points) trước hạn chót. [DEMO]',
                    '2026-09-28 23:59:00', 10.00, '2026-09-22 09:00:00')
        ");
        $stmtNewAssign->execute();
        $newAssignId = $pdo->lastInsertId();
    }

    // 2.2 Đảm bảo các bài nộp của Học viên Beta (id=3) có điểm và nhận xét chi tiết từ Thầy Nam
    // Cập nhật bài nộp cho Assignment 5 (Line Graph)
    $stmtSub5 = $pdo->prepare("SELECT id FROM submissions WHERE assignment_id = 5 AND student_id = 3");
    $stmtSub5->execute();
    $sub5Id = $stmtSub5->fetchColumn();

    if ($sub5Id) {
        $pdo->prepare("
            UPDATE submissions 
            SET score = 7.50, 
                feedback = 'Bài viết có bố cục rõ ràng, chọn lọc được điểm nổi bật (features). Cần lưu ý sử dụng thì quá khứ hoàn thành ở đoạn so sánh giai đoạn 2010-2015. Từ vựng phong phú.',
                submitted_at = '2026-08-28 15:20:00',
                graded_at = '2026-08-29 09:30:00'
            WHERE id = ?
        ")->execute([$sub5Id]);
    } else {
        $pdo->prepare("
            INSERT INTO submissions (assignment_id, student_id, score, feedback, submitted_at, graded_at)
            VALUES (5, 3, 7.50, 'Bài viết có bố cục rõ ràng, chọn lọc được điểm nổi bật (features). Cần lưu ý sử dụng thì quá khứ hoàn thành ở đoạn so sánh giai đoạn 2010-2015.', '2026-08-28 15:20:00', '2026-08-29 09:30:00')
        ")->execute();
    }

    // Cập nhật bài nộp cho Assignment 7 (Listening Section 3)
    $stmtSub7 = $pdo->prepare("SELECT id FROM submissions WHERE assignment_id = 7 AND student_id = 3");
    $stmtSub7->execute();
    $sub7Id = $stmtSub7->fetchColumn();

    if ($sub7Id) {
        $pdo->prepare("
            UPDATE submissions 
            SET score = 8.00, 
                feedback = 'Nghe tốt các chi tiết khó và nhận diện tốt bẫy thông tin (distractors). Chú ý lỗi chính tả ở câu số 4.',
                submitted_at = '2026-08-30 20:10:00',
                graded_at = '2026-08-31 08:45:00'
            WHERE id = ?
        ")->execute([$sub7Id]);
    } else {
        $pdo->prepare("
            INSERT INTO submissions (assignment_id, student_id, score, feedback, submitted_at, graded_at)
            VALUES (7, 3, 8.00, 'Nghe tốt các chi tiết khó và nhận diện tốt bẫy thông tin (distractors). Chú ý lỗi chính tả ở câu số 4.', '2026-08-30 20:10:00', '2026-08-31 08:45:00')
        ")->execute();
    }

    // 2.3 Tạo bài nộp của học viên khác trong lớp 12 (ví dụ Học viên Lê Thu Hà - ID 4) CHƯA CHẤM
    // để khi Teacher Nam vào xem có bài nộp chờ chấm
    $stmtSubPending = $pdo->prepare("SELECT id FROM submissions WHERE assignment_id = 5 AND student_id = 4");
    $stmtSubPending->execute();
    $subPendingId = $stmtSubPending->fetchColumn();

    if ($subPendingId) {
        $pdo->prepare("
            UPDATE submissions 
            SET score = NULL, graded_at = NULL, note = 'Em gửi bài nhờ thầy Nam xem và nhận xét giúp em ạ.', submitted_at = '2026-09-22 21:15:00'
            WHERE id = ?
        ")->execute([$subPendingId]);
    } else {
        $pdo->prepare("
            INSERT INTO submissions (assignment_id, student_id, note, submitted_at)
            VALUES (5, 4, 'Em gửi bài nhờ thầy Nam xem và nhận xét giúp em ạ.', '2026-09-22 21:15:00')
        ")->execute();
    }
    echo "   -> Đã nạp bài tập & bài nộp thành công.\n";

    // =========================================================================
    // 3. BÀI THI WRITING CHỜ CHẤM CHO GIẢNG VIÊN (PENDING WRITING)
    // =========================================================================
    echo "3. Nạp bài thi tự luận Writing chờ chấm cho Teacher Nam...\n";

    // Gán Quiz Writing Task (quiz_id = 10039) vào Lớp 12 nếu chưa gán
    $stmtQuizClass = $pdo->prepare("SELECT id FROM quiz_classes WHERE quiz_id = 10039 AND class_id = 12");
    $stmtQuizClass->execute();
    if (!$stmtQuizClass->fetchColumn()) {
        $pdo->prepare("INSERT INTO quiz_classes (quiz_id, class_id) VALUES (10039, 12)")->execute();
    }

    // Xóa attempt cũ của học viên 5 cho quiz 10039 nếu có để nạp bài mới toanh chưa chấm
    $oldAtt5 = $pdo->query("SELECT id FROM quiz_attempts WHERE quiz_id = 10039 AND student_id = 5")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($oldAtt5 as $oId) {
        $pdo->prepare("DELETE FROM writing_submissions WHERE attempt_id = ?")->execute([$oId]);
        $pdo->prepare("DELETE FROM quiz_attempts WHERE id = ?")->execute([$oId]);
    }

    // Tạo attempt mới cho học viên ID 5 (Phạm Đức Huy)
    $pdo->prepare("
        INSERT INTO quiz_attempts (quiz_id, student_id, total_questions, is_practice, status, started_at, submitted_at)
        VALUES (10039, 5, 2, 0, 'submitted', '2026-09-22 19:30:00', '2026-09-22 20:30:00')
    ")->execute();
    $att5Id = $pdo->lastInsertId();

    // Tạo bài nộp Writing CHƯA CHẤM (graded_at = NULL, score = NULL)
    $pdo->prepare("
        INSERT INTO writing_submissions (attempt_id, task_num, answer_text, word_count, score, graded_at, submitted_at)
        VALUES (?, 1, 'The given bar chart illustrates the proportions of male and female students pursuing tertiary education in various academic disciplines across six universities between 2018 and 2024. In general, while humanities and arts witnessed a higher percentage of female participants, male students clearly dominated STEM subjects throughout the survey period...', 195, NULL, NULL, '2026-09-22 20:30:00')
    ")->execute([$att5Id]);

    // Đảm bảo bài làm Writing của Học viên Beta (ID: 3) đã được chấm điểm (để làm cơ sở phúc khảo)
    $stmtBetaAtt = $pdo->prepare("SELECT id FROM quiz_attempts WHERE quiz_id = 10039 AND student_id = 3");
    $stmtBetaAtt->execute();
    $betaAttId = $stmtBetaAtt->fetchColumn();

    if ($betaAttId) {
        $stmtBetaWs = $pdo->prepare("SELECT id FROM writing_submissions WHERE attempt_id = ? AND task_num = 1");
        $stmtBetaWs->execute([$betaAttId]);
        $betaWsId = $stmtBetaWs->fetchColumn();

        if ($betaWsId) {
            $pdo->prepare("
                UPDATE writing_submissions 
                SET score_task_achievement = 6.5, score_coherence = 6.5, score_lexical = 6.0, score_grammar = 6.5, score = 6.5,
                    feedback = 'Bài viết hoàn thành tốt yêu cầu đề bài. Bố cục rõ ràng, lập luận tương đối chặt chẽ. Cần bổ sung thêm từ vựng học thuật chuyên sâu và hạn chế lặp từ ở phần kết bài.',
                    graded_at = '2026-09-21 10:00:00'
                WHERE id = ?
            ")->execute([$betaWsId]);
        } else {
            $pdo->prepare("
                INSERT INTO writing_submissions (attempt_id, task_num, answer_text, word_count, score_task_achievement, score_coherence, score_lexical, score_grammar, score, feedback, graded_at, submitted_at)
                VALUES (?, 1, 'The provided line graph demonstrates the trend in energy consumption from different fuel sources in the United States over a 20-year timeframe from 2000 to 2020...', 192, 6.5, 6.5, 6.0, 6.5, 6.5, 'Bài viết hoàn thành tốt yêu cầu đề bài. Bố cục rõ ràng, lập luận tương đối chặt chẽ. Cần bổ sung thêm từ vựng học thuật chuyên sâu.', '2026-09-21 10:00:00', '2026-09-20 18:30:00')
            ")->execute([$betaAttId]);
        }
    }
    echo "   -> Đã nạp bài thi tự luận Writing thành công.\n";

    // =========================================================================
    // 4. DANH SÁCH YÊU CẦU & PHÊ DUYỆT (CHANGE_REQUESTS)
    // =========================================================================
    echo "4. Nạp danh sách yêu cầu phê duyệt (change_requests)...\n";

    // Xóa các change_requests cũ của bài test trước để tránh trùng lặp
    $pdo->prepare("DELETE FROM change_requests WHERE requested_by IN (2, 3)")->execute();

    $stmtCR = $pdo->prepare("
        INSERT INTO change_requests (
            entity_type, action_type, target_id, title, description, 
            before_data, after_data, extra_data, status, 
            requested_by, requested_by_name, reviewed_by, reviewed_by_name, reviewed_at, review_note, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // Đơn 1: Teacher Nam xin đổi lịch dạy (Status: PENDING) -> Manager demo bấm duyệt
    $stmtCR->execute([
        'class',
        'update',
        12,
        'Đơn xin dời lịch buổi học IELTS Writing (Lớp IELTS-PRE-K01)',
        'Kính gửi Ban Giáo vụ: Tôi xin phép dời lịch buổi học ngày Thứ Sáu (25/09/2026) sang Thứ Hai (28/09/2026) ca 18:00 - 21:00 do phải tham gia khóa tập huấn khảo thí Cambridge do trung tâm cử đi.',
        json_encode(['session_date' => '2026-09-25', 'room' => 'Phòng 2'], JSON_UNESCAPED_UNICODE),
        json_encode(['session_date' => '2026-09-28', 'room' => 'Phòng 2'], JSON_UNESCAPED_UNICODE),
        json_encode(['reason' => 'Tập huấn Cambridge', 'class_code' => 'IELTS-PRE-K01'], JSON_UNESCAPED_UNICODE),
        'pending',
        2,
        'Teacher Nam',
        null,
        null,
        null,
        null,
        '2026-09-23 08:30:00'
    ]);

    // Đơn 2: Học viên Beta xin phúc khảo điểm bài thi Writing (Status: PENDING) -> Manager / Teacher xem
    $stmtCR->execute([
        'grade_appeal',
        'appeal',
        $betaAttId ?: 1,
        'Yêu cầu phúc khảo điểm bài thi IELTS Writing Task 2 (Kỳ thi định kỳ)',
        'Kính gửi Ban Giáo vụ và Thầy Nam: Em thấy phần từ vựng và cấu trúc ngữ pháp bài Task 2 của em đã sử dụng nhiều collocations band 7.0+, các đoạn văn có liên kết chặt chẽ. Em xin phép gửi đơn đề nghị chấm phúc khảo lại bài thi từ band 6.5 lên 7.0 ạ.',
        json_encode(['current_score' => 6.5, 'attempt_id' => $betaAttId ?: 1], JSON_UNESCAPED_UNICODE),
        json_encode(['desired_score' => 7.0], JSON_UNESCAPED_UNICODE),
        json_encode(['student_email' => 'student@educentre.vn', 'quiz_title' => 'IELTS Academic Writing Practice Test 2'], JSON_UNESCAPED_UNICODE),
        'pending',
        3,
        'Học viên Beta',
        null,
        null,
        null,
        null,
        '2026-09-22 14:15:00'
    ]);

    // Đơn 3: Học viên Beta xin chuyển lớp học (Status: APPROVED)
    $stmtCR->execute([
        'enrollment',
        'add_student',
        12,
        'Đơn xin chuyển ca học từ Chiều sang Tối lớp IELTS Pre-Intermediate',
        'Em xin chuyển ca học sang tối 2-4-6 để phù hợp với lịch học tín chỉ tại trường đại học.',
        json_encode(['previous_class' => 'IELTS-PRE-K03 (Chiều)'], JSON_UNESCAPED_UNICODE),
        json_encode(['target_class' => 'IELTS-PRE-K01 (Tối)'], JSON_UNESCAPED_UNICODE),
        null,
        'approved',
        3,
        'Học viên Beta',
        65,
        'Manager Long',
        '2026-09-18 16:00:00',
        'Đã kiểm tra sĩ số lớp tiếp nhận đủ điều kiện. Chấp thuận chuyển lớp.',
        '2026-09-17 10:20:00'
    ]);

    // Đơn 4: Học viên Beta xin gia hạn nộp học phí đợt 2 (Status: APPROVED)
    $stmtCR->execute([
        'contract',
        'update',
        2,
        'Đơn xin gia hạn đóng học phí khóa học đợt 2 thêm 7 ngày',
        'Gia đình em đang chuẩn bị kinh phí, em xin gia hạn đóng học phí đợt 2 trước ngày 30/09/2026.',
        json_encode(['due_date' => '2026-09-20'], JSON_UNESCAPED_UNICODE),
        json_encode(['extended_due_date' => '2026-09-30'], JSON_UNESCAPED_UNICODE),
        null,
        'approved',
        3,
        'Học viên Beta',
        65,
        'Manager Long',
        '2026-09-19 11:30:00',
        'Đồng ý gia hạn nộp học phí đợt 2.',
        '2026-09-18 09:10:00'
    ]);
    echo "   -> Đã nạp 4 yêu cầu phê duyệt (2 Pending, 2 Approved) thành công.\n";

    // =========================================================================
    // 5. CẬP NHẬT BÁO CÁO NĂNG LỰC ĐỊNH KỲ (ASSESSMENT_REPORTS)
    // =========================================================================
    echo "5. Cập nhật Báo cáo đánh giá định kỳ (assessment_reports)...\n";
    $pdo->prepare("
        UPDATE assessment_reports
        SET level = 'PRE-IELTS',
            teacher_name = 'Teacher Nam',
            examiner_name = 'Hội đồng Khảo thí Trung tâm',
            listening_score = '28/40',
            listening_ielts = '6.5',
            listening_comment = 'Nắm bắt tốt ý chính và từ khóa trong Section 1 và 2. Khả năng bắt thông tin về số liệu và tên riêng chính xác. Cần luyện thêm Section 3 về thảo luận nhóm học thuật.',
            listening_strength = 'Kỹ năng nghe hiểu hội thoại đời thường và thông tin chi tiết tốt.',
            listening_weakness = 'Dễ bị nhiễu thông tin khi có người nói đảo ngược ý (distractors).',
            listening_improve = 'Nghe chuyên sâu các bài giảng TED-Ed và luyện phương pháp note-taking ngắn gọn.',
            reading_score = '30/40',
            reading_ielts = '7.0',
            reading_comment = 'Kỹ năng Skimming & Scanning rất nhanh, nhận diện tốt các từ đồng nghĩa (paraphrasing). Trả lời rất chuẩn xác dạng câu hỏi True/False/Not Given.',
            reading_strength = 'Vốn từ vựng học thuật phong phú, khả năng suy luận ngữ cảnh tốt.',
            reading_weakness = 'Mất nhiều thời gian ở phần Matching Headings trong đoạn văn dài.',
            reading_improve = 'Thực hành đọc quét câu chủ đề (topic sentence) của từng đoạn văn trước khi nối tiêu đề.',
            writing_score = '6.5',
            writing_ielts = '6.5',
            writing_comment = 'Bố cục bài viết mạch lạc, diễn đạt rõ ràng theo cấu trúc 4 đoạn chuẩn. Vốn từ vựng đa dạng, cần chú ý nâng cao các cấu trúc câu phức đảo ngữ.',
            writing_strength = 'Task Achievement tốt, xác định đúng các xu hướng chính và điểm nổi bật.',
            writing_weakness = 'Thỉnh thoảng mắc lỗi mạo từ (a/an/the) và giới từ ở đoạn kết.',
            writing_improve = 'Luyện viết đều đặn 2 bài Task 1 và Task 2 mỗi tuần, rà soát lỗi ngữ pháp trước khi nộp.',
            speaking_score = '6.5',
            speaking_ielts = '6.5',
            speaking_comment = 'Phát âm chuẩn xác, ngữ điệu tự nhiên. Trả lời lưu loát Part 1 và Part 2 mà không bị ngập ngừng nhiều.',
            speaking_strength = 'Sự tự tin và độ trôi chảy (Fluency) rất tốt.',
            speaking_weakness = 'Part 3 phát triển luận điểm trừu tượng chưa đủ sâu, đôi lúc cần thêm ví dụ thực tế.',
            speaking_improve = 'Áp dụng công thức P.E.E.L (Point - Explanation - Example - Link) để trả lời câu hỏi Part 3.',
            overall_band = '6.5',
            rating_result = 'Đạt chuẩn',
            report_date = '2026-09-20'
        WHERE id = 1 AND student_id = 3
    ")->execute();
    echo "   -> Đã cập nhật báo cáo đánh giá định kỳ 4 kỹ năng chi tiết.\n";

    // =========================================================================
    // 6. NẠP THÔNG BÁO CHUÔNG (USER_NOTIFICATIONS)
    // =========================================================================
    echo "6. Nạp thông báo chuông (user_notifications)...\n";
    $pdo->prepare("DELETE FROM user_notifications WHERE user_id IN (1, 2, 3, 65)")->execute();

    $stmtNotif = $pdo->prepare("
        INSERT INTO user_notifications (user_id, sender_id, type, title, content, link_url, is_read, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // Thông báo cho Học viên Beta (ID: 3)
    $stmtNotif->execute([
        3, 2, 'assignment', 
        'Bài tập mới: IELTS Speaking Part 2', 
        'Thầy Nam vừa giao bài tập Speaking Part 2 cho lớp IELTS-PRE-K01. Hạn nộp: 28/09/2026.', 
        'student/assignments', 0, '2026-09-22 09:15:00'
    ]);
    $stmtNotif->execute([
        3, 2, 'grade', 
        'Đã công bố điểm tổng kết Lớp IELTS-PRE-K01', 
        'Bảng điểm thành phần (Giữa kỳ: 7.5, Cuối kỳ: 7.0) đã được cập nhật trên cổng thông tin học viên.', 
        'student/grades', 0, '2026-09-21 15:30:00'
    ]);
    $stmtNotif->execute([
        3, 65, 'approval', 
        'Đơn chuyển lớp của bạn đã được phê duyệt', 
        'Ban Giáo vụ đã duyệt đơn chuyển sang ca học tối Lớp IELTS-PRE-K01.', 
        'student/schedule', 1, '2026-09-18 16:05:00'
    ]);
    $stmtNotif->execute([
        3, 1, 'announcement', 
        'Thông báo lịch thi thử IELTS Mock Test đợt 2', 
        'Trung tâm tổ chức thi thử 4 kỹ năng chuẩn quốc tế vào ngày 28/09/2026.', 
        'student/quizzes', 1, '2026-09-15 10:00:00'
    ]);

    // Thông báo cho Giảng viên Nam (ID: 2)
    $stmtNotif->execute([
        2, 4, 'submission', 
        'Bài viết mới chờ chấm từ học viên Lê Thu Hà', 
        'Học viên Lê Thu Hà vừa nộp bài thi IELTS Writing Task 1 thuộc bài kiểm tra định kỳ.', 
        'teacher/quizzes/pending-writing', 0, '2026-09-22 20:05:00'
    ]);
    $stmtNotif->execute([
        2, 65, 'schedule', 
        'Nhắc lịch giảng dạy hôm nay: Lớp IELTS-PRE-K01', 
        'Bạn có buổi giảng dạy vào lúc 18:00 - 21:00 tối nay tại Phòng 2.', 
        'teacher/schedule', 0, '2026-09-23 07:00:00'
    ]);
    $stmtNotif->execute([
        2, 65, 'request', 
        'Giáo vụ đã tiếp nhận đơn dời lịch giảng dạy', 
        'Đơn xin dời lịch ngày 25/09 của bạn đang được Ban Giám đốc xem xét phê duyệt.', 
        'teacher/dashboard', 1, '2026-09-23 09:00:00'
    ]);

    // Thông báo cho Giáo vụ / Manager (ID: 65)
    $stmtNotif->execute([
        65, 2, 'approval_request', 
        'Đơn xin dời lịch dạy mới từ Teacher Nam', 
        'Giảng viên Nam gửi đơn xin dời lịch dạy lớp IELTS-PRE-K01 ngày 25/09 sang 28/09.', 
        'manager/change-requests', 0, '2026-09-23 08:35:00'
    ]);
    $stmtNotif->execute([
        65, 3, 'appeal_request', 
        'Đơn phúc khảo điểm bài thi Writing từ Học viên Beta', 
        'Học viên Beta đề nghị chấm phúc khảo lại bài thi IELTS Writing Task 2.', 
        'manager/change-requests', 0, '2026-09-22 14:20:00'
    ]);
    $stmtNotif->execute([
        65, 1, 'system', 
        'Báo cáo thống kê tuyển sinh và công nợ đã sẵn sàng', 
        'Hệ thống đã hoàn tất cập nhật số liệu tuyển sinh và phân bổ điểm tháng 9.', 
        'manager/dashboard', 1, '2026-09-21 08:00:00'
    ]);

    // Thông báo cho Quản trị viên / Admin (ID: 1)
    $stmtNotif->execute([
        1, 65, 'system_log', 
        'Sao lưu dữ liệu hệ thống tự động hoàn tất', 
        'Bản sao lưu cơ sở dữ liệu đã được xuất tự động thành công vào thư mục storage/backups.', 
        'admin/dashboard', 0, '2026-09-23 02:00:00'
    ]);
    $stmtNotif->execute([
        1, null, 'security', 
        'Tổng hợp nhật ký an ninh hệ thống', 
        'Ghi nhận 15 lượt đăng nhập hợp lệ và 0 cảnh báo an ninh trong 24 giờ qua.', 
        'admin/audit-logs', 1, '2026-09-22 23:59:00'
    ]);
    echo "   -> Đã nạp thông báo chuông đầy đủ cho cả 4 vai trò.\n";

    // =========================================================================
    // 7. NẠP TÀI LIỆU HỌC TẬP (DOCUMENTS) CHO TEACHER NAM
    // =========================================================================
    echo "7. Nạp tài liệu học tập (documents)...\n";
    $stmtDoc = $pdo->prepare("
        INSERT INTO documents (
            title, slug, summary, content, category, duration_minutes, total_questions, 
            status, access_type, created_by, author, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $pdo->prepare("DELETE FROM documents WHERE author = 'Teacher Nam'")->execute();
    $stmtDoc->execute([
        'IELTS Writing Task 1: Essential Collocations & Model Essays 8.0+',
        'ielts-writing-task-1-essential-collocations-model-essays',
        'Tổng hợp hơn 150 cụm từ cố định (collocations) mô tả xu hướng biểu đồ đường, biểu đồ cột và bản đồ band 8.0.',
        '<h3>IELTS Writing Task 1 Collocation Handbook</h3><p>Tài liệu chuyên sâu hướng dẫn cách diễn đạt biến động số liệu một cách tự nhiên và chính xác theo tiêu chuẩn IELTS Academic.</p>',
        'writing',
        45,
        0,
        'published',
        'student',
        2,
        'Teacher Nam',
        '2026-09-18 10:00:00'
    ]);
    $stmtDoc->execute([
        'Cambridge IELTS 18 Listening Audio Scripts & Vocabulary Breakdown',
        'cambridge-ielts-18-listening-audio-scripts-vocabulary',
        'Bộ giải mã từ vựng và audio script chi tiết 4 bài test Cambridge IELTS 18 kèm bài tập củng cố ngữ âm.',
        '<h3>Cambridge IELTS 18 Listening Companion</h3><p>Cung cấp bản dịch audio script, đánh dấu các bẫy phát âm (nối âm, nuốt âm) và giải thích chi tiết lý do chọn đáp án.</p>',
        'listening',
        60,
        0,
        'published',
        'student',
        2,
        'Teacher Nam',
        '2026-09-19 14:30:00'
    ]);
    echo "   -> Đã nạp 2 tài liệu học tập do Teacher Nam biên soạn.\n";

    // =========================================================================
    // 8. NẠP BÀI VIẾT TIN TỨC (NEWS) CHO ADMIN AN
    // =========================================================================
    echo "8. Nạp tin tức & thông báo (news)...\n";
    $stmtNews = $pdo->prepare("
        INSERT INTO news (
            title, slug, summary, content, category, status, access_type, created_by, author, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $pdo->prepare("DELETE FROM news WHERE author = 'Admin An'")->execute();
    $stmtNews->execute([
        'Thông báo lịch thi thử IELTS Mock Test định kỳ đợt 2 - Tháng 9',
        'thong-bao-lich-thi-thu-ielts-mock-test-dinh-ky-dot-2',
        'Trung tâm trân trọng thông báo lịch tổ chức kỳ thi thử IELTS Mock Test đầy đủ 4 kỹ năng có chấm giám khảo bản ngữ.',
        '<h3>Kỳ thi thử IELTS Mock Test đợt 2</h3><p>Nhằm giúp các bạn học viên chuẩn bị tốt nhất cho kỳ thi chính thức, Trung tâm tổ chức đợt thi thử mô phỏng 100% điều kiện phòng thi thực tế của IDP/BC. Toàn bộ bài thi Nói và Viết được chấm trực tiếp bởi giám khảo giàu kinh nghiệm.</p>',
        'Khảo thí',
        'published',
        'public',
        1,
        'Admin An',
        '2026-09-20 09:00:00'
    ]);
    $stmtNews->execute([
        'Khai giảng chuỗi chuyên đề phương pháp học IELTS Blended Learning',
        'khai-giang-chuyen-de-ielts-blended-learning',
        'Ra mắt phương pháp học kết hợp giữa lớp học trực tiếp và nền tảng ôn luyện số giúp rút ngắn 30% thời gian đạt mục tiêu.',
        '<h3>Mô hình Blended Learning tại trung tâm</h3><p>Phương pháp học tập mới kết hợp sự tương tác trực tiếp của giảng viên và việc tự luyện tập có hướng dẫn trên hệ thống portal của trung tâm giúp nâng cao tối đa hiệu quả tiếp thu.</p>',
        'Đào tạo',
        'published',
        'public',
        1,
        'Admin An',
        '2026-09-21 10:30:00'
    ]);
    echo "   -> Đã nạp 2 bài viết tin tức mới nhất từ Admin An.\n";

    // =========================================================================
    // 9. NẠP NHẬT KÝ VẬN HÀNH HỆ THỐNG (AUDIT_LOGS)
    // =========================================================================
    echo "9. Nạp nhật ký hoạt động hệ thống (audit_logs)...\n";
    $stmtAudit = $pdo->prepare("
        INSERT INTO audit_logs (
            user_id, user_name, user_role, action, module, description, 
            target_type, target_id, old_data, new_data, ip_address, user_agent, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $logs = [
        [1, 'Admin An', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công vào hệ thống', 'User', '1', null, json_encode(['role' => 'admin']), '::1', 'Chrome/128.0', '2026-09-23 08:00:15'],
        [65, 'Manager Long', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công vào hệ thống', 'User', '65', null, json_encode(['role' => 'manager']), '::1', 'Chrome/128.0', '2026-09-23 08:15:20'],
        [2, 'Teacher Nam', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công vào hệ thống', 'User', '2', null, json_encode(['role' => 'teacher']), '::1', 'Firefox/130.0', '2026-09-23 08:25:40'],
        [2, 'Teacher Nam', 'teacher', 'SUBMIT_CHANGE_REQUEST', 'Manager', 'Tạo yêu cầu dời lịch dạy lớp IELTS-PRE-K01', 'ChangeRequest', '1', null, json_encode(['action' => 'dời lịch']), '::1', 'Firefox/130.0', '2026-09-23 08:30:00'],
        [3, 'Học viên Beta', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công vào hệ thống', 'User', '3', null, json_encode(['role' => 'student']), '::1', 'Edge/128.0', '2026-09-23 09:10:00'],
        [3, 'Học viên Beta', 'student', 'ASSIGNMENT_VIEW', 'Assignment', 'Xem chi tiết bài tập IELTS Speaking Part 2', 'Assignment', (string)$newAssignId, null, null, '::1', 'Edge/128.0', '2026-09-23 09:15:30'],
        [2, 'Teacher Nam', 'teacher', 'GRADE_UPDATE', 'Grade', 'Cập nhật điểm tổng kết lớp IELTS-PRE-K01 cho học viên', 'Grade', '12', null, json_encode(['class_id' => 12, 'avg_score' => 7.25]), '::1', 'Firefox/130.0', '2026-09-21 15:28:00'],
        [3, 'Học viên Beta', 'student', 'GRADE_APPEAL_SUBMIT', 'Quiz', 'Nộp đơn xin phúc khảo bài thi IELTS Writing Task 2', 'ChangeRequest', '2', null, json_encode(['quiz_id' => 10039]), '::1', 'Edge/128.0', '2026-09-22 14:15:00'],
        [65, 'Manager Long', 'manager', 'APPROVE_CHANGE_REQUEST', 'Manager', 'Phê duyệt đơn chuyển lớp cho học viên Beta', 'ChangeRequest', '3', null, json_encode(['status' => 'approved']), '::1', 'Chrome/128.0', '2026-09-18 16:00:00'],
        [2, 'Teacher Nam', 'teacher', 'DOCUMENT_CREATE', 'Document', 'Đăng tải tài liệu học tập mới: IELTS Writing Task 1 Collocations', 'Document', '1', null, null, '::1', 'Firefox/130.0', '2026-09-18 10:00:00'],
        [1, 'Admin An', 'admin', 'NEWS_CREATE', 'News', 'Đăng thông báo lịch thi thử IELTS Mock Test đợt 2', 'News', '1', null, null, '::1', 'Chrome/128.0', '2026-09-20 09:00:00'],
        [1, 'Admin An', 'admin', 'BACKUP_DATABASE', 'System', 'Sao lưu tự động toàn bộ cơ sở dữ liệu định kỳ', 'System', null, null, json_encode(['size_kb' => 3555]), '127.0.0.1', 'CLI', '2026-09-23 02:00:00'],
    ];

    foreach ($logs as $l) {
        $stmtAudit->execute($l);
    }
    echo "   -> Đã nạp 12 bản ghi audit log thực tế giữa 4 vai trò.\n";

    // =========================================================================
    // HOÀN TẤT TRANSACTION
    // =========================================================================
    $pdo->commit();
    echo "\n>>> HOÀN THÀNH 100%: Dữ liệu nghiệp vụ của 4 tài khoản đã được nạp an toàn và chuẩn xác!\n";

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "LỖI KHI NẠP DỮ LIỆU: " . $e->getMessage() . "\n";
    exit(1);
}
