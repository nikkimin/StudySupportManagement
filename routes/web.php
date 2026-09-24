<?php
/**
 * routes/web.php - Khai báo tất cả các route của ứng dụng
 * Biến $router đã được inject từ App::run()
 *
 * @var Router $router
 */

// ==========================================
// TRANG CHỦ
// ==========================================
$router->get('', 'HomeController', 'index');
$router->get('home', 'HomeController', 'index');
$router->get('gioi-thieu', 'HomeController', 'about');
$router->get('giao-vien', 'HomeController', 'teachers');
$router->get('lo-trinh', 'HomeController', 'roadmap');

// ==========================================
// KHÓA HỌC - PUBLIC
// ==========================================
$router->get('courses', 'CourseController', 'index');
$router->get('courses/{id}', 'CourseController', 'show');

// ==========================================
// XÁC THỰC - AUTH
// ==========================================
$router->get('auth/login',        'AuthController', 'loginForm');
$router->post('auth/login',       'AuthController', 'login');
$router->get('auth/logout',       'AuthController', 'logout');

$router->post('auth/forgot-password-request', 'AuthController', 'forgotPasswordRequest');

// ==========================================
// TIN TỨC - PUBLIC
// ==========================================
$router->get('tin-tuc', 'NewsController', 'index');
$router->get('news/{slug}', 'NewsController', 'detail');

// ==========================================
// TÀI LIỆU HỌC TẬP & BỘ ĐỀ TỰ LUYỆN
// ==========================================
$router->get('tai-lieu', 'DocumentController', 'index');
$router->get('tai-lieu/{slug}/lam-bai', 'DocumentController', 'practice');
$router->post('tai-lieu/{slug}/nop-bai', 'DocumentController', 'submitPractice');
$router->get('tai-lieu/{slug}/ket-qua/{id}', 'DocumentController', 'practiceResult');
$router->get('tai-lieu/{slug}', 'DocumentController', 'detail');

// ==========================================
// ADMIN - Quản trị viên
// ==========================================
$router->get('admin',                       'AdminController', 'dashboard');
$router->get('admin/dashboard',             'AdminController', 'dashboard');

// Quản lý người dùng
$router->get('admin/users',                 'Admin\UserController', 'index');
$router->get('admin/users/students',        'Admin\UserController', 'students');
$router->post('admin/users/students/quick-add', 'Admin\UserController', 'quickAddStudent');
$router->get('admin/users/staff',           'Admin\UserController', 'staff');
$router->post('admin/users/staff/quick-add','Admin\UserController', 'quickAddStaff');
$router->post('admin/users/toggle-status/{id}', 'Admin\UserController', 'toggleStatus');
$router->get('admin/users/create',          'Admin\UserController', 'create');
$router->post('admin/users/create',         'Admin\UserController', 'store');
$router->get('admin/users/edit/{id}',       'Admin\UserController', 'edit');
$router->post('admin/users/edit/{id}',      'Admin\UserController', 'update');
$router->post('admin/users/delete/{id}',    'Admin\UserController', 'destroy');

// Quản lý hợp đồng & đơn từ
$router->get('admin/contracts',               'Admin\ContractController', 'index');
$router->get('admin/contracts/create',        'Admin\ContractController', 'create');
$router->post('admin/contracts/create',       'Admin\ContractController', 'store');
$router->get('admin/contracts/edit/{id}',     'Admin\ContractController', 'edit');
$router->post('admin/contracts/edit/{id}',    'Admin\ContractController', 'update');
$router->get('admin/contracts/destroy/{id}',  'Admin\ContractController', 'destroy');
$router->post('admin/contracts/destroy/{id}', 'Admin\ContractController', 'destroy');
$router->post('admin/contracts/delete/{id}',  'Admin\ContractController', 'destroy');
$router->get('admin/contracts/show/{id}',    'Admin\ContractController', 'show');

// Quản lý khóa học
$router->get('admin/courses',               'Admin\CourseController', 'index');
$router->get('admin/courses/create',        'Admin\CourseController', 'create');
$router->post('admin/courses/create',       'Admin\CourseController', 'store');
$router->get('admin/courses/edit/{id}',     'Admin\CourseController', 'edit');
$router->post('admin/courses/edit/{id}',    'Admin\CourseController', 'update');
$router->post('admin/courses/delete/{id}',  'Admin\CourseController', 'destroy');

// ── Quản lý lớp học ───────────────────────────────────────────────
$router->get('admin/classes',                             'Admin\\ClassController', 'index');
$router->get('admin/classes/create',                      'Admin\\ClassController', 'create');
$router->post('admin/classes/create',                     'Admin\\ClassController', 'store');
$router->get('admin/classes/edit/{id}',                   'Admin\\ClassController', 'edit');
$router->post('admin/classes/edit/{id}',                  'Admin\\ClassController', 'update');
$router->post('admin/classes/delete/{id}',                'Admin\\ClassController', 'destroy');   // THÊM MỚI
$router->get('admin/classes/{id}',                        'Admin\\ClassController', 'show');       // THÊM MỚI
$router->post('admin/classes/{id}/students/add',          'Admin\\ClassController', 'addStudent'); // THÊM MỚI
$router->post('admin/classes/{id}/students/remove',       'Admin\\ClassController', 'removeStudent'); // THÊM MỚI
$router->post('admin/classes/{id}/sessions/{sessionId}/cancel',  'Admin\\ClassController', 'cancelSession');
$router->post('admin/classes/{id}/sessions/{sessionId}/restore', 'Admin\\ClassController', 'restoreSession');
$router->post('admin/classes/{id}/sessions/add',                 'Admin\\ClassController', 'addSession');

// Quản lý học viên – lớp học
$router->get('admin/enrollments',               'Admin\EnrollmentController', 'index');
$router->get('admin/enrollment',                'Admin\EnrollmentController', 'index');
$router->post('admin/enrollments/assign',       'Admin\EnrollmentController', 'assign');
$router->post('admin/enrollment/assign',        'Admin\EnrollmentController', 'assign');
$router->post('admin/enrollments/remove',       'Admin\EnrollmentController', 'remove');
$router->post('admin/enrollment/remove',        'Admin\EnrollmentController', 'remove');
$router->post('admin/enrollments/delete/{id}',  'Admin\EnrollmentController', 'delete');
$router->post('admin/enrollment/delete/{id}',   'Admin\EnrollmentController', 'delete');
$router->post('admin/enrollments/update/{id}',  'Admin\EnrollmentController', 'update');
$router->post('admin/enrollment/update/{id}',   'Admin\EnrollmentController', 'update');


// Quản lý tin tức
$router->get('admin/news', 'Admin\NewsController', 'index');
$router->get('admin/news/create', 'Admin\NewsController', 'create');
$router->post('admin/news/store', 'Admin\NewsController', 'store');
$router->post('admin/news/upload-image',    'Admin\NewsController', 'uploadImage');
$router->post('admin/news/upload-file',    'Admin\NewsController', 'uploadFile');
$router->get('admin/news/edit/{id}', 'Admin\NewsController', 'edit');
$router->post('admin/news/update/{id}', 'Admin\NewsController', 'update');
$router->post('admin/news/delete/{id}', 'Admin\NewsController', 'destroy');
$router->post('admin/news/update-banner', 'Admin\NewsController', 'updateBanner');

// Quản lý tài liệu học tập
$router->get('admin/documents',             'Admin\DocumentController', 'index');
$router->get('admin/documents/create',      'Admin\DocumentController', 'create');
$router->post('admin/documents/store',       'Admin\DocumentController', 'store');
$router->post('admin/documents/upload-image', 'Admin\DocumentController', 'uploadImage');
$router->post('admin/documents/upload-file', 'Admin\DocumentController', 'uploadFile');
$router->get('admin/documents/edit/{id}',    'Admin\DocumentController', 'edit');
$router->post('admin/documents/update/{id}', 'Admin\DocumentController', 'update');
$router->post('admin/documents/delete/{id}', 'Admin\DocumentController', 'destroy');

// Báo cáo thống kê
$router->get('admin/reports',               'Admin\ReportController', 'index');
$router->get('admin/reports/export',        'Admin\ReportController', 'export');
$router->get('admin/reports/compliance',    'Admin\ReportController', 'compliance');
$router->get('admin/reports/revenue',       'Admin\ReportController', 'revenue');
$router->get('admin/reports/students',      'Admin\ReportController', 'students');
$router->get('api/reports/chart-data',       'Admin\ReportController', 'getChartDataApi');

// Nhật ký kiểm toán hệ thống (Audit Logs)
$router->get('admin/audit-logs',            'Admin\AuditLogController', 'index');
$router->get('admin/audit-logs/detail/{id}','Admin\AuditLogController', 'detail');
$router->get('admin/audit-logs/export',     'Admin\AuditLogController', 'export');
$router->post('admin/audit-logs/prune',     'Admin\AuditLogController', 'prune');

// Alias hỗ trợ truy cập /audit-logs
$router->get('audit-logs',                  'Admin\AuditLogController', 'index');
$router->get('audit-logs/detail/{id}',      'Admin\AuditLogController', 'detail');
$router->get('audit-logs/export',           'Admin\AuditLogController', 'export');
$router->post('audit-logs/prune',           'Admin\AuditLogController', 'prune');

// Phê duyệt thay đổi dữ liệu (Maker-Checker)
$router->get('admin/change-requests',                'Admin\ApprovalController', 'index');
$router->get('admin/change-requests/show/{id}',      'Admin\ApprovalController', 'show');

// Alias hỗ trợ truy cập /change-requests
$router->get('change-requests',                      'Admin\ApprovalController', 'index');
$router->get('change-requests/show/{id}',            'Admin\ApprovalController', 'show');

// Gửi nhắc nhở khẩn cấp cho GV (Admin -> Teacher Action Center)
$router->post('admin/reminders/send',                 'Admin\ReminderController', 'send');


// ==========================================
// MANAGER - Giám đốc Điều hành & Học vụ
// ==========================================
$router->get('manager',                         'ManagerController', 'dashboard');
$router->get('manager/dashboard',               'ManagerController', 'dashboard');

// Phê duyệt thay đổi dữ liệu (Maker-Checker Approval)
$router->get('manager/change-requests',               'ManagerApprovalController', 'index');
$router->get('manager/change-requests/show/{id}',     'ManagerApprovalController', 'show');
$router->post('manager/change-requests/approve/{id}', 'ManagerApprovalController', 'approve');
$router->post('manager/change-requests/reject/{id}',  'ManagerApprovalController', 'reject');
$router->get('manager/change-requests/pending-count', 'ManagerApprovalController', 'countPending');

// Báo cáo & Giám sát tuân thủ
$router->get('manager/reports',                 'Admin\ReportController', 'index');
$router->get('manager/reports/export',          'Admin\ReportController', 'export');
$router->get('manager/reports/compliance',      'Admin\ReportController', 'compliance');
$router->get('manager/reports/revenue',         'Admin\ReportController', 'revenue');
$router->get('manager/reports/students',        'Admin\ReportController', 'students');

// Quản lý & Phê duyệt yêu cầu hỗ trợ / yêu cầu học vụ
$router->get('manager/support',                 'Admin\SupportController', 'index');

// Quản lý hợp đồng đào tạo & nhân sự
$router->get('manager/contracts',               'Admin\ContractController', 'index');
$router->get('manager/contracts/show/{id}',     'Admin\ContractController', 'show');

// Giám sát Đào tạo & Lớp học (View mode)
$router->get('manager/courses',                 'Admin\CourseController', 'index');
$router->get('manager/classes',                 'Admin\ClassController', 'index');
$router->get('manager/classes/{id}',            'Admin\ClassController', 'show');
$router->get('manager/enrollments',             'Admin\EnrollmentController', 'index');

// Danh sách Học viên & Nhân sự (View mode)
$router->get('manager/users/students',          'Admin\UserController', 'students');
$router->get('manager/students',                'Admin\UserController', 'students');
$router->get('manager/users/staff',             'Admin\UserController', 'staff');

// Nhật ký hệ thống (Audit Logs)
$router->get('manager/audit-logs',              'Admin\AuditLogController', 'index');
$router->get('manager/audit-logs/detail/{id}',  'Admin\AuditLogController', 'detail');

// Quản lý đề thi & bài tập (Manager)
$router->get('manager/quizzes',                 'Teacher\QuizController', 'index');
$router->get('manager/quizzes/create',          'Teacher\QuizController', 'create');
$router->post('manager/quizzes/create',         'Teacher\QuizController', 'store');
$router->get('manager/quizzes/edit/{id}',           'Teacher\QuizController', 'edit');
$router->post('manager/quizzes/update/{id}',        'Teacher\QuizController', 'update');
$router->get('manager/quizzes/pending-writing',      'Teacher\QuizController', 'pendingWriting');
$router->get('manager/quizzes/grade-writing/{id}',   'Teacher\QuizController', 'showGradeWriting');
$router->post('manager/quizzes/grade-writing',        'Teacher\QuizController', 'gradeWriting');
$router->get('manager/quizzes/{id}',                 'Teacher\QuizController', 'show');
$router->post('manager/quizzes/toggle/{id}',    'Teacher\QuizController', 'toggle');
$router->post('manager/quizzes/delete/{id}',    'Teacher\QuizController', 'destroy');
$router->get('manager/quizzes/{id}/submissions', 'Teacher\QuizController', 'submissions');
$router->post('manager/quizzes/{id}/grant-attempt', 'Teacher\QuizController', 'grantAttempt');
$router->get('manager/quizzes/review/{id}',     'Teacher\QuizController', 'review');
$router->post('manager/quizzes/attempts/{id}/disqualify', 'Teacher\QuizController', 'disqualifyAttempt');
$router->post('manager/quizzes/attempts/{id}/reset',      'Teacher\QuizController', 'resetAttempt');
$router->post('manager/quizzes/attempts/{id}/delete',     'Teacher\QuizController', 'deleteAttempt');
$router->post('manager/quizzes/attempts/{id}/start-appeal', 'Teacher\QuizController', 'startAppeal');
$router->post('manager/quizzes/appeals/propose',            'Teacher\QuizController', 'proposeGradeAppeal');
$router->get('manager/quizzes/api-info/{id}',             'Teacher\QuizController', 'apiInfo');
$router->post('manager/quizzes/publish-to-document/{id}',   'Teacher\QuizController', 'publishToDocument');
$router->post('manager/quizzes/return-from-document/{id}',    'Teacher\QuizController', 'returnFromDocument');

// Quản lý ca học & điểm danh (Manager)
$router->post('manager/classes/{id}/sessions/add',                 'Admin\ClassController', 'addSession');
$router->post('manager/classes/{id}/sessions/{sessionId}/cancel',  'Admin\ClassController', 'cancelSession');
$router->post('manager/classes/{id}/sessions/{sessionId}/restore', 'Admin\ClassController', 'restoreSession');
$router->get('manager/attendance',                       'Teacher\AttendanceController', 'selectClass');
$router->get('manager/attendance/{classId}/export',      'Teacher\AttendanceController', 'export');
$router->get('manager/attendance/{classId}/report',      'Teacher\AttendanceController', 'report');
$router->get('manager/attendance/{classId}',             'Teacher\AttendanceController', 'index');
$router->get('manager/grades',                           'Teacher\GradeController', 'overview');
$router->get('manager/grades/{classId}/export',          'Teacher\GradeController', 'export');
$router->get('manager/grades/{classId}',                 'Teacher\GradeController', 'index');

// Quản lý ca học & điểm danh & sổ điểm (Admin alias)
$router->get('admin/attendance',                         'Teacher\AttendanceController', 'selectClass');
$router->get('admin/attendance/{classId}/export',        'Teacher\AttendanceController', 'export');
$router->get('admin/attendance/{classId}/report',        'Teacher\AttendanceController', 'report');
$router->get('admin/attendance/{classId}',               'Teacher\AttendanceController', 'index');
$router->get('admin/grades',                             'Teacher\GradeController', 'overview');
$router->get('admin/grades/{classId}/export',            'Teacher\GradeController', 'export');
$router->get('admin/grades/{classId}',                   'Teacher\GradeController', 'index');


// ==========================================
// TEACHER - Giáo viên
// ==========================================
$router->get('teacher',                         'TeacherController', 'dashboard');
$router->get('teacher/dashboard',               'TeacherController', 'dashboard');

// Lớp học của tôi
$router->get('teacher/classes',                 'Teacher\ClassController', 'index');
$router->get('teacher/classes/{id}',            'Teacher\ClassController', 'show');
$router->post('teacher/classes/{id}/quizzes/add', 'Teacher\ClassController', 'addQuiz');
$router->post('teacher/classes/{id}/quizzes/remove', 'Teacher\ClassController', 'removeQuiz');
$router->post('teacher/classes/{id}/sessions/{sessionId}/status', 'Teacher\ClassController', 'updateSessionStatus');

// Lịch dạy
$router->get('teacher/schedule',                'Teacher\ScheduleController', 'index');

// Bài học / Tài liệu
$router->get('teacher/lessons',                 'Teacher\LessonController', 'index');
$router->get('teacher/lessons/create',          'Teacher\LessonController', 'create');
$router->post('teacher/lessons/create',         'Teacher\LessonController', 'store');
$router->get('teacher/lessons/edit/{id}',       'Teacher\LessonController', 'edit');
$router->post('teacher/lessons/edit/{id}',      'Teacher\LessonController', 'update');
$router->post('teacher/lessons/delete/{id}',    'Teacher\LessonController', 'destroy');
$router->get('teacher/lessons/{id}',            'Teacher\LessonController', 'show');

$router->get('admin/lessons',                 'Teacher\LessonController', 'index');
$router->get('admin/lessons/create',          'Teacher\LessonController', 'create');
$router->post('admin/lessons/create',         'Teacher\LessonController', 'store');
$router->get('admin/lessons/edit/{id}',       'Teacher\LessonController', 'edit');
$router->post('admin/lessons/edit/{id}',      'Teacher\LessonController', 'update');
$router->post('admin/lessons/delete/{id}',    'Teacher\LessonController', 'destroy');
$router->get('admin/lessons/{id}',            'Teacher\LessonController', 'show');

// Điểm danh
$router->get('teacher/attendance',                       'Teacher\AttendanceController', 'selectClass');
$router->post('teacher/attendance/save',                 'Teacher\AttendanceController', 'save');
$router->get('teacher/attendance/{classId}/export',      'Teacher\AttendanceController', 'export');
$router->get('teacher/attendance/{classId}/report',      'Teacher\AttendanceController', 'report');
$router->get('teacher/attendance/{classId}',             'Teacher\AttendanceController', 'index');

// Bảng điểm
$router->get('teacher/grades',                  'Teacher\GradeController', 'overview');
$router->get('teacher/grades/{classId}/export', 'Teacher\GradeController', 'export');
$router->get('teacher/grades/{classId}',        'Teacher\GradeController', 'index');
$router->post('teacher/grades/save',            'Teacher\GradeController', 'save');

// Báo cáo chuyên sâu (Trung tâm Báo cáo Lớp học Thống nhất)
$router->get('teacher/reports',                   'TeacherController', 'reports');
$router->get('teacher/reports/grades',            'TeacherController', 'gradesAnalytics');
$router->get('teacher/reports/attendance',        'TeacherController', 'attendanceReport');

// Nhắc nhở khẩn cấp từ Admin
$router->post('teacher/notifications/read-all',   'TeacherController', 'markAllNotificationsRead');
$router->post('teacher/notifications/{id}/read',  'TeacherController', 'markNotificationRead');


// Quản lý kho tài liệu
$router->get('teacher/documents',             'Teacher\DocumentController', 'index');
$router->get('teacher/documents/create',      'Teacher\DocumentController', 'create');
$router->post('teacher/documents/store',       'Teacher\DocumentController', 'store');
$router->post('teacher/documents/upload-image', 'Teacher\DocumentController', 'uploadImage');
$router->get('teacher/documents/edit/{id}',    'Teacher\DocumentController', 'edit');
$router->post('teacher/documents/update/{id}', 'Teacher\DocumentController', 'update');
$router->post('teacher/documents/delete/{id}', 'Teacher\DocumentController', 'destroy');

// Bài kiểm tra trắc nghiệm
$router->get('teacher/quizzes',                 'Teacher\QuizController', 'index');
$router->get('teacher/quizzes/create',          'Teacher\QuizController', 'create');
$router->post('teacher/quizzes/create',         'Teacher\QuizController', 'store');
$router->get('teacher/quizzes/edit/{id}',           'Teacher\QuizController', 'edit');
$router->post('teacher/quizzes/update/{id}',        'Teacher\QuizController', 'update');
$router->get('teacher/quizzes/pending-writing',      'Teacher\QuizController', 'pendingWriting');
$router->get('teacher/quizzes/grade-writing/{id}',   'Teacher\QuizController', 'showGradeWriting');
$router->post('teacher/quizzes/grade-writing',        'Teacher\QuizController', 'gradeWriting');
$router->get('teacher/quizzes/{id}',                 'Teacher\QuizController', 'show');
$router->post('teacher/quizzes/toggle/{id}',    'Teacher\QuizController', 'toggle');
$router->post('teacher/quizzes/delete/{id}',    'Teacher\QuizController', 'destroy');
$router->get('teacher/quizzes/{id}/submissions', 'Teacher\QuizController', 'submissions');
$router->post('teacher/quizzes/{id}/grant-attempt', 'Teacher\QuizController', 'grantAttempt');
$router->get('teacher/quizzes/review/{id}',     'Teacher\QuizController', 'review');
$router->post('teacher/quizzes/attempts/{id}/disqualify', 'Teacher\QuizController', 'disqualifyAttempt');
$router->post('teacher/quizzes/attempts/{id}/reset',      'Teacher\QuizController', 'resetAttempt');
$router->post('teacher/quizzes/attempts/{id}/delete',     'Teacher\QuizController', 'deleteAttempt');
$router->post('teacher/quizzes/attempts/{id}/start-appeal', 'Teacher\QuizController', 'startAppeal');
$router->post('teacher/quizzes/appeals/propose',            'Teacher\QuizController', 'proposeGradeAppeal');
$router->get('teacher/quizzes/api-info/{id}',           'Teacher\QuizController', 'apiInfo');
$router->post('teacher/quizzes/publish-to-document/{id}','Teacher\QuizController', 'publishToDocument');
$router->post('teacher/quizzes/return-from-document/{id}', 'Teacher\QuizController', 'returnFromDocument');

$router->get('admin/quizzes',                 'Teacher\QuizController', 'index');
$router->get('admin/quizzes/create',          'Teacher\QuizController', 'create');
$router->post('admin/quizzes/create',         'Teacher\QuizController', 'store');
$router->get('admin/quizzes/edit/{id}',           'Teacher\QuizController', 'edit');
$router->post('admin/quizzes/update/{id}',        'Teacher\QuizController', 'update');
$router->get('admin/quizzes/pending-writing',      'Teacher\QuizController', 'pendingWriting');
$router->get('admin/quizzes/grade-writing/{id}',   'Teacher\QuizController', 'showGradeWriting');
$router->post('admin/quizzes/grade-writing',        'Teacher\QuizController', 'gradeWriting');
$router->get('admin/quizzes/{id}',                 'Teacher\QuizController', 'show');
$router->post('admin/quizzes/toggle/{id}',    'Teacher\QuizController', 'toggle');
$router->post('admin/quizzes/delete/{id}',    'Teacher\QuizController', 'destroy');
$router->get('admin/quizzes/{id}/submissions', 'Teacher\QuizController', 'submissions');
$router->post('admin/quizzes/{id}/grant-attempt', 'Teacher\QuizController', 'grantAttempt');
$router->get('admin/quizzes/review/{id}',     'Teacher\QuizController', 'review');
$router->post('admin/quizzes/attempts/{id}/disqualify', 'Teacher\QuizController', 'disqualifyAttempt');
$router->post('admin/quizzes/attempts/{id}/reset',      'Teacher\QuizController', 'resetAttempt');
$router->post('admin/quizzes/attempts/{id}/delete',     'Teacher\QuizController', 'deleteAttempt');
$router->post('admin/quizzes/attempts/{id}/start-appeal', 'Teacher\QuizController', 'startAppeal');
$router->post('admin/quizzes/appeals/propose',            'Teacher\QuizController', 'proposeGradeAppeal');
$router->get('admin/quizzes/api-info/{id}',             'Teacher\QuizController', 'apiInfo');
$router->post('admin/quizzes/publish-to-document/{id}',   'Teacher\QuizController', 'publishToDocument');
$router->post('admin/quizzes/return-from-document/{id}',    'Teacher\QuizController', 'returnFromDocument');

// Alias routes cho Quizzes (hỗ trợ truy cập trực tiếp /quizzes/{id}/submissions)
$router->get('quizzes/{id}/submissions',          'Teacher\QuizController', 'submissions');
$router->get('quizzes/review/{id}',              'Teacher\QuizController', 'review');
$router->post('quizzes/attempts/{id}/disqualify', 'Teacher\QuizController', 'disqualifyAttempt');
$router->post('quizzes/attempts/{id}/reset',       'Teacher\QuizController', 'resetAttempt');

// ==========================================
// STUDENT - Học viên
// ==========================================
$router->get('student',                         'StudentController', 'dashboard');
$router->get('student/dashboard',               'StudentController', 'dashboard');
$router->get('student/reports',                 'StudentController', 'analytics');
$router->get('student/reports/analytics',       'StudentController', 'analytics');
$router->get('student/reports/learning-path',   'StudentController', 'learningPath');

// Lịch học
$router->get('student/schedule',                'Student\ScheduleController', 'index');

// Khóa học của tôi
$router->get('student/courses',                 'Student\CourseController', 'index');
$router->get('student/courses/{id}',            'Student\CourseController', 'show');

// Bài học
$router->get('student/lessons/{id}',            'Student\LessonController', 'show');

// Bài tập
$router->get('student/assignments',             'Student\AssignmentController', 'index');
$router->get('student/assignments/{id}',        'Student\AssignmentController', 'show');
$router->post('student/assignments/{id}/submit','Student\AssignmentController', 'submit');

// Kết quả học tập & Chuyên cần
$router->get('student/grades',                  'Student\GradeController', 'index');
$router->get('student/attendance',              'Student\GradeController', 'index');

// Bài kiểm tra (Quiz v2)
$router->get('student/quizzes',                 'Student\QuizController', 'index');
$router->post('student/quizzes/verify-code',    'Student\QuizController', 'verifyCode');
$router->get('student/quizzes/{id}',            'Student\QuizController', 'show');
$router->post('student/quizzes/{id}/submit',    'Student\QuizController', 'submit');
$router->get('student/quizzes/result/{id}',     'Student\QuizController', 'result');
$router->post('student/quizzes/appeal',         'Student\QuizController', 'submitAppeal');

// Hồ sơ cá nhân
$router->get('profile',                         'ProfileController', 'index');
$router->post('profile/update',                 'ProfileController', 'update');
$router->post('profile/avatar',                 'ProfileController', 'updateAvatar');
$router->post('profile/password',               'ProfileController', 'changePassword');

// ==========================================
// PHIẾU ĐÁNH GIÁ KẾT QUẢ (Assessment Reports)
// ==========================================
$router->get('assessments',                    'AssessmentController', 'index');
$router->get('assessments/create',              'AssessmentController', 'create');
$router->post('assessments/create',             'AssessmentController', 'store');
$router->get('assessments/edit/{id}',          'AssessmentController', 'edit');
$router->post('assessments/edit/{id}',         'AssessmentController', 'update');
$router->post('assessments/delete/{id}',       'AssessmentController', 'destroy');
$router->get('assessments/show/{id}',          'AssessmentController', 'show');
$router->get('assessments/{id}',               'AssessmentController', 'show');
$router->get('api/assessments/student-data',   'AssessmentController', 'getStudentData');

// ==========================================
// API - Thông báo (Notifications)
// ==========================================


// ==========================================
// HỖ TRỢ / BÁO LỖI (Support)
// ==========================================
// User side
$router->get('support/show',                    'SupportController', 'show');
$router->get('support/thank-you',               'SupportController', 'thankYou');
$router->get('thank-you',                       'SupportController', 'thankYou');
$router->post('api/support/submit',             'SupportController', 'submit');
$router->post('api/support/register',           'SupportController', 'apiRegister');
$router->get('course-registration',             'SupportController', 'courseRegistrationForm');
$router->post('course-registration/submit',     'SupportController', 'courseRegistrationSubmit');
$router->get('student/course-registration',     'SupportController', 'courseRegistrationForm');
$router->post('student/course-registration/submit', 'SupportController', 'courseRegistrationSubmit');
$router->get('student/class-transfer',          'SupportController', 'classTransferForm');
$router->post('student/class-transfer/submit',  'SupportController', 'classTransferSubmit');
$router->get('support/requests',                'SupportController', 'requests');
$router->get('support/create',                  'SupportController', 'form');
$router->post('support/create',                 'SupportController', 'generalSubmit');
$router->get('support/edit',                    'SupportController', 'editForm');
$router->post('support/edit',                   'SupportController', 'editSubmit');
$router->post('support/delete',                 'SupportController', 'clientDelete');

// Admin side
$router->get('admin/support',                   'Admin\SupportController', 'index');
$router->post('admin/support/complete',         'Admin\SupportController', 'complete');
$router->post('admin/support/approve',          'Admin\SupportController', 'approve');
$router->post('admin/support/reject',           'Admin\SupportController', 'reject');
$router->post('admin/support/start',            'Admin\\SupportController', 'start');
$router->post('admin/support/change-status',    'Admin\SupportController', 'changeStatus');
$router->post('admin/support/delete',           'Admin\SupportController', 'delete');
$router->post('admin/support/bulk-start',       'Admin\SupportController', 'bulkStart');
$router->post('admin/support/bulk-approve',     'Admin\SupportController', 'bulkApprove');
$router->post('admin/support/bulk-reject',      'Admin\SupportController', 'bulkReject');
$router->post('admin/support/bulk-complete',    'Admin\SupportController', 'bulkComplete');
$router->post('admin/support/propose-grade-change', 'Admin\SupportController', 'proposeGradeChange');

// Thông báo học viên (Student notifications)
$router->post('student/notifications/read-all',  'StudentController', 'markAllNotificationsRead');
$router->post('student/notifications/{id}/read', 'StudentController', 'markNotificationRead');

// ==========================================
// MEDIA & PRESET LIBRARY API
// ==========================================
$router->get('api/media/library', 'MediaController', 'library');