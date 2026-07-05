<?php
/**
 * Admin Reports - Thống kê báo cáo
 * @var array $stats
 * @var int $passRate
 * @var int $attendanceRate
 * @var string $enrollmentTrend (JSON)
 * @var array $recentStudents
 */
$stats = $stats ?? ['total_students'=>0, 'total_teachers'=>0, 'total_courses'=>0, 'total_classes'=>0];
$passRate = $passRate ?? 0;
$attendanceRate = $attendanceRate ?? 0;
$enrollmentTrend = $enrollmentTrend ?? '{}';
$recentStudents = $recentStudents ?? [];
?>

<!-- Import Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="mb-4">
    <h2 class="fw-bolder mb-1" style="font-size:2rem;letter-spacing:-.5px;">
        <span class="material-symbols-outlined fs-2 text-primary-custom align-middle me-2">analytics</span>
        Thống kê Báo cáo
    </h2>
    <p class="text-outline mb-0">Phân tích chuyên sâu về nhân sự, học vụ và xu hướng tuyển sinh của trung tâm.</p>
</div>

<!-- 1. Top Summary Cards -->
<div class="row g-3 mb-4">
    <!-- Học viên -->
    <div class="col-6 col-md-3">
        <div class="card-custom h-100 p-3" style="border-left: 4px solid var(--primary);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-outline fw-bolder text-uppercase" style="font-size:0.75rem;">Học viên</span>
                <span class="material-symbols-outlined" style="color:var(--primary);font-size:1.5rem;">school</span>
            </div>
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--on-surface);">
                <?= number_format($stats['total_students']) ?>
            </div>
        </div>
    </div>
    
    <!-- Giáo viên -->
    <div class="col-6 col-md-3">
        <div class="card-custom h-100 p-3" style="border-left: 4px solid #F57C00;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-outline fw-bolder text-uppercase" style="font-size:0.75rem;">Giáo viên</span>
                <span class="material-symbols-outlined" style="color:#F57C00;font-size:1.5rem;">assignment_ind</span>
            </div>
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--on-surface);">
                <?= number_format($stats['total_teachers']) ?>
            </div>
        </div>
    </div>

    <!-- Lớp học -->
    <div class="col-6 col-md-3">
        <div class="card-custom h-100 p-3" style="border-left: 4px solid var(--secondary);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-outline fw-bolder text-uppercase" style="font-size:0.75rem;">Lớp học đang mở</span>
                <span class="material-symbols-outlined" style="color:var(--secondary);font-size:1.5rem;">class</span>
            </div>
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--on-surface);">
                <?= number_format($stats['total_classes']) ?>
            </div>
        </div>
    </div>

    <!-- Khóa học -->
    <div class="col-6 col-md-3">
        <div class="card-custom h-100 p-3" style="border-left: 4px solid var(--tertiary);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-outline fw-bolder text-uppercase" style="font-size:0.75rem;">Khóa học</span>
                <span class="material-symbols-outlined" style="color:var(--tertiary);font-size:1.5rem;">menu_book</span>
            </div>
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--on-surface);">
                <?= number_format($stats['total_courses']) ?>
            </div>
        </div>
    </div>
</div>

<!-- 2. Charts & Academic Quality -->
<div class="row g-4 mb-4">
    
    <!-- Biểu đồ tuyển sinh -->
    <div class="col-12 col-lg-8">
        <div class="card-custom h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bolder mb-0">Xu hướng Tuyển sinh</h5>
                <span class="badge rounded-pill" style="background:var(--surface-container-high);color:var(--outline);">6 tháng gần nhất</span>
            </div>
            <div style="position: relative; height:300px; width:100%">
                <canvas id="enrollmentChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chất lượng học vụ -->
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100 p-4">
            <h5 class="fw-bolder mb-4">Chất lượng Học vụ</h5>
            
            <!-- Tỷ lệ Đạt -->
            <div class="mb-4">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold" style="font-size:0.9rem;">Tỷ lệ học viên Đạt (>= 5.0)</span>
                    <span class="fw-bolder" style="color:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;"><?= $passRate ?>%</span>
                </div>
                <div class="progress" style="height: 8px; border-radius: 2px; background:var(--surface-container-high);">
                    <div class="progress-bar" role="progressbar" style="width: <?= $passRate ?>%; background: <?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>; border-radius: 2px;"></div>
                </div>
                <p class="text-outline mt-1 mb-0" style="font-size:0.75rem;">Tính trên tổng số bài Quiz & Tự luận đã chấm.</p>
            </div>

            <!-- Tỷ lệ Chuyên cần -->
            <div class="mb-4">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold" style="font-size:0.9rem;">Tỷ lệ Chuyên cần</span>
                    <span class="fw-bolder" style="color:var(--primary);"><?= $attendanceRate ?>%</span>
                </div>
                <div class="progress" style="height: 8px; border-radius: 2px; background:var(--surface-container-high);">
                    <div class="progress-bar" role="progressbar" style="width: <?= $attendanceRate ?>%; background: var(--primary); border-radius: 2px;"></div>
                </div>
                <p class="text-outline mt-1 mb-0" style="font-size:0.75rem;">Tỷ lệ đi học trên toàn bộ các lớp.</p>
            </div>

            <div class="mt-auto p-3 rounded-3" style="background:rgba(155,211,44,0.1); border: 1px solid rgba(155,211,44,0.3);">
                <div class="d-flex gap-2 align-items-start">
                    <span class="material-symbols-outlined text-primary-custom" style="font-size:1.2rem;">lightbulb</span>
                    <p class="mb-0" style="font-size:0.8rem; color:var(--on-surface-variant);">
                        Nếu tỷ lệ chuyên cần hoặc tỷ lệ đạt giảm dưới 50%, quản trị viên nên kiểm tra lại giáo án hoặc trao đổi với giáo viên.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Bảng danh sách học viên mới -->
<div class="card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bolder mb-0">Học viên mới ghi danh</h5>
        <a href="<?= url('admin/users') ?>" class="btn btn-sm rounded-pill fw-bold" style="background:var(--primary-container);color:var(--on-primary-container);">
            Xem tất cả
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="px-3 py-3">Học viên</th>
                    <th class="px-3 py-3">Email</th>
                    <th class="px-3 py-3">Số điện thoại</th>
                    <th class="px-3 py-3 text-center">Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentStudents)): ?>
                <tr>
                    <td colspan="4" class="text-center text-outline py-4">Chưa có học viên nào</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($recentStudents as $u): 
                        $name = $u['full_name'] ?? 'HV';
                        $words = explode(' ', trim($name));
                        $init = count($words) >= 2 
                            ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                            : mb_strtoupper(mb_substr($name,0,2));
                        $colors = ['#F5C800','#3c6934','#715c00','#1565C0','#9C27B0'];
                        $bg = $colors[crc32($name) % count($colors)];
                    ?>
                    <tr>
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <?= renderAvatar($u['avatar'] ?? null, $name, 36, '0.8rem', '', $u['role'] ?? 'student') ?>
                                <span class="fw-bold"><?= e($u['full_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-outline"><?= e($u['email']) ?></td>
                        <td class="px-3 py-3 text-outline"><?= e($u['phone'] ?? '—') ?></td>
                        <td class="px-3 py-3 text-center text-outline">
                            <?= date('d/m/Y', strtotime($u['created_at'])) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const trendData = <?= $enrollmentTrend ?>;
    const ctx = document.getElementById('enrollmentChart').getContext('2d');
    
    // CSS Variables for styling
    const style = getComputedStyle(document.body);
    const primaryColor = style.getPropertyValue('--primary').trim() || '#F5C800';
    const primaryContainer = style.getPropertyValue('--primary-container').trim() || '#C8F087';

    new Chart(ctx, {
        type: 'bar', // Sử dụng biểu đồ cột kết hợp đường nét cong (smooth line) ở trên
        data: {
            labels: trendData.labels.length > 0 ? trendData.labels : ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6'],
            datasets: [{
                label: 'Số lượng ghi danh',
                data: trendData.values.length > 0 ? trendData.values : [0, 0, 0, 0, 0, 0],
                backgroundColor: primaryContainer,
                borderColor: primaryColor,
                borderWidth: 1,
                borderRadius: 4,
                barPercentage: 0.6
            },
            {
                label: 'Xu hướng',
                type: 'line',
                data: trendData.values.length > 0 ? trendData.values : [0, 0, 0, 0, 0, 0],
                borderColor: '#F57C00',
                borderWidth: 2,
                tension: 0.4, // Tạo đường cong mượt
                fill: false,
                pointBackgroundColor: '#F57C00'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            family: "'Inter', sans-serif",
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    titleFont: { family: "'Inter', sans-serif", size: 13 },
                    bodyFont: { family: "'Inter', sans-serif", size: 14, weight: 'bold' },
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { family: "'Inter', sans-serif" }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { family: "'Inter', sans-serif", weight: '500' }
                    }
                }
            }
        }
    });
});
</script>
