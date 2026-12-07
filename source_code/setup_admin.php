
<?php
require_once "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $role = "Admin";

        $stmt = $conn->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $username,
            $email,
            $password_hash,
            $role
        );

        if ($stmt->execute()) {
            $message = "Administrator account created successfully!";
        } else {
            $message = "Could not create account. Username or email may already exist.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Administrator</title>
</head>
<body>
    <h2>Create Administrator Account</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password (minimum 8 characters):</label><br>
        <input type="password" name="password" required minlength="8"><br><br>

        <button type="submit">Create Admin Account</button>
    </form>
</body>
</html>
