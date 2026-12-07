
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

$lecturer_id = 1;
$message = "";

$stmt = $conn->prepare(
    "SELECT first_name, last_name, email
     FROM lecturer WHERE lecturer_id = ?"
);
$stmt->bind_param("i", $lecturer_id);
$stmt->execute();
$lecturer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$lecturer) {
    die("Lecturer record not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || strlen($password) < 8) {
        $message = "Enter a username and a password of at least 8 characters.";
    } else {
        $check = $conn->prepare(
            "SELECT user_id FROM users
             WHERE username = ? OR email = ? OR lecturer_id = ?"
        );
        $check->bind_param("ssi", $username, $lecturer["email"], $lecturer_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $message = "An account with this username, email or lecturer record already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "Lecturer";
            $status = "Active";

            $insert = $conn->prepare(
                "INSERT INTO users
                (username, email, password_hash, role, lecturer_id, status)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $insert->bind_param(
                "ssssis",
                $username,
                $lecturer["email"],
                $hash,
                $role,
                $lecturer_id,
                $status
            );

            if ($insert->execute()) {
                $message = "Lecturer account created successfully!";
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
    <title>Create Lecturer Account</title>
</head>
<body>

<h2>Create Lecturer Account</h2>

<p>Lecturer:
<?php echo htmlspecialchars($lecturer["first_name"] . " " . $lecturer["last_name"]); ?>
</p>

<p>Lecturer ID: <?php echo $lecturer_id; ?></p>

<p>Email: <?php echo htmlspecialchars($lecturer["email"]); ?></p>

<?php if ($message !== ""): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST">
    <label>Choose Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Choose Password (at least 8 characters):</label><br>
    <input type="password" name="password" minlength="8" required><br><br>

    <button type="submit">Create Lecturer Account</button>
</form>

<p><a href="dashboard.php">Back to Dashboard</a></p>

</body>
</html>
