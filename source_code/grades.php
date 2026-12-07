
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

$message = "";

// Update a student's grade
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_grade"])) {

    $enrollment_id = (int)$_POST["enrollment_id"];
    $grade = trim($_POST["grade"]);

    $allowed_grades = ["A", "B", "C", "D", "E", "F"];

    if ($enrollment_id <= 0 || !in_array($grade, $allowed_grades, true)) {
        $message = "Please select a valid grade.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE enrollment SET grade = ? WHERE enrollment_id = ?"
        );

        $stmt->bind_param("si", $grade, $enrollment_id);

        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            $message = "Grade saved successfully!";
        } else {
            $message = "Could not update the grade.";
        }

        $stmt->close();
    }
}

// Retrieve student enrollment records
$records = $conn->query(
    "SELECT e.enrollment_id, e.enrollment_date, e.grade,
            s.first_name, s.last_name,
            c.course_code, c.course_name
     FROM enrollment e
     JOIN student s ON e.student_id = s.student_id
     JOIN course c ON e.course_id = c.course_id
     ORDER BY s.first_name, c.course_code"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grade Management - AIS</title>
</head>
<body>

<h1>Academic Information System</h1>
<h2>Grade Management</h2>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="logout.php">Logout</a>
</p>

<p><?php echo htmlspecialchars($message); ?></p>

<h3>Student Academic Records</h3>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Enrollment ID</th>
        <th>Student Name</th>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Enrollment Date</th>
        <th>Current Grade</th>
        <th>Update Grade</th>
    </tr>

    <?php while ($record = $records->fetch_assoc()) { ?>

    <tr>
        <td><?php echo $record["enrollment_id"]; ?></td>

        <td>
            <?php echo htmlspecialchars(
                $record["first_name"] . " " . $record["last_name"]
            ); ?>
        </td>

        <td><?php echo htmlspecialchars($record["course_code"]); ?></td>

        <td><?php echo htmlspecialchars($record["course_name"]); ?></td>

        <td><?php echo htmlspecialchars($record["enrollment_date"]); ?></td>

        <td>
            <?php echo htmlspecialchars($record["grade"] ?? "Not graded"); ?>
        </td>

        <td>
            <form method="POST">

                <input type="hidden" name="enrollment_id"
                       value="<?php echo $record["enrollment_id"]; ?>">

                <select name="grade" required>
                    <option value="">Select Grade</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                    <option value="F">F</option>
                </select>

                <button type="submit" name="update_grade">
                    Save Grade
                </button>

            </form>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
