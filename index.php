<?php

// Logan Ibasitas | Ethan Burnes | Hai-Duong To


function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function displayTable($rows, $columns) {
    if (!$rows) {
        echo '<p>No matching records found.</p>';
        return;
    }
    echo '<div class="table-wrap"><table><thead><tr>';
    foreach ($columns as $label) {
        echo '<th>' . e($label) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>' . e($value) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

$action = $_POST['action'] ?? '';
$results = null;
$error = '';
$columns = [];
$title = '';

$hostName = 'mariadb';
$userName = 'cs332f17';
$password = '1MxEyd4v';
$dbName = 'cs332f17';
$link = null;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $link = mysqli_connect($hostName, $userName, $password, $dbName);
    $link->set_charset('utf8mb4');
    if ($action === 'professor_classes') {
        $ssn = trim($_POST['ssn'] ?? '');
        $title = 'Classes taught by professor';
        if ($ssn === '') { throw new InvalidArgumentException('Enter a professor SSN.'); }
        $SQL = 'SELECT c.course_title AS `Course Title`, s.course_no AS `Course Number`,
                    s.section_no AS `Section`, s.classroom AS `Classroom`,
                    s.meeting_days AS `Meeting Days`,
                    TIME_FORMAT(s.begin_time, \'%h:%i %p\') AS `Start Time`,
                    TIME_FORMAT(s.end_time, \'%h:%i %p\') AS `End Time`
             FROM section s JOIN course c ON c.course_no = s.course_no
             WHERE s.professor_ssn = ' . "'" . $link->real_escape_string($ssn) . "'" . '
             ORDER BY s.course_no, s.section_no';
        $result = $link->query($SQL);
        $results = array();
        $nor = $result->num_rows;
        for ($i = 0; $i < $nor; $i++) {
            $results[] = $result->fetch_assoc();
        }
        $result->free_result();
        $columns = ['Course Title', 'Course Number', 'Section', 'Classroom', 'Meeting Days', 'Start Time', 'End Time'];
    } elseif ($action === 'grade_counts') {
        $courseNo = trim($_POST['course_no'] ?? '');
        $sectionNo = trim($_POST['section_no'] ?? '');
        $title = 'Grade distribution by section';
        if ($courseNo === '' || $sectionNo === '' || !ctype_digit($sectionNo)) {
            throw new InvalidArgumentException('Enter a course number and numeric section number.');
        }
        $SQL = 'SELECT COALESCE(grade, \'Not Assigned\') AS `Grade`, COUNT(*) AS `Student Count`
             FROM enrollment WHERE course_no = ' . "'" . $link->real_escape_string($courseNo) . "'" . ' AND section_no = ' . (int)$sectionNo . '
             GROUP BY grade ORDER BY FIELD(grade, \'A+\',\'A\',\'A-\',\'B+\',\'B\',\'B-\',\'C+\',\'C\',\'C-\',\'D+\',\'D\',\'D-\',\'F\'), grade';
        $result = $link->query($SQL);
        $results = array();
        $nor = $result->num_rows;
        for ($i = 0; $i < $nor; $i++) {
            $results[] = $result->fetch_assoc();
        }
        $result->free_result();
        $columns = ['Grade', 'Student Count'];
    } elseif ($action === 'course_sections') {
        $courseNo = trim($_POST['course_no'] ?? '');
        $title = 'Sections and enrollment counts';
        if ($courseNo === '') { throw new InvalidArgumentException('Enter a course number.'); }
        $SQL = 'SELECT s.course_no AS `Course Number`, c.course_title AS `Course Title`,
                    s.section_no AS `Section`, s.classroom AS `Classroom`,
                    s.meeting_days AS `Meeting Days`,
                    TIME_FORMAT(s.begin_time, \'%h:%i %p\') AS `Start Time`,
                    TIME_FORMAT(s.end_time, \'%h:%i %p\') AS `End Time`,
                    COUNT(e.cwid) AS `Students Enrolled`
             FROM section s JOIN course c ON c.course_no = s.course_no
             LEFT JOIN enrollment e ON e.course_no = s.course_no AND e.section_no = s.section_no
             WHERE s.course_no = ' . "'" . $link->real_escape_string($courseNo) . "'" . '
             GROUP BY s.course_no, c.course_title, s.section_no, s.classroom,
                      s.meeting_days, s.begin_time, s.end_time
             ORDER BY s.section_no';
        $result = $link->query($SQL);
        $results = array();
        $nor = $result->num_rows;
        for ($i = 0; $i < $nor; $i++) {
            $results[] = $result->fetch_assoc();
        }
        $result->free_result();
        $columns = ['Course Number', 'Course Title', 'Section', 'Classroom', 'Meeting Days', 'Start Time', 'End Time', 'Students Enrolled'];
    } elseif ($action === 'student_grades') {
        $cwid = trim($_POST['cwid'] ?? '');
        $title = 'Student courses and grades';
        if ($cwid === '') { throw new InvalidArgumentException('Enter a student CWID.'); }
        $SQL = 'SELECT e.course_no AS `Course Number`, c.course_title AS `Course Title`,
                    e.section_no AS `Section`, COALESCE(e.grade, \'Not Assigned\') AS `Grade`
             FROM enrollment e JOIN course c ON c.course_no = e.course_no
             WHERE e.cwid = ' . "'" . $link->real_escape_string($cwid) . "'" . ' ORDER BY e.course_no, e.section_no';
        $result = $link->query($SQL);
        $results = array();
        $nor = $result->num_rows;
        for ($i = 0; $i < $nor; $i++) {
            $results[] = $result->fetch_assoc();
        }
        $result->free_result();
        $columns = ['Course Number', 'Course Title', 'Section', 'Grade'];
    }
} catch (InvalidArgumentException $e) {
    $error = $e->getMessage();
} catch (mysqli_sql_exception $e) {
    error_log('University database error: ' . $e->getCode());
    $error = 'Database connection or query failed.';
} finally {
    if ($link instanceof mysqli) {
        $link->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CPSC 332 University Database</title>
<style>
body { background:#f4f7fb; color:#172b45; font:16px system-ui,Arial,sans-serif; margin:0; }
header { background:#17365d; color:white; padding:25px max(20px,calc((100% - 960px)/2)); }
main { max-width:960px; margin:24px auto; padding:0 18px 45px; }
h1 { margin:0 0 6px; } h2 { margin:0 0 12px; font-size:19px; }
.grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:16px; }
.card { background:white; border:1px solid #d7e0ed; border-radius:10px; padding:20px; box-shadow:0 3px 12px #152e4a0b; }
label { display:block; font-weight:600; margin:10px 0 5px; }
input { box-sizing:border-box; width:100%; border:1px solid #a9b9cb; border-radius:6px; padding:10px; font-size:16px; }
button { margin-top:14px; padding:10px 15px; border:0; border-radius:6px; background:#1e568a; color:white; cursor:pointer; font-size:15px; }
button:hover { background:#123c67; }
.results { margin-top:20px; }
.table-wrap { overflow-x:auto; } table { border-collapse:collapse; width:100%; background:white; }
th,td { border:1px solid #d7e0ed; padding:10px; text-align:left; } th { background:#e9f0f9; }
.error { background:#fff0ec; color:#96361e; padding:12px; border-radius:6px; }
small { color:#52667d; }
</style>
</head>
<body>
<header><h1>CSUF University Database</h1><div>CPSC 332 Database Project — Professor and Student Queries by Logan Ibasitas, Ethan Burnes and Hai-Duong To</div></header>
<main>
<div class="grid">
<section class="card"><h2>Professor: Teaching Schedule</h2>
<form method="POST"><input type="hidden" name="action" value="professor_classes">
<label for="prof_ssn">Professor SSN</label><input id="prof_ssn" name="ssn" value="<?= e($_POST['ssn'] ?? '') ?>" required>
<button type="submit">Find Classes</button></form></section>
<section class="card"><h2>Professor: Grade Distribution</h2>
<form method="POST"><input type="hidden" name="action" value="grade_counts">
<label for="grade_course">Course Number</label><input id="grade_course" name="course_no" placeholder="CPSC 121" required>
<label for="grade_section">Section Number</label><input id="grade_section" name="section_no" type="number" min="1" required>
<button type="submit">Count Grades</button></form></section>
<section class="card"><h2>Student: Course Sections</h2>
<form method="POST"><input type="hidden" name="action" value="course_sections">
<label for="section_course">Course Number</label><input id="section_course" name="course_no" placeholder="CPSC 121" required>
<button type="submit">List Sections</button></form></section>
<section class="card"><h2>Student: Course History</h2>
<form method="POST"><input type="hidden" name="action" value="student_grades">
<label for="student_cwid">Campus-Wide ID (CWID)</label><input id="student_cwid" name="cwid" placeholder="345987341" required>
<button type="submit">Show Grades</button></form></section>
</div>
<?php if ($action !== '' || $error !== ''): ?>
<section class="card results"><h2><?= e($title ?: 'Query Results') ?></h2>
<?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p>
<?php elseif ($results !== null): ?><?php displayTable($results, $columns); ?><?php endif; ?>
</section>
<?php endif; ?>
<p><small>Demo data uses fictional professor SSNs and student CWIDs.</small></p>
</main></body></html>
