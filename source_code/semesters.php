
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_semester"])) {
    $year = trim($_POST["academic_year"]);
    $name = trim($_POST["semester_name"]);
    $start = $_POST["start_date"];
    $end = $_POST["end_date"];
    $status = $_POST["status"];

    $allowed = ["Upcoming", "Active", "Completed"];

    if ($year === "" || $name === "" || $start === "" ||
        $end === "" || !in_array($status, $allowed, true) || $end < $start) {

        $message = "Please enter valid semester details.";

    } else {
        $stmt = $conn->prepare(
            "INSERT INTO semester
            (academic_year, semester_name, start_date, end_date, status)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("sssss", $year, $name, $start, $end, $status);

        if ($stmt->execute()) {
            $message = "Semester created successfully!";
        } else {
            $message = "Could not create semester. Check whether it already exists.";
        }

        $stmt->close();
    }
}

$semesters = $conn->query(
    "SELECT * FROM semester ORDER BY start_date DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Semester Management - AIS</title>
</head>
<body>

<h1>Academic Information System</h1>
<h2>Semester Management</h2>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="logout.php">Logout</a>
</p>

<p><?php echo htmlspecialchars($message); ?></p>

<h3>Create New Semester</h3>

<form method="POST">

    <label>Academic Year:</label><br>
    <input type="text" name="academic_year"
           placeholder="2026/2027" required><br><br>

    <label>Semester Name:</label><br>
    <select name="semester_name" required>
        <option value="">Select Semester</option>
        <option value="Semester 1">Semester 1</option>
        <option value="Semester 2">Semester 2</option>
        <option value="Semester 3">Semester 3</option>
    </select><br><br>

    <label>Start Date:</label><br>
    <input type="date" name="start_date" required><br><br>

    <label>End Date:</label><br>
    <input type="date" name="end_date" required><br><br>

    <label>Status:</label><br>
    <select name="status" required>
        <option value="Upcoming">Upcoming</option>
        <option value="Active">Active</option>
        <option value="Completed">Completed</option>
    </select><br><br>

    <button type="submit" name="add_semester">
        Create Semester
    </button>

</form>

<hr>

<h3>Semester Records</h3>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Academic Year</th>
        <th>Semester</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
    </tr>

    <?php while ($semester = $semesters->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $semester["semester_id"]; ?></td>
        <td><?php echo htmlspecialchars($semester["academic_year"]); ?></td>
        <td><?php echo htmlspecialchars($semester["semester_name"]); ?></td>
        <td><?php echo htmlspecialchars($semester["start_date"]); ?></td>
        <td><?php echo htmlspecialchars($semester["end_date"]); ?></td>
        <td><?php echo htmlspecialchars($semester["status"]); ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
