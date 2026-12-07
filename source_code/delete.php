<?php
require_once "auth.php";
requireRole(["Admin"]);
$conn = new mysqli("localhost", "root", "", "academic_information_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $student_id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM student WHERE student_id = ?");
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        header("Location: index.php?deleted=1");
        exit();
    } else {
        echo "Error deleting student: " . $stmt->error;
    }
}
$conn->close();
?>