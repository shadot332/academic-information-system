
<?php
require_once "auth.php";
requireRole(["Admin"]);
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "academic_information_system"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Register a student
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $department_id = (int) $_POST["department_id"];

    if ($first_name === "" || $last_name === "" || $email === "" || $department_id <= 0) {
        $message = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO student
            (first_name, last_name, email, phone, department_id)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssi",
            $first_name,
            $last_name,
            $email,
            $phone,
            $department_id
        );

        if ($stmt->execute()) {
            $message = "Student registered successfully!";
        } else {
            $message = "Registration failed. Check the email or department ID.";
        }

        $stmt->close();
    }
}

// Retrieve departments
$departments = $conn->query("SELECT * FROM department");

// Retrieve students and courses
$students = $conn->query("SELECT * FROM student");
$courses = $conn->query("SELECT * FROM course");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Academic Information System</title>
</head>

<body>

<h1>Academic Information System</h1>

<h2>Student Registration</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>First Name:</label><br>
    <input type="text" name="first_name" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="last_name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone"><br><br>

    <label>Department:</label><br>

    <select name="department_id" required>
        <option value="">Select Department</option>

        <?php
        if ($departments) {
            while ($dept = $departments->fetch_assoc()) {
                echo '<option value="' .
                    htmlspecialchars($dept["department_id"]) . '">';
                echo htmlspecialchars($dept["department_name"]);
                echo '</option>';
            }
        }
        ?>

    </select><br><br>

    <button type="submit">Register Student</button>

</form>

<hr>

<?php
if (isset($_GET['updated'])) {
    echo "<p style='color: green;'>Student updated successfully!</p>";
}

if (isset($_GET['deleted'])) {
    echo "<p style='color: green;'>Student deleted successfully!</p>";
}
?>
<h2>Student Records</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Student ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Department ID</th>
    <th>Action</th>
</tr>

<?php
if ($students && $students->num_rows > 0) {

    while ($row = $students->fetch_assoc()) {
?>

<tr>
    <td><?php echo $row['student_id']; ?></td>
    <td><?php echo htmlspecialchars($row['first_name']); ?></td>
    <td><?php echo htmlspecialchars($row['last_name']); ?></td>
    <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
    <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
    <td><?php echo $row['department_id']; ?></td>

    <td>
       <a href="edit.php?id=<?php echo $row['student_id']; ?>">Edit</a>

<a href="delete.php?id=<?php echo $row['student_id']; ?>"
   onclick="return confirm('Are you sure you want to delete this student?');">
   Delete
</a>
            Edit
        </a>
    </td>
</tr>

<?php
    }

} else {
    echo "<tr><td colspan='7'>No students found</td></tr>";
}
?>

</table>


<hr>

<h2>Available Courses</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Course Information</th>
    </tr>

    <?php
    if ($courses && $courses->num_rows > 0) {
        while ($row = $courses->fetch_assoc()) {
            echo "<tr><td>";

            foreach ($row as $value) {
                echo htmlspecialchars((string)$value) . " | ";
            }

            echo "</td></tr>";
        }
    } else {
        echo "<tr><td>No courses found</td></tr>";
    }
    ?>

</table>

</body>
</html>
