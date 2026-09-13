<?php
echo "=======================================================\n";
echo "KIEM TRA DEEP-LINKING VA NHAY SANG CHO STUDENT\n";
echo "=======================================================\n\n";

$errors = [];
$passes = [];

function checkCond($label, $condition, &$passes, &$errors) {
    if ($condition) {
        $passes[] = $label;
        echo "  [PASS] $label\n";
    } else {
        $errors[] = $label;
        echo "  [FAIL] $label\n";
    }
}

// 1. Dashboard deep links
$dashContent = file_get_contents(__DIR__ . '/../app/views/student/dashboard.php');
checkCond("Dashboard: Lien ket tieu de 'Lich hoc sap toi' co #today", strpos($dashContent, "url('student/schedule') ?>#today") !== false, $passes, $errors);
checkCond("Dashboard: Ca hoc 7 ngay toi co deep link #day-", strpos($dashContent, "#day-") !== false, $passes, $errors);
checkCond("Dashboard: Lien ket 'Danh gia 4 ky nang' tro ve assessmentReportsSection", strpos($dashContent, "#assessmentReportsSection") !== false, $passes, $errors);
checkCond("Dashboard: Ho tro xem chi tiet phieu danh gia assessments/show", strpos($dashContent, "url('assessments/show/'") !== false, $passes, $errors);

// 2. Schedule anchors
$schedContent = file_get_contents(__DIR__ . '/../app/views/student/schedule/index.php');
checkCond("Schedule: Co id='scheduleCalendar'", strpos($schedContent, 'id="scheduleCalendar"') !== false, $passes, $errors);
checkCond("Schedule: O ngay co id='today' hoac 'day-YYYY-MM-DD'", strpos($schedContent, 'id="<?= $isToday ? \'today\' : (\'day-\' . $dateStrFull) ?>"') !== false, $passes, $errors);
checkCond("Schedule: O ngay co data-highlight-id", strpos($schedContent, 'data-highlight-id="day-<?= $dateStrFull ?>"') !== false, $passes, $errors);

// 3. Grades anchors & Learning Path Attendance
$gradesContent = file_get_contents(__DIR__ . '/../app/views/student/grades.php');
checkCond("Grades: Co id='paneGrades'", strpos($gradesContent, 'id="paneGrades"') !== false, $passes, $errors);
checkCond("Grades: Dong bang diem co class clickable-row ho tro nhay sang", strpos($gradesContent, 'class="grade-row-item clickable-row"') !== false, $passes, $errors);
checkCond("Grades: Lien ket xem chi tiet tro den student/quizzes/result", strpos($gradesContent, "url('student/quizzes/result/'") !== false, $passes, $errors);
checkCond("Grades: Ho tro loc bai theo ky nang (filterGradesSkill)", strpos($gradesContent, 'window.filterGradesSkill = filterGradesSkill') !== false, $passes, $errors);

$learningPathContent = file_get_contents(__DIR__ . '/../app/views/student/reports/learning_path.php');
checkCond("Learning Path: Co #tabAttendance va #paneAttendance", strpos($learningPathContent, 'id="tabAttendance"') !== false && strpos($learningPathContent, 'id="paneAttendance"') !== false, $passes, $errors);
checkCond("Learning Path: Dong diem danh co class clickable-row va id att-row-", strpos($learningPathContent, 'id="att-row-') !== false, $passes, $errors);
checkCond("Learning Path: Xuat window.switchMainView", strpos($learningPathContent, 'window.switchMainView = switchMainView') !== false, $passes, $errors);

// 4. deep_linking_helper.php
$helperContent = file_get_contents(__DIR__ . '/../app/views/partials/deep_linking_helper.php');
checkCond("Helper: Ho tro window.switchTab", strpos($helperContent, "paneId === 'paneGrades' && typeof window.switchTab === 'function'") !== false, $passes, $errors);
checkCond("Helper: Ho tro targetId === 'today'", strpos($helperContent, "targetId === 'today'") !== false, $passes, $errors);
checkCond("Helper: Ho tro grade-row- va day-", strpos($helperContent, "grade-row-") !== false && strpos($helperContent, "day-") !== false, $passes, $errors);
checkCond("Helper: Khong bi duplicate the script", substr_count($helperContent, '</script>') === 1, $passes, $errors);

echo "\n-------------------------------------------------------\n";
echo "TONG KET: " . count($passes) . " PASS, " . count($errors) . " FAIL\n";
echo "-------------------------------------------------------\n";
if (count($errors) === 0) {
    echo "TAT CA CAC TEST DEU THANH CONG!\n";
    exit(0);
} else {
    exit(1);
}
