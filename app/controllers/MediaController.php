<?php
require_once BASE_PATH . '/core/Controller.php';

class MediaController extends Controller
{
    private array $categories = [
        'profile_pic' => [
            'id'    => 'profile_pic',
            'name'  => 'Ảnh đại diện (Avatar)',
            'icon'  => 'account_circle',
            'dir'   => 'profile_pic',
        ],
        'courses' => [
            'id'    => 'courses',
            'name'  => 'Ảnh khóa học',
            'icon'  => 'school',
            'dir'   => 'courses',
        ],
        'class' => [
            'id'    => 'class',
            'name'  => 'Ảnh lớp học',
            'icon'  => 'meeting_room',
            'dir'   => 'class',
        ],
        'news' => [
            'id'    => 'news',
            'name'  => 'Ảnh tin tức',
            'icon'  => 'newspaper',
            'dir'   => 'news',
        ],
        'documents' => [
            'id'    => 'documents',
            'name'  => 'Ảnh tài liệu chung',
            'icon'  => 'folder_open',
            'dir'   => 'documents',
        ],
        'work_sheet_image' => [
            'id'    => 'work_sheet_image',
            'name'  => 'Tài liệu & Đề thi',
            'icon'  => 'description',
            'dir'   => 'work_sheet_image',
            'has_sub' => true,
        ],
    ];

    /**
     * GET /api/media/library
     * Query: category, sub, allowed_categories
     */
    public function library(): void
    {
        $baseLibraryDir = PUBLIC_PATH . '/library_images';
        if (!is_dir($baseLibraryDir)) {
            $this->json([
                'success' => false,
                'message' => 'Thư mục thư viện ảnh không tồn tại.',
                'items'   => [],
            ], 404);
            return;
        }

        $requestedCat = trim($_GET['category'] ?? 'all');
        $requestedSub = trim($_GET['sub'] ?? '');
        $allowedParam = trim($_GET['allowed_categories'] ?? '');

        // ── Phân quyền danh mục theo role ──
        $userRole = currentRole();
        $allowedCatsByRole = match ($userRole) {
            'student' => ['profile_pic'],
            'teacher' => ['profile_pic', 'work_sheet_image', 'documents'],
            default   => array_keys($this->categories), // admin, manager: tất cả
        };

        // Thu hẹp danh mục nếu frontend yêu cầu allowed_categories cụ thể
        if ($allowedParam !== '') {
            $customAllowed = array_filter(array_map('trim', explode(',', $allowedParam)));
            if (!empty($customAllowed)) {
                $allowedCatsByRole = array_values(array_intersect($allowedCatsByRole, $customAllowed));
            }
        }

        // Nếu request 1 danh mục cụ thể mà role không được phép → trả về rỗng
        if ($requestedCat !== 'all' && !in_array($requestedCat, $allowedCatsByRole, true)) {
            $this->json([
                'success' => true,
                'category' => $requestedCat,
                'sub' => $requestedSub,
                'categories' => [],
                'subcategories' => [],
                'items' => [],
            ]);
            return;
        }

        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $items = [];
        $subcategories = [];

        $wsDir = $baseLibraryDir . '/work_sheet_image';
        if (is_dir($wsDir)) {
            $dirs = scandir($wsDir);
            foreach ($dirs as $d) {
                if ($d !== '.' && $d !== '..' && is_dir($wsDir . '/' . $d)) {
                    $subName = match ($d) {
                        'All' => 'Tất cả dạng bài (All)',
                        'L'   => 'Listening (Nghe)',
                        'R'   => 'Reading (Đọc)',
                        'S'   => 'Speaking (Nói)',
                        'W'   => 'Writing (Viết)',
                        default => $d,
                    };
                    $subcategories[] = [
                        'id'   => $d,
                        'name' => $subName,
                    ];
                }
            }
        }

        $catsToScan = ($requestedCat !== 'all' && isset($this->categories[$requestedCat]))
            ? [$requestedCat => $this->categories[$requestedCat]]
            : array_filter($this->categories, fn($k) => in_array($k, $allowedCatsByRole), ARRAY_FILTER_USE_KEY);

        foreach ($catsToScan as $catKey => $catInfo) {
            $targetPath = $baseLibraryDir . '/' . $catInfo['dir'];

            if (!empty($catInfo['has_sub'])) {
                if ($requestedSub !== '') {
                    $subPath = $targetPath . '/' . $requestedSub;
                    if (is_dir($subPath)) {
                        $this->scanFolder($subPath, "library_images/{$catInfo['dir']}/{$requestedSub}", $catKey, $requestedSub, $allowedExts, $items);
                    }
                } else {
                    if (is_dir($targetPath)) {
                        $subDirs = scandir($targetPath);
                        foreach ($subDirs as $sd) {
                            if ($sd !== '.' && $sd !== '..' && is_dir($targetPath . '/' . $sd)) {
                                $this->scanFolder($targetPath . '/' . $sd, "library_images/{$catInfo['dir']}/{$sd}", $catKey, $sd, $allowedExts, $items);
                            }
                        }
                    }
                }
            } else {
                if (is_dir($targetPath)) {
                    $this->scanFolder($targetPath, "library_images/{$catInfo['dir']}", $catKey, '', $allowedExts, $items);
                }
            }
        }

        $this->json([
            'success'       => true,
            'category'      => $requestedCat,
            'sub'           => $requestedSub,
            'categories'    => array_values($this->categories),
            'subcategories' => $subcategories,
            'items'         => $items,
        ]);
    }

    private function scanFolder(string $dirPath, string $relPrefix, string $cat, string $sub, array $allowedExts, array &$items): void
    {
        $files = scandir($dirPath);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            $fullPath = $dirPath . '/' . $file;
            if (is_file($fullPath)) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExts, true)) {
                    $nameWithoutExt = pathinfo($file, PATHINFO_FILENAME);
                    $displayName = $this->formatDisplayName($nameWithoutExt, $cat);

                    $relPath = $relPrefix . '/' . $file;
                    $items[] = [
                        'filename'      => $file,
                        'name'          => $displayName,
                        'relative_path' => $relPath,
                        'url'           => asset($relPath),
                        'category'      => $cat,
                        'sub'           => $sub,
                        'size'          => filesize($fullPath),
                    ];
                }
            }
        }
    }

    private function formatDisplayName(string $rawName, string $cat): string
    {
        if ($cat === 'profile_pic') {
            if (preg_match('/r(\d+)-c(\d+)/i', $rawName, $m)) {
                return "Avatar Mẫu #{$m[1]}-{$m[2]}";
            }
            return "Avatar " . $rawName;
        }

        $clean = str_replace(['_', '-'], ' ', $rawName);
        $clean = preg_replace('/\s+/', ' ', $clean);
        return trim($clean);
    }
}
