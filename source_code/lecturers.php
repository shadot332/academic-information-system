
<?php
require_once "auth.php";
requireRole(["Admin"]);

require_once "db_connect.php";

$message = "";

// Register lecturer
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_lecturer"])) {

    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $department_id = (int)$_POST["department_id"];

    if ($first_name === "" || $last_name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $department_id <= 0) {

        $message = "Please enter valid lecturer details.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO lecturer
            (first_name, last_name, email, department_id)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssi",
            $first_name,
            $last_name,
            $email,
            $department_id
        );

        if ($stmt->execute()) {
            $message = "Lecturer registered successfully!";
        } else {
            $message = "Could not register lecturer. Check the email and department.";
        }

        $stmt->close();
    }
}

// Delete lecturer
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_lecturer"])) {

    $lecturer_id = (int)$_POST["lecturer_id"];

    $stmt = $conn->prepare(
        "DELETE FROM lecturer WHERE lecturer_id = ?"
    );

    $stmt->bind_param("i", $lecturer_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $message = "Lecturer deleted successfully!";
    } else {
        $message = "Lecturer could not be deleted. They may have assigned courses.";
    }

    $stmt->close();
}

// Get departments
$departments = $conn->query(
    "SELECT department_id, department_name
     FROM department ORDER BY department_name"
);

// Get lecturers
$lecturers = $conn->query(
    "SELECT l.lecturer_id, l.first_name, l.last_name,
            l.email, d.department_name
     FROM lecturer l
     JOIN department d ON l.department_id = d.department_id
     ORDER BY l.lecturer_id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lecturer Management - AIS</title>
</head>
<body>

<h1>Academic Information System</h1>
<h2>Lecturer Management</h2>

<p>
    <a href="dashboard.php">Back to Dashboard</a> |
    <a href="logout.php">Logout</a>
</p>

<p><?php echo htmlspecialchars($message); ?></p>

<h3>Register New Lecturer</h3>

<form method="POST">

    <label>First Name:</label><br>
    <input type="text" name="first_name" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="last_name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Department:</label><br>

    <select name="department_id" required>
        <option value="">Select Department</option>

        <?php while ($department = $departments->fetch_assoc()) { ?>
            <option value="<?php echo $department["department_id"]; ?>">
                <?php echo htmlspecialchars($department["department_name"]); ?>
            </option>
        <?php } ?>

    </select><br><br>

    <button type="submit" name="add_lecturer">
        Register Lecturer
    </button>

</form>

<hr>

<h3>Lecturer Records</h3>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Lecturer ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Action</th>
    </tr>

    <?php while ($lecturer = $lecturers->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $lecturer["lecturer_id"]; ?></td>

            <td><?php echo htmlspecialchars($lecturer["first_name"]); ?></td>

            <td><?php echo htmlspecialchars($lecturer["last_name"]); ?></td>

            <td><?php echo htmlspecialchars($lecturer["email"]); ?></td>

            <td><?php echo htmlspecialchars($lecturer["department_name"]); ?></td>

            <td>
                <form method="POST"
                      onsubmit="return confirm('Delete this lecturer?');">

                    <input type="hidden" name="lecturer_id"
                           value="<?php echo $lecturer["lecturer_id"]; ?>">

                    <button type="submit" name="delete_lecturer">
                        Delete
                    </button>

                </form>
            </td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
