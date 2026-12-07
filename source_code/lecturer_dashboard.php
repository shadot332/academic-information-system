
<?php
require_once "auth.php";
requireRole(["Lecturer"]);
require_once "db_connect.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT l.lecturer_id, l.first_name, l.last_name, l.email
     FROM users u
     JOIN lecturer l ON u.lecturer_id = l.lecturer_id
     WHERE u.user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$lecturer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$lecturer) {
    die("Lecturer record not found.");
}

$stmt = $conn->prepare(
    "SELECT c.course_code, c.course_name,
            s.academic_year, s.semester_name
     FROM course_offering co
     JOIN course c ON co.course_id = c.course_id
     JOIN semester s ON co.semester_id = s.semester_id
     WHERE co.lecturer_id = ?
     ORDER BY s.academic_year DESC"
);
$stmt->bind_param("i", $lecturer["lecturer_id"]);
$stmt->execute();
$courses = $stmt->get_result();

$studentStmt = $conn->prepare(
    "SELECT DISTINCT
        s.student_id,
        s.first_name,
        s.last_name,
        s.email,
        c.course_code,
        c.course_name,
        e.grade
     FROM course_offering co
     JOIN course c ON co.course_id = c.course_id
     JOIN enrollment e ON e.course_id = c.course_id
     JOIN student s ON e.student_id = s.student_id
     WHERE co.lecturer_id = ?
     ORDER BY c.course_code, s.last_name"
);

$studentStmt->bind_param("i", $lecturer["lecturer_id"]);
$studentStmt->execute();
$studentRecords = $studentStmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Lecturer Dashboard - AIS</title>
</head>
<body>

<h1>Lecturer Dashboard</h1>

<h2>Welcome,
<?php echo htmlspecialchars(
    $lecturer["first_name"] . " " . $lecturer["last_name"]
); ?>!
</h2>

<h3>My Personal Details</h3>

<p>Lecturer ID: <?php echo $lecturer["lecturer_id"]; ?></p>

<p>Name: <?php echo htmlspecialchars(
    $lecturer["first_name"] . " " . $lecturer["last_name"]
); ?></p>

<p>Email: <?php echo htmlspecialchars($lecturer["email"]); ?></p>

<h3>My Allocated Courses</h3>

<table border="1" cellpadding="8">
<tr>
    <th>Course Code</th>
    <th>Course Name</th>
    <th>Academic Year</th>
    <th>Semester</th>
</tr>

<?php if ($courses->num_rows > 0): ?>
    <?php while ($row = $courses->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row["course_code"]); ?></td>
        <td><?php echo htmlspecialchars($row["course_name"]); ?></td>
        <td><?php echo htmlspecialchars($row["academic_year"]); ?></td>
        <td><?php echo htmlspecialchars($row["semester_name"]); ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4">No courses have been allocated to you yet.</td>
    </tr>
<?php endif; ?>

</table>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
