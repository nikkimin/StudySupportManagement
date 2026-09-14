<?php
/**
 * BackupController - Quản lý Sao lưu & Phục hồi CSDL 1-Click
 */
class BackupController extends Controller
{
    private string $backupDir;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->backupDir = BASE_PATH . '/storage/backups';
        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0755, true);
        }
    }

    /**
     * Giao diện Trung tâm sao lưu & phục hồi dữ liệu
     */
    public function index(): void
    {
        $files = glob($this->backupDir . '/*.sql') ?: [];
        $backups = [];

        foreach ($files as $file) {
            $filename = basename($file);
            $size = filesize($file);
            $mtime = filemtime($file);

            $backups[] = [
                'filename' => $filename,
                'path'     => $file,
                'size'     => $size,
                'size_fmt' => $this->formatFileSize($size),
                'created'  => date('d/m/Y H:i:s', $mtime),
                'timestamp'=> $mtime,
            ];
        }

        // Sắp xếp bản sao lưu mới nhất lên đầu
        usort($backups, fn($a, $b) => $b['timestamp'] <=> $a['timestamp']);

        // Lấy thống kê CSDL
        $db = Database::getInstance();
        $tables = $db->query("SHOW TABLE STATUS");
        $tableCount = count($tables);
        $totalDataSize = 0;
        foreach ($tables as $t) {
            $totalDataSize += (int)($t['Data_length'] ?? 0) + (int)($t['Index_length'] ?? 0);
        }

        $this->view('admin/backup/index', [
            'title'         => 'Sao lưu & Phục hồi CSDL',
            'currentUser'   => $this->session->currentUser(),
            'backups'       => $backups,
            'tableCount'    => $tableCount,
            'dbSizeFormatted'=> $this->formatFileSize($totalDataSize),
            'dbName'        => DB_NAME,
        ], 'admin');
    }

    /**
     * Tạo bản sao lưu CSDL mới (Xuất 1 file .sql duy nhất)
     */
    public function create(): void
    {
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/backup');
            return;
        }

        try {
            $db = Database::getInstance();
            $pdo = $db->getConnection();

            $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

            $sql = "-- ========================================================\n";
            $sql .= "-- Backup Cơ Sở Dữ Liệu IELTS Login (" . DB_NAME . ")\n";
            $sql .= "-- Thời điểm xuất: " . date('Y-m-d H:i:s') . "\n";
            $sql .= "-- Hệ thống: PHP " . PHP_VERSION . " Pure PDO Export Engine\n";
            $sql .= "-- ========================================================\n\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
            $sql .= "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n";
            $sql .= "SET NAMES " . DB_CHARSET . ";\n\n";

            foreach ($tables as $table) {
                // Lấy cấu trúc bảng
                $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
                $sql .= "-- --------------------------------------------------------\n";
                $sql .= "-- Cấu trúc bảng `{$table}`\n";
                $sql .= "-- --------------------------------------------------------\n";
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
                $sql .= $createRow[1] . ";\n\n";

                // Lấy dữ liệu bảng theo batch
                $count = (int)$pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
                if ($count > 0) {
                    $sql .= "-- Dữ liệu bảng `{$table}` ({$count} dòng)\n";
                    $batchSize = 100;
                    $offset = 0;

                    while ($offset < $count) {
                        $stmt = $pdo->prepare("SELECT * FROM `{$table}` LIMIT ? OFFSET ?");
                        $stmt->bindValue(1, $batchSize, PDO::PARAM_INT);
                        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
                        $stmt->execute();
                        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (!empty($rows)) {
                            $firstRow = $rows[0];
                            $columns = array_keys($firstRow);
                            $colNames = implode('`, `', $columns);

                            $sql .= "INSERT INTO `{$table}` (`{$colNames}`) VALUES \n";
                            $rowSqls = [];

                            foreach ($rows as $r) {
                                $vals = [];
                                foreach ($r as $val) {
                                    if ($val === null) {
                                        $vals[] = 'NULL';
                                    } elseif (is_numeric($val)) {
                                        $vals[] = $val;
                                    } else {
                                        $vals[] = $pdo->quote($val);
                                    }
                                }
                                $rowSqls[] = '(' . implode(', ', $vals) . ')';
                            }
                            $sql .= implode(",\n", $rowSqls) . ";\n";
                        }
                        $offset += $batchSize;
                    }
                    $sql .= "\n";
                }
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

            // Khi tạo sao lưu, chỉ duy trì 1 file sao lưu duy nhất (.sql)
            $existingFiles = glob($this->backupDir . '/*') ?: [];
            foreach ($existingFiles as $ef) {
                if (is_file($ef)) {
                    @unlink($ef);
                }
            }

            $filename = 'backup_ielts_' . date('Ymd_His') . '.sql';
            $destPath = $this->backupDir . '/' . $filename;

            file_put_contents($destPath, $sql);
            $fileSize = filesize($destPath);

            audit_log(
                'DATABASE_BACKUP_CREATED',
                'Backup',
                "Tạo bản sao lưu CSDL: {$filename} (" . $this->formatFileSize($fileSize) . ")",
                'Database',
                $filename,
                null,
                ['filename' => $filename, 'tables_count' => count($tables)]
            );

            $this->session->flash('success', "Tạo bản sao lưu CSDL thành công: {$filename} (" . $this->formatFileSize($fileSize) . ").");
        } catch (Throwable $e) {
            $this->session->flash('error', 'Lỗi khi tạo bản sao lưu: ' . $e->getMessage());
        }

        $this->redirect('admin/backup');
    }

    /**
     * Tải file sao lưu về máy
     */
    public function download(string $filename): void
    {
        $clean = basename($filename);
        if (!str_ends_with(strtolower($clean), '.sql')) {
            $this->session->flash('error', 'Chỉ hỗ trợ tải về tệp tin định dạng .sql.');
            $this->redirect('admin/backup');
            return;
        }

        $path = $this->backupDir . '/' . $clean;

        if (!file_exists($path)) {
            $this->session->flash('error', 'Tệp tin sao lưu không tồn tại.');
            $this->redirect('admin/backup');
            return;
        }

        audit_log(
            'DATABASE_BACKUP_DOWNLOAD',
            'Backup',
            "Tải xuống bản sao lưu CSDL: {$clean}",
            'Database',
            $clean
        );

        header('Content-Description: File Transfer');
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $clean . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    /**
     * Xóa bản sao lưu
     */
    public function delete(string $filename): void
    {
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/backup');
            return;
        }

        $clean = basename($filename);
        if (!str_ends_with(strtolower($clean), '.sql')) {
            $this->session->flash('error', 'Tệp tin không hợp lệ.');
            $this->redirect('admin/backup');
            return;
        }

        $path = $this->backupDir . '/' . $clean;

        if (file_exists($path)) {
            @unlink($path);
            audit_log(
                'DATABASE_BACKUP_DELETED',
                'Backup',
                "Xóa bản sao lưu CSDL: {$clean}",
                'Database',
                $clean
            );
            $this->session->flash('success', "Đã xóa bản sao lưu {$clean}.");
        } else {
            $this->session->flash('error', 'Không tìm thấy tệp tin cần xóa.');
        }

        $this->redirect('admin/backup');
    }

    /**
     * Khôi phục CSDL từ file có sẵn hoặc file tải lên (chỉ .sql)
     */
    public function restore(): void
    {
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/backup');
            return;
        }

        $sqlContent = '';
        $sourceName = '';

        // Trường hợp 1: Chọn từ danh sách có sẵn
        $selectedFile = trim($_POST['selected_file'] ?? '');
        if ($selectedFile !== '') {
            $clean = basename($selectedFile);
            if (!str_ends_with(strtolower($clean), '.sql')) {
                $this->session->flash('error', 'Chỉ chấp nhận tệp tin sao lưu định dạng .sql.');
                $this->redirect('admin/backup');
                return;
            }
            $path = $this->backupDir . '/' . $clean;
            if (file_exists($path)) {
                $sqlContent = file_get_contents($path);
                $sourceName = $clean;
            }
        }

        // Trường hợp 2: Upload file từ máy
        if (empty($sqlContent) && !empty($_FILES['backup_file']['tmp_name'])) {
            $file = $_FILES['backup_file'];
            $origName = $file['name'] ?? '';
            if (!str_ends_with(strtolower($origName), '.sql')) {
                $this->session->flash('error', 'Hệ thống chỉ chấp nhận tệp tin sao lưu định dạng .sql.');
                $this->redirect('admin/backup');
                return;
            }
            $sqlContent = file_get_contents($file['tmp_name']);
            $sourceName = $origName;
        }

        if (empty($sqlContent)) {
            $this->session->flash('error', 'Vui lòng chọn hoặc tải lên một tệp tin sao lưu .sql hợp lệ.');
            $this->redirect('admin/backup');
            return;
        }

        try {
            $db = Database::getInstance();
            $pdo = $db->getConnection();

            // Thực thi nội dung SQL
            $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
            $pdo->exec($sqlContent);
            $pdo->exec("SET FOREIGN_KEY_CHECKS=1");

            audit_log(
                'DATABASE_RESTORED',
                'Backup',
                "Khôi phục cơ sở dữ liệu thành công từ bản sao lưu: {$sourceName}",
                'Database',
                $sourceName
            );

            $this->session->flash('success', "Khôi phục cơ sở dữ liệu thành công từ bản sao lưu [{$sourceName}]!");
        } catch (Throwable $e) {
            $this->session->flash('error', 'Lỗi trong quá trình khôi phục: ' . $e->getMessage());
        }

        $this->redirect('admin/backup');
    }

    private function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}
