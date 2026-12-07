

<?php
session_start();
require_once "db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT user_id, username, password_hash, role
         FROM users
         WHERE username = ? AND status = 'Active'"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

           if ($_SESSION["role"] === "Admin") {
    header("Location: dashboard.php");
} elseif ($_SESSION["role"] === "Student") {
    header("Location: student_dashboard.php");
} elseif ($_SESSION["role"] === "Lecturer") {
    header("Location: lecturer_dashboard.php");
}

exit;
        }
    }

    $error = "Invalid username or password.";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AIS Login</title>
</head>
<body>

    <h1>Academic Information System</h1>
    <h2>User Login</h2>

    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>

    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
