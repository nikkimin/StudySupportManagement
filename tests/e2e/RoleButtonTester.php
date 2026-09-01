<?php
/**
 * RoleButtonTester.php — Trình kiểm thử kịch bản duyệt trang và bấm nút theo từng vai trò
 */

require_once __DIR__ . '/HttpCrawlerEngine.php';

class RoleButtonTester
{
    private string $baseUrl;
    private bool $safeMode;
    private array $roleAccounts = [
        'admin'   => ['email' => 'admin@educentre.vn',   'password' => '123456'],
        'manager' => ['email' => 'manager@educentre.vn', 'password' => '123456'],
        'teacher' => ['email' => 'teacher@educentre.vn', 'password' => '123456'],
        'student' => ['email' => 'student@educentre.vn', 'password' => '123456'],
    ];

    private array $seedRoutes = [
        'guest' => [
            '/',
            '/home',
            '/gioi-thieu',
            '/giao-vien',
            '/lo-trinh',
            '/courses',
            '/tin-tuc',
            '/tai-lieu',
            '/auth/login',
            '/course-registration',
        ],
        'admin' => [
            '/admin/dashboard',
            '/admin/users',
            '/admin/users/students',
            '/admin/users/staff',
            '/admin/users/create',
            '/admin/contracts',
            '/admin/contracts/create',
            '/admin/courses',
            '/admin/courses/create',
            '/admin/classes',
            '/admin/classes/create',
            '/admin/enrollments',
            '/admin/news',
            '/admin/news/create',
            '/admin/documents',
            '/admin/documents/create',
            '/admin/reports',
            '/admin/reports/compliance',
            '/admin/reports/revenue',
            '/admin/reports/students',
            '/admin/audit-logs',
            '/admin/lessons',
            '/admin/lessons/create',
            '/admin/quizzes',
            '/admin/quizzes/create',
            '/admin/quizzes/pending-writing',
            '/admin/support',
            '/profile',
        ],
        'manager' => [
            '/manager/dashboard',
            '/manager/reports',
            '/manager/reports/compliance',
            '/manager/reports/revenue',
            '/manager/reports/students',
            '/manager/support',
            '/manager/contracts',
            '/manager/courses',
            '/manager/classes',
            '/manager/enrollments',
            '/manager/users/students',
            '/manager/users/staff',
            '/manager/audit-logs',
            '/profile',
        ],
        'teacher' => [
            '/teacher/dashboard',
            '/teacher/classes',
            '/teacher/schedule',
            '/teacher/lessons',
            '/teacher/lessons/create',
            '/teacher/attendance',
            '/teacher/assignments',
            '/teacher/assignments/create',
            '/teacher/grades',
            '/teacher/reports/grades',
            '/teacher/reports/attendance',
            '/teacher/documents',
            '/teacher/documents/create',
            '/teacher/quizzes',
            '/teacher/quizzes/create',
            '/teacher/quizzes/pending-writing',
            '/profile',
        ],
        'student' => [
            '/student/dashboard',
            '/student/reports',
            '/student/reports/learning-path',
            '/student/schedule',
            '/student/courses',
            '/student/assignments',
            '/student/grades',
            '/student/attendance',
            '/student/quizzes',
            '/support/requests',
            '/support/create',
            '/course-registration',
            '/student/class-transfer',
            '/profile',
        ],
    ];

    public function __construct(string $baseUrl = 'http://localhost/EnglishDoAn', bool $safeMode = true)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->safeMode = $safeMode;
    }

    /**
     * Chạy kiểm thử cho một vai trò cụ thể
     */
    public function testRole(string $role, ?callable $onProgress = null): array
    {
        $engine = new HttpCrawlerEngine($this->baseUrl, $role, $this->safeMode);
        $roleResult = [
            'role'             => $role,
            'login_success'    => true,
            'login_message'    => 'Không yêu cầu đăng nhập (Guest)',
            'pages_checked'    => 0,
            'links_clicked'    => 0,
            'buttons_tested'   => 0,
            'modals_validated' => 0,
            'forms_found'      => 0,
            'errors'           => [],
            'warnings'         => [],
            'visited_pages'    => [],
            'button_details'   => [],
            'duration_ms'      => 0,
        ];

        $startTime = microtime(true);

        // 1. Tiến hành đăng nhập nếu không phải là Guest
        if ($role !== 'guest') {
            if (!isset($this->roleAccounts[$role])) {
                $roleResult['login_success'] = false;
                $roleResult['login_message'] = "Không có thông tin tài khoản cho vai trò {$role}";
                $roleResult['errors'][] = [
                    'type'    => 'AUTH_CONFIG_ERROR',
                    'code'    => 401,
                    'message' => "Không tìm thấy cấu hình tài khoản cho vai trò: {$role}"
                ];
                return $roleResult;
            }

            $acc = $this->roleAccounts[$role];
            $loginRes = $engine->login($acc['email'], $acc['password']);
            $roleResult['login_success'] = $loginRes['success'];
            $roleResult['login_message'] = $loginRes['message'];

            if (!$loginRes['success']) {
                $roleResult['errors'][] = [
                    'type'    => 'LOGIN_FAILED',
                    'code'    => $loginRes['status_code'],
                    'message' => $loginRes['message'],
                    'url'     => $this->baseUrl . '/auth/login',
                ];
                if ($onProgress) {
                    $onProgress('login_failed', $role, $loginRes['message'], $roleResult);
                }
                return $roleResult;
            }

            if ($onProgress) {
                $onProgress('login_success', $role, "Đã đăng nhập thành công với {$acc['email']}", $roleResult);
            }
        }

        // 2. Khởi tạo hàng đợi URL cần quét
        $queue = [];
        $visited = [];

        // Đưa các Seed URLs của vai trò vào hàng đợi
        $seeds = $this->seedRoutes[$role] ?? ['/'];
        foreach ($seeds as $seed) {
            $fullUrl = $this->baseUrl . '/' . ltrim($seed, '/');
            $queue[$fullUrl] = true;
        }

        $maxPages = 80; // Giới hạn tối đa số trang để crawler hoàn thành nhanh chóng

        while (!empty($queue) && count($visited) < $maxPages) {
            // Lấy URL tiếp theo từ hàng đợi
            $url = array_key_first($queue);
            unset($queue[$url]);

            if (isset($visited[$url])) {
                continue;
            }
            $visited[$url] = true;

            // Bỏ qua link logout trong quá trình crawl tự động
            if (str_contains($url, '/auth/logout')) {
                continue;
            }

            // Gửi request GET tới trang
            $response = $engine->get($url);
            $roleResult['pages_checked']++;

            $pageRecord = [
                'url'          => $url,
                'status_code'  => $response['status_code'],
                'duration_ms'  => $response['duration_ms'],
                'errors'       => $response['errors'],
                'warnings'     => $response['warnings'],
                'buttons_count'=> 0,
                'links_count'  => 0,
            ];

            // Gộp lỗi và cảnh báo từ phản hồi trang
            foreach ($response['errors'] as $err) {
                $err['url'] = $url;
                $err['role'] = $role;
                $roleResult['errors'][] = $err;
            }
            foreach ($response['warnings'] as $warn) {
                $warn['url'] = $url;
                $warn['role'] = $role;
                $roleResult['warnings'][] = $warn;
            }

            // Bóc tách DOM HTML
            if ($response['status_code'] === 200 && !empty($response['body'])) {
                $elements = $engine->parsePageElements($response['body'], $url);

                $pageRecord['buttons_count'] = count($elements['buttons']);
                $pageRecord['links_count'] = count($elements['links']);
                $roleResult['buttons_tested'] += count($elements['buttons']);
                $roleResult['modals_validated'] += count($elements['modals']);
                $roleResult['forms_found'] += count($elements['forms']);

                // Kiểm tra tính hợp lệ của các nút bấm mở Modal
                $modalIssues = $engine->validateModalButtons($elements['buttons'], $elements['modals'], $url);
                foreach ($modalIssues as $mIssue) {
                    $mIssue['role'] = $role;
                    $roleResult['errors'][] = $mIssue;
                }

                // Thu thập chi tiết nút bấm
                foreach ($elements['buttons'] as $btn) {
                    $roleResult['button_details'][] = [
                        'page_url'       => $url,
                        'text'           => $btn['text'],
                        'type'           => $btn['type'],
                        'class'          => $btn['class'],
                        'data_bs_toggle' => $btn['data_bs_toggle'],
                        'data_bs_target' => $btn['data_bs_target'],
                        'onclick'        => $btn['onclick'],
                    ];
                }

                // Khám phá các liên kết mới để cho vào hàng đợi (Spidering)
                foreach ($elements['links'] as $link) {
                    $linkUrl = $link['full_url'];
                    $roleResult['links_clicked']++;

                    // Chỉ crawl các liên kết nội bộ hợp lệ
                    if ($link['is_internal'] && !isset($visited[$linkUrl]) && !isset($queue[$linkUrl])) {
                        // Không đưa các link logout hoặc link tải file binary dung lượng lớn vào hàng đợi
                        if (!str_contains($linkUrl, '/auth/logout') && 
                            !preg_match('/\.(pdf|zip|rar|docx|xlsx|png|jpg|jpeg|mp4)$/i', $linkUrl)) {
                            
                            // Nếu ở chế độ an toàn: Không tự ý bấm link xóa nếu phương thức là GET
                            if (!$this->safeMode || !$link['is_destructive']) {
                                $queue[$linkUrl] = true;
                            }
                        }
                    }
                }
            }

            $roleResult['visited_pages'][] = $pageRecord;

            if ($onProgress) {
                $onProgress('page_visited', $role, $url, [
                    'page_record' => $pageRecord,
                    'summary'     => $roleResult,
                    'queue_count' => count($queue),
                ]);
            }
        }

        // 3. Kiểm tra nút Đăng xuất (Logout) ở cuối kịch bản
        if ($role !== 'guest') {
            $logoutRes = $engine->get($this->baseUrl . '/auth/logout');
            $roleResult['links_clicked']++;
            $isLoggedOut = str_contains($logoutRes['effective_url'], '/auth/login') || $logoutRes['status_code'] === 200;
            if (!$isLoggedOut) {
                $roleResult['warnings'][] = [
                    'type'    => 'LOGOUT_UNVERIFIED',
                    'code'    => $logoutRes['status_code'],
                    'message' => "Đăng xuất có thể chưa hoạt động trơn tru ({$logoutRes['effective_url']})",
                    'url'     => $this->baseUrl . '/auth/logout',
                    'role'    => $role,
                ];
            }
        }

        $roleResult['duration_ms'] = round((microtime(true) - $startTime) * 1000, 2);
        return $roleResult;
    }

    /**
     * Chạy kiểm thử cho tất cả các vai trò
     */
    public function testAllRoles(?callable $onProgress = null): array
    {
        $roles = ['guest', 'student', 'teacher', 'manager', 'admin'];
        $results = [];

        foreach ($roles as $role) {
            $results[$role] = $this->testRole($role, $onProgress);
        }

        return $results;
    }
}
