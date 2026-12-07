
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

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid student ID.");
}

$message = "";

// Update student
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $department_id = (int) $_POST["department_id"];

    if ($first_name === "" || $last_name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $department_id <= 0) {

        $message = "Please enter valid student information.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE student
             SET first_name=?, last_name=?, email=?,
                 phone=?, department_id=?
             WHERE student_id=?"
        );

        $stmt->bind_param(
            "ssssii",
            $first_name,
            $last_name,
            $email,
            $phone,
            $department_id,
            $id
        );

        if ($stmt->execute()) {
            header("Location: index.php?updated=1");
            exit;
        } else {
            $message = "Update failed. Check the email address.";
        }

        $stmt->close();
    }
}

// Get existing student
$stmt = $conn->prepare(
    "SELECT * FROM student WHERE student_id=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    die("Student not found.");
}

$departments = $conn->query("SELECT * FROM department");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h1>Edit Student Information</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    First Name:<br>
    <input type="text" name="first_name"
    value="<?php echo htmlspecialchars($student['first_name']); ?>"
    required><br><br>

    Last Name:<br>
    <input type="text" name="last_name"
    value="<?php echo htmlspecialchars($student['last_name']); ?>"
    required><br><br>

    Email:<br>
    <input type="email" name="email"
    value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>"
    required><br><br>

    Phone:<br>
    <input type="text" name="phone"
    value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>"><br><br>

    Department:<br>

    <select name="department_id" required>
        <?php while ($dept = $departments->fetch_assoc()) { ?>

            <option value="<?php echo $dept['department_id']; ?>"
                <?php if ($dept['department_id'] == $student['department_id']) echo 'selected'; ?>>

                <?php echo htmlspecialchars($dept['department_name']); ?>

            </option>

        <?php } ?>
    </select>

    <br><br>

    <button type="submit">Update Student</button>

</form>

<br>
<a href="index.php">Back to Student Records</a>

</body>
</html>
