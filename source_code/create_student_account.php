
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

$student_id = 7;
$message = "";

$stmt = $conn->prepare(
    "SELECT first_name, last_name, email
     FROM student WHERE student_id = ?"
);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student record not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || strlen($password) < 8) {
        $message = "Enter a username and a password of at least 8 characters.";
    } else {
        $check = $conn->prepare(
            "SELECT user_id FROM users
             WHERE username = ? OR email = ? OR student_id = ?"
        );
        $check->bind_param("ssi", $username, $student["email"], $student_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $message = "An account with this username, email or student record already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "Student";
            $status = "Active";

            $insert = $conn->prepare(
                "INSERT INTO users
                (username, email, password_hash, role, student_id, status)
                VALUES (?, ?, ?, ?, ?, ?)"
            );
            $insert->bind_param(
                "ssssis",
                $username,
                $student["email"],
                $hash,
                $role,
                $student_id,
                $status
            );

            if ($insert->execute()) {
                $message = "Student account created successfully!";
            } else {
                $message = "Account creation failed: " . $insert->error;
            }

            $insert->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Student Account</title>
</head>
<body>
    <h2>Create Student Account</h2>

    <p>
        Student: <?php echo htmlspecialchars(
            $student["first_name"] . " " . $student["last_name"]
        ); ?>
    </p>

    <p>
        Student ID: <?php echo $student_id; ?>
    </p>

    <p>
        Email: <?php echo htmlspecialchars($student["email"]); ?>
    </p>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Choose Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Choose Password (at least 8 characters):</label><br>
        <input type="password" name="password" minlength="8" required><br><br>

        <button type="submit">Create Student Account</button>
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
