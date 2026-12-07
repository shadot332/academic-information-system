
<?php
require_once "auth.php";
requireRole(["Admin"]);

require_once "db_connect.php";

$message = "";

// Register student for a course
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_enrollment"])) {

    $student_id = (int)$_POST["student_id"];
    $course_id = (int)$_POST["course_id"];
    $enrollment_date = date("Y-m-d");

    if ($student_id <= 0 || $course_id <= 0) {
        $message = "Please select a student and a course.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO enrollment
            (student_id, course_id, enrollment_date)
            VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "iis",
            $student_id,
            $course_id,
            $enrollment_date
        );

        if ($stmt->execute()) {
            $message = "Student enrolled successfully!";
        } else {
            $message = "Enrollment failed. Please check the selected records.";
        }

        $stmt->close();
    }
}

// Delete enrollment
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_enrollment"])) {

    $enrollment_id = (int)$_POST["enrollment_id"];

    $stmt = $conn->prepare(
        "DELETE FROM enrollment WHERE enrollment_id = ?"
    );

    $stmt->bind_param("i", $enrollment_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $message = "Enrollment deleted successfully!";
    } else {
        $message = "Enrollment could not be deleted.";
    }

    $stmt->close();
}

// Get students
$students = $conn->query(
    "SELECT student_id, first_name, last_name
     FROM student ORDER BY first_name"
);

// Get courses
$courses = $conn->query(
    "SELECT course_id, course_code, course_name
     FROM course ORDER BY course_code"
);

// Get enrollment records
$enrollments = $conn->query(
    "SELECT e.enrollment_id, e.enrollment_date, e.grade,
            s.first_name, s.last_name,
            c.course_code, c.course_name
     FROM enrollment e
     JOIN student s ON e.student_id = s.student_id
     JOIN course c ON e.course_id = c.course_id
     ORDER BY e.enrollment_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enrollment Management - AIS</title>
</head>
<body>

<h1>Academic Information System</h1>
<h2>Student Enrollment Management</h2>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="logout.php">Logout</a>
</p>

<p><?php echo htmlspecialchars($message); ?></p>

<h3>Register Student for a Course</h3>

<form method="POST">

    <label>Select Student:</label><br>

    <select name="student_id" required>
        <option value="">Select Student</option>

        <?php while ($student = $students->fetch_assoc()) { ?>
            <option value="<?php echo $student["student_id"]; ?>">
                <?php
                echo htmlspecialchars(
                    $student["first_name"] . " " . $student["last_name"]
                );
                ?>
            </option>
        <?php } ?>

    </select><br><br>

    <label>Select Course:</label><br>

    <select name="course_id" required>
        <option value="">Select Course</option>

        <?php while ($course = $courses->fetch_assoc()) { ?>
            <option value="<?php echo $course["course_id"]; ?>">
                <?php
                echo htmlspecialchars(
                    $course["course_code"] . " - " . $course["course_name"]
                );
                ?>
            </option>
        <?php } ?>

    </select><br><br>

    <button type="submit" name="add_enrollment">
        Enroll Student
    </button>

</form>

<hr>

<h3>Enrollment Records</h3>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Enrollment ID</th>
        <th>Student Name</th>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Enrollment Date</th>
        <th>Grade</th>
        <th>Action</th>
    </tr>

    <?php while ($enrollment = $enrollments->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $enrollment["enrollment_id"]; ?></td>

            <td>
                <?php
                echo htmlspecialchars(
                    $enrollment["first_name"] . " " .
                    $enrollment["last_name"]
                );
                ?>
            </td>

            <td><?php echo htmlspecialchars($enrollment["course_code"]); ?></td>

            <td><?php echo htmlspecialchars($enrollment["course_name"]); ?></td>

            <td><?php echo htmlspecialchars($enrollment["enrollment_date"]); ?></td>

            <td><?php echo htmlspecialchars($enrollment["grade"] ?? "Not graded"); ?></td>

            <td>
                <form method="POST"
                      onsubmit="return confirm('Delete this enrollment?');">

                    <input type="hidden" name="enrollment_id"
                           value="<?php echo $enrollment["enrollment_id"]; ?>">

                    <button type="submit" name="delete_enrollment">
                        Delete
                    </button>

                </form>
            </td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
