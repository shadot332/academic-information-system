
<?php
require_once "auth.php";
requireRole(["Student"]);
require_once "db_connect.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT s.student_id, s.first_name, s.last_name, s.email
     FROM users u
     JOIN student s ON u.student_id = s.student_id
     WHERE u.user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student record not found.");
}

$stmt = $conn->prepare(
    "SELECT c.course_code, c.course_name,
            e.enrollment_date, e.grade
     FROM enrollment e
     JOIN course c ON e.course_id = c.course_id
     WHERE e.student_id = ?
     ORDER BY e.enrollment_date DESC"
);
$stmt->bind_param("i", $student["student_id"]);
$stmt->execute();
$courses = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - AIS</title>
</head>
<body>

<h1>Student Dashboard</h1>

<h2>Welcome, <?php echo htmlspecialchars($student["first_name"]); ?>!</h2>

<h3>My Personal Details</h3>

<p>Student ID: <?php echo $student["student_id"]; ?></p>
<p>Name: <?php echo htmlspecialchars(
    $student["first_name"] . " " . $student["last_name"]
); ?></p>
<p>Email: <?php echo htmlspecialchars($student["email"]); ?></p>

<h3>My Enrolled Courses and Grades</h3>

<table border="1" cellpadding="8">
<tr>
    <th>Course Code</th>
    <th>Course Name</th>
    <th>Enrollment Date</th>
    <th>Grade</th>
</tr>

<?php while ($row = $courses->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row["course_code"]); ?></td>
    <td><?php echo htmlspecialchars($row["course_name"]); ?></td>
    <td><?php echo htmlspecialchars($row["enrollment_date"]); ?></td>
    <td><?php echo htmlspecialchars($row["grade"] ?? "Not yet graded"); ?></td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
