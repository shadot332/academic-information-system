
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

$message = "";

// Allocate course to lecturer and semester
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["allocate"])) {

    $course_id = (int)$_POST["course_id"];
    $lecturer_id = (int)$_POST["lecturer_id"];
    $semester_id = (int)$_POST["semester_id"];

    if ($course_id <= 0 || $lecturer_id <= 0 || $semester_id <= 0) {
        $message = "Please select all allocation details.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO course_offering
            (course_id, lecturer_id, semester_id)
            VALUES (?, ?, ?)"
        );

        $stmt->bind_param("iii", $course_id, $lecturer_id, $semester_id);

        if ($stmt->execute()) {
            $message = "Course allocated successfully!";
        } else {
            $message = "Allocation failed. This allocation may already exist.";
        }

        $stmt->close();
    }
}

// Retrieve courses
$courses = $conn->query(
    "SELECT course_id, course_code, course_name
     FROM course ORDER BY course_code"
);

// Retrieve lecturers
$lecturers = $conn->query(
    "SELECT lecturer_id, first_name, last_name
     FROM lecturer ORDER BY first_name"
);

// Retrieve semesters
$semesters = $conn->query(
    "SELECT semester_id, academic_year, semester_name
     FROM semester ORDER BY start_date DESC"
);

// Retrieve allocations
$allocations = $conn->query(
    "SELECT co.offering_id, c.course_code, c.course_name,
            l.first_name, l.last_name,
            s.academic_year, s.semester_name
     FROM course_offering co
     JOIN course c ON co.course_id = c.course_id
     JOIN lecturer l ON co.lecturer_id = l.lecturer_id
     JOIN semester s ON co.semester_id = s.semester_id
     ORDER BY co.offering_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Allocation - AIS</title>
</head>
<body>

<h1>Academic Information System</h1>
<h2>Course Allocation Management</h2>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="logout.php">Logout</a>
</p>

<p><?php echo htmlspecialchars($message); ?></p>

<h3>Allocate Course</h3>

<form method="POST">

    <label>Select Course:</label><br>
    <select name="course_id" required>
        <option value="">Select Course</option>

        <?php while ($course = $courses->fetch_assoc()) { ?>
            <option value="<?php echo $course["course_id"]; ?>">
                <?php echo htmlspecialchars(
                    $course["course_code"] . " - " . $course["course_name"]
                ); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Select Lecturer:</label><br>
    <select name="lecturer_id" required>
        <option value="">Select Lecturer</option>

        <?php while ($lecturer = $lecturers->fetch_assoc()) { ?>
            <option value="<?php echo $lecturer["lecturer_id"]; ?>">
                <?php echo htmlspecialchars(
                    $lecturer["first_name"] . " " . $lecturer["last_name"]
                ); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Select Semester:</label><br>
    <select name="semester_id" required>
        <option value="">Select Semester</option>

        <?php while ($semester = $semesters->fetch_assoc()) { ?>
            <option value="<?php echo $semester["semester_id"]; ?>">
                <?php echo htmlspecialchars(
                    $semester["academic_year"] . " - " . $semester["semester_name"]
                ); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit" name="allocate">
        Allocate Course
    </button>

</form>

<hr>

<h3>Course Allocation Records</h3>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Offering ID</th>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Lecturer</th>
        <th>Academic Year</th>
        <th>Semester</th>
    </tr>

    <?php while ($allocation = $allocations->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $allocation["offering_id"]; ?></td>
        <td><?php echo htmlspecialchars($allocation["course_code"]); ?></td>
        <td><?php echo htmlspecialchars($allocation["course_name"]); ?></td>
        <td><?php echo htmlspecialchars(
            $allocation["first_name"] . " " . $allocation["last_name"]
        ); ?></td>
        <td><?php echo htmlspecialchars($allocation["academic_year"]); ?></td>
        <td><?php echo htmlspecialchars($allocation["semester_name"]); ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
