<?php
/**
 * HttpCrawlerEngine.php — Trình thu thập & bóc tách UI/Nút bấm & Quét lỗi tự động
 * Hỗ trợ cURL với Cookie Jar cho từng vai trò, phân tích DOM, trích xuất buttons/links/modals/forms.
 */

class HttpCrawlerEngine
{
    private string $baseUrl;
    private string $cookieFile;
    private string $role;
    private array $visitedUrls = [];
    private array $discoveredElements = [];
    private array $logs = [];
    private int $timeout = 8;
    private bool $safeMode = true; // Chế độ an toàn: không tự động ấn các nút xóa dữ liệu vĩnh viễn

    public function __construct(string $baseUrl = 'http://localhost/EnglishDoAn', string $role = 'guest', bool $safeMode = true)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->role = $role;
        $this->safeMode = $safeMode;

        $cookieDir = __DIR__ . '/cookies';
        if (!is_dir($cookieDir)) {
            mkdir($cookieDir, 0777, true);
        }
        $this->cookieFile = $cookieDir . '/cookie_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $role) . '.txt';
        
        // Reset cookie file khi khởi tạo
        if (file_exists($this->cookieFile)) {
            @unlink($this->cookieFile);
        }
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function resetSession(): void
    {
        if (file_exists($this->cookieFile)) {
            @unlink($this->cookieFile);
        }
        $this->visitedUrls = [];
    }

    /**
     * Gửi HTTP Request (GET hoặc POST)
     */
    public function request(string $url, string $method = 'GET', array $postData = [], array $headers = []): array
    {
        $normalizedUrl = $this->normalizeUrl($url);
        $startTime = microtime(true);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $normalizedUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $this->cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $this->cookieFile);
        curl_setopt($ch, CURLOPT_USERAGENT, 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $defaultHeaders = [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
            'Accept-Language: vi-VN,vi;q=0.9,en-US;q=0.8,en;q=0.7',
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($defaultHeaders, $headers));

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        }

        $responseBody = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $effectiveUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE) ?: '';
        $curlError = curl_error($ch);
        $curlErrno = curl_errno($ch);
        curl_close($ch);

        $durationMs = round((microtime(true) - $startTime) * 1000, 2);

        $result = [
            'requested_url'  => $normalizedUrl,
            'effective_url'  => $effectiveUrl,
            'method'         => strtoupper($method),
            'status_code'    => $httpCode,
            'content_type'   => $contentType,
            'body'           => $responseBody ?: '',
            'duration_ms'    => $durationMs,
            'curl_error'     => $curlError,
            'curl_errno'     => $curlErrno,
            'errors'         => [],
            'warnings'       => [],
        ];

        // Phân tích lỗi ngay sau khi nhận phản hồi
        $this->analyzeErrors($result);

        return $result;
    }

    public function get(string $url, array $headers = []): array
    {
        return $this->request($url, 'GET', [], $headers);
    }

    public function post(string $url, array $postData = [], array $headers = []): array
    {
        return $this->request($url, 'POST', $postData, $headers);
    }

    /**
     * Tự động đăng nhập với email và password
     */
    public function login(string $email, string $password): array
    {
        $loginPageUrl = $this->baseUrl . '/auth/login';
        $getRes = $this->get($loginPageUrl);

        if ($getRes['status_code'] !== 200) {
            return [
                'success' => false,
                'message' => "Không thể mở trang đăng nhập (HTTP {$getRes['status_code']})",
                'response' => $getRes
            ];
        }

        $csrfToken = $this->extractCsrfToken($getRes['body']);
        if (!$csrfToken) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy _csrf_token trong trang đăng nhập',
                'response' => $getRes
            ];
        }

        $postRes = $this->post($loginPageUrl, [
            '_csrf_token' => $csrfToken,
            'email'       => $email,
            'password'    => $password,
        ]);

        // Kiểm tra xem có đăng nhập thành công hay không (chuyển hướng sang dashboard hoặc không còn ở auth/login)
        $isLoggedIn = !str_contains($postRes['effective_url'], '/auth/login') && $postRes['status_code'] === 200;

        // Nếu trong body chứa thông báo lỗi flash
        if (str_contains($postRes['body'], 'Email hoặc mật khẩu không đúng') || 
            str_contains($postRes['body'], 'Tài khoản đã bị vô hiệu hóa') ||
            str_contains($postRes['body'], 'Phiên làm việc hết hạn')) {
            $isLoggedIn = false;
        }

        return [
            'success'       => $isLoggedIn,
            'csrf_token'    => $csrfToken,
            'effective_url' => $postRes['effective_url'],
            'status_code'   => $postRes['status_code'],
            'message'       => $isLoggedIn ? "Đăng nhập thành công vai trò {$this->role} ({$email})" : "Đăng nhập thất bại ({$email})",
            'response'      => $postRes
        ];
    }

    /**
     * Trích xuất _csrf_token từ HTML
     */
    public function extractCsrfToken(string $html): ?string
    {
        if (preg_match('/name=["\']_csrf_token["\']\s+value=["\']([^"\']+)["\']/i', $html, $matches)) {
            return $matches[1];
        }
        if (preg_match('/value=["\']([^"\']+)["\']\s+name=["\']_csrf_token["\']/i', $html, $matches)) {
            return $matches[1];
        }
        if (preg_match('/<meta\s+name=["\']csrf-token["\']\s+content=["\']([^"\']+)["\']/i', $html, $matches)) {
            return $matches[1];
        }
        return null;
    }

    /**
     * Bóc tách toàn bộ DOM: Links, Buttons, Modals, Forms
     */
    public function parsePageElements(string $html, string $currentUrl): array
    {
        $elements = [
            'links'   => [],
            'buttons' => [],
            'modals'  => [],
            'forms'   => [],
        ];

        if (empty(trim($html))) {
            return $elements;
        }

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        // Xử lý UTF-8 an toàn cho DOMDocument
        @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        // 1. Tìm tất cả Modal IDs trên trang
        $modalNodes = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " modal ")] | //*[@id and contains(@class, "modal")]');
        if ($modalNodes) {
            foreach ($modalNodes as $modalNode) {
                if ($modalNode instanceof DOMElement && $modalNode->hasAttribute('id')) {
                    $elements['modals'][] = $modalNode->getAttribute('id');
                }
            }
        }

        // 2. Tìm tất cả thẻ <a> (Links & Action Links) ngoài thẻ script
        $aNodes = $xpath->query('//a[@href and not(ancestor::script)]');
        if ($aNodes) {
            foreach ($aNodes as $aNode) {
                if (!($aNode instanceof DOMElement)) continue;
                $href = trim($aNode->getAttribute('href'));
                $text = trim(preg_replace('/\s+/', ' ', $aNode->textContent));
                $class = $aNode->getAttribute('class');
                $id = $aNode->getAttribute('id');
                $target = $aNode->getAttribute('data-bs-target') ?: $aNode->getAttribute('data-target');
                $toggle = $aNode->getAttribute('data-bs-toggle') ?: $aNode->getAttribute('data-toggle');

                // Bỏ qua mailto, tel, javascript:void(0), #, template tokens (${...})
                if (empty($href) || $href === '#' || str_starts_with(strtolower($href), 'javascript:') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:') || str_contains($href, '${')) {
                    continue;
                }

                $fullUrl = $this->resolveUrl($href, $currentUrl);

                $elements['links'][] = [
                    'href'            => $href,
                    'full_url'        => $fullUrl,
                    'text'            => $text ?: '[Icon/Graphic]',
                    'class'           => $class,
                    'id'              => $id,
                    'data_bs_target'  => $target,
                    'data_bs_toggle'  => $toggle,
                    'is_internal'     => $this->isInternalUrl($fullUrl),
                    'is_destructive'  => $this->isDestructiveUrl($fullUrl),
                ];
            }
        }

        // 3. Tìm tất cả thẻ <button> và <input type="button|submit"> (Buttons)
        $buttonNodes = $xpath->query('//button | //input[@type="button" or @type="submit"]');
        if ($buttonNodes) {
            foreach ($buttonNodes as $btnNode) {
                if (!($btnNode instanceof DOMElement)) continue;
                $text = trim(preg_replace('/\s+/', ' ', $btnNode->textContent ?: $btnNode->getAttribute('value')));
                $class = $btnNode->getAttribute('class');
                $id = $btnNode->getAttribute('id');
                $type = $btnNode->getAttribute('type') ?: 'button';
                $target = $btnNode->getAttribute('data-bs-target') ?: $btnNode->getAttribute('data-target');
                $toggle = $btnNode->getAttribute('data-bs-toggle') ?: $btnNode->getAttribute('data-toggle');
                $onclick = $btnNode->getAttribute('onclick');
                $dataUrl = $btnNode->getAttribute('data-url') ?: $btnNode->getAttribute('data-href');
                $formAction = $btnNode->getAttribute('formaction');

                $elements['buttons'][] = [
                    'text'           => $text ?: '[Icon/No-Label]',
                    'type'           => $type,
                    'id'             => $id,
                    'class'          => $class,
                    'data_bs_target' => $target,
                    'data_bs_toggle' => $toggle,
                    'onclick'        => $onclick,
                    'data_url'       => $dataUrl ? $this->resolveUrl($dataUrl, $currentUrl) : null,
                    'form_action'    => $formAction ? $this->resolveUrl($formAction, $currentUrl) : null,
                ];
            }
        }

        // 4. Tìm tất cả Forms
        $formNodes = $xpath->query('//form');
        if ($formNodes) {
            foreach ($formNodes as $formNode) {
                if (!($formNode instanceof DOMElement)) continue;
                $action = $formNode->getAttribute('action') ?: $currentUrl;
                $method = strtoupper($formNode->getAttribute('method') ?: 'GET');
                $id = $formNode->getAttribute('id');
                $class = $formNode->getAttribute('class');

                $inputs = [];
                $inputNodes = $xpath->query('.//input | .//select | .//textarea', $formNode);
                if ($inputNodes) {
                    foreach ($inputNodes as $inp) {
                        if ($inp instanceof DOMElement && $inp->hasAttribute('name')) {
                            $inputs[] = [
                                'name'  => $inp->getAttribute('name'),
                                'type'  => $inp->getAttribute('type') ?: $inp->nodeName,
                                'value' => $inp->getAttribute('value') ?: '',
                            ];
                        }
                    }
                }

                $elements['forms'][] = [
                    'id'          => $id,
                    'class'       => $class,
                    'action'      => $this->resolveUrl($action, $currentUrl),
                    'raw_action'  => $action,
                    'method'      => $method,
                    'inputs'      => $inputs,
                ];
            }
        }

        return $elements;
    }

    /**
     * Phân tích lỗi kỹ thuật từ HTTP Response & Body
     */
    public function analyzeErrors(array &$res): void
    {
        $code = $res['status_code'];
        $body = $res['body'];
        $url = $res['effective_url'];

        // 1. Kiểm tra HTTP Status Codes
        if ($code >= 500) {
            $res['errors'][] = [
                'type'    => 'HTTP_5XX_SERVER_ERROR',
                'code'    => $code,
                'message' => "Máy chủ trả về mã lỗi HTTP {$code} tại {$url}",
            ];
        } elseif ($code === 404) {
            $res['errors'][] = [
                'type'    => 'HTTP_404_NOT_FOUND',
                'code'    => 404,
                'message' => "Không tìm thấy trang (HTTP 404) tại {$url}",
            ];
        } elseif ($code === 403) {
            $res['warnings'][] = [
                'type'    => 'HTTP_403_FORBIDDEN',
                'code'    => 403,
                'message' => "Truy cập bị từ chối (HTTP 403) tại {$url}",
            ];
        } elseif ($code === 0) {
            $res['errors'][] = [
                'type'    => 'NETWORK_OR_TIMEOUT_ERROR',
                'code'    => 0,
                'message' => "Không thể kết nối hoặc timeout: {$res['curl_error']} ({$url})",
            ];
        }

        if (empty($body) && $code === 200) {
            $res['warnings'][] = [
                'type'    => 'EMPTY_RESPONSE_BODY',
                'code'    => 200,
                'message' => "Phản hồi rỗng (0 bytes) tại {$url}",
            ];
            return;
        }

        // 2. Kiểm tra PHP Errors / Warnings / Notices / Fatal Exceptions trong Body
        $errorPatterns = [
            'PHP_FATAL_ERROR'   => '/Fatal error:\s*(.+)/i',
            'PHP_PARSE_ERROR'   => '/Parse error:\s*(.+)/i',
            'PHP_WARNING'       => '/Warning:\s*(.+)/i',
            'PHP_NOTICE'        => '/Notice:\s*(.+)/i',
            'PHP_DEPRECATED'    => '/Deprecated:\s*(.+)/i',
            'PHP_EXCEPTION'     => '/Uncaught\s+([a-zA-Z0-9_\\\\]*Exception|\w+Error):\s*(.+)/i',
            'DB_SQL_ERROR'      => '/(SQLSTATE\[\w+\]|PDOException|SQL syntax.*?MySQL)/i',
            'UNDEFINED_VAR'     => '/Undefined variable:\s*\$?([a-zA-Z0-9_]+)/i',
            'UNDEFINED_KEY'     => '/Undefined array key\s*["\']?([^"\'\s]+)["\']?/i',
            'UNDEFINED_METHOD'  => '/Call to undefined (method|function)\s*([a-zA-Z0-9_:\\\\]+)/i',
        ];

        foreach ($errorPatterns as $errType => $pattern) {
            if (preg_match_all($pattern, $body, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $rawMsg = trim(strip_tags($match[0]));
                    // Lọc bớt HTML dư thừa nếu quá dài
                    $cleanMsg = mb_substr($rawMsg, 0, 200);

                    if (in_array($errType, ['PHP_FATAL_ERROR', 'PHP_PARSE_ERROR', 'PHP_EXCEPTION', 'DB_SQL_ERROR', 'UNDEFINED_METHOD'])) {
                        $res['errors'][] = [
                            'type'    => $errType,
                            'code'    => 500,
                            'message' => $cleanMsg,
                        ];
                    } else {
                        $res['warnings'][] = [
                            'type'    => $errType,
                            'code'    => 200,
                            'message' => $cleanMsg,
                        ];
                    }
                }
            }
        }
    }

    /**
     * Xác thực liên kết giữa Nút bấm và Modal ID trong DOM
     */
    public function validateModalButtons(array $buttons, array $modalIds, string $pageUrl): array
    {
        $issues = [];
        foreach ($buttons as $btn) {
            $toggle = $btn['data_bs_toggle'];
            $target = $btn['data_bs_target'];

            if ($toggle === 'modal' && !empty($target)) {
                $targetId = ltrim($target, '#');
                if (!in_array($targetId, $modalIds)) {
                    $issues[] = [
                        'type'        => 'BROKEN_MODAL_TARGET',
                        'button_text' => $btn['text'],
                        'target_id'   => $target,
                        'page_url'    => $pageUrl,
                        'message'     => "Nút [{$btn['text']}] mở modal '{$target}' nhưng ID modal này không tồn tại trên trang!",
                    ];
                }
            }
        }
        return $issues;
    }

    /**
     * Chuẩn hóa URL tương đối thành tuyệt đối
     */
    public function resolveUrl(string $relativeUrl, string $currentUrl): string
    {
        $relativeUrl = trim($relativeUrl);
        if (empty($relativeUrl) || $relativeUrl === '#') {
            return $currentUrl;
        }

        // Nếu đã là absolute URL có http:// hoặc https://
        if (preg_match('/^https?:\/\//i', $relativeUrl)) {
            return $relativeUrl;
        }

        // Xử lý relative path bắt đầu bằng /
        if (str_starts_with($relativeUrl, '/')) {
            $parts = parse_url($this->baseUrl);
            $scheme = $parts['scheme'] ?? 'http';
            $host = $parts['host'] ?? 'localhost';
            $port = isset($parts['port']) ? ':' . $parts['port'] : '';
            return "{$scheme}://{$host}{$port}{$relativeUrl}";
        }

        // Nếu là relative path từ currentUrl
        $base = rtrim($currentUrl, '/');
        // Bỏ query string nếu có khi resolve path
        if (str_contains($base, '?')) {
            $base = substr($base, 0, strpos($base, '?'));
        }

        if (str_starts_with($relativeUrl, '?')) {
            return $base . $relativeUrl;
        }

        return $this->baseUrl . '/' . ltrim($relativeUrl, '/');
    }

    /**
     * Chuẩn hóa URL (bỏ hash #, chuẩn hóa dấu gạch chéo)
     */
    public function normalizeUrl(string $url): string
    {
        $url = trim($url);
        // Bỏ fragment #
        if (str_contains($url, '#')) {
            $url = substr($url, 0, strpos($url, '#'));
        }
        return $url;
    }

    /**
     * Kiểm tra URL có thuộc website hiện tại không
     */
    public function isInternalUrl(string $url): bool
    {
        if (empty($url) || $url === '#') return false;
        return str_starts_with($url, $this->baseUrl);
    }

    /**
     * Kiểm tra URL có phải là hành động nguy hiểm/xóa dữ liệu không
     */
    public function isDestructiveUrl(string $url): bool
    {
        $destructiveKeywords = ['/delete', '/destroy', '/remove', '/bulk-delete', '/wipe'];
        $lower = strtolower($url);
        foreach ($destructiveKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                return true;
            }
        }
        return false;
    }
}
