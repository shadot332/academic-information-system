

<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "db_connect.php";

function getCount($conn, $table) {
    $allowed = ["student", "course", "lecturer", "enrollment"];

    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");
    return $result ? (int)$result->fetch_assoc()["total"] : 0;
}

$students = getCount($conn, "student");
$courses = getCount($conn, "course");
$lecturers = getCount($conn, "lecturer");
$enrollments = getCount($conn, "enrollment");
?>

<!DOCTYPE html>
<html>
<head>
    <title>AIS Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f4f9;
        }

        header {
            background: #17365d;
            color: white;
            padding: 20px 30px;
        }

        .container {
            padding: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000015;
        }

        .card h2 {
            color: #17365d;
            font-size: 30px;
        }

        .links a {
            display: inline-block;
            background: #17365d;
            color: white;
            padding: 12px 18px;
            margin: 8px 8px 8px 0;
            text-decoration: none;
            border-radius: 5px;
        }

        .links a:hover {
            background: #24558e;
        }

        .logout {
            color: white;
            float: right;
        }
    </style>
</head>

<body>

<header>
    <a class="logout" href="logout.php">Logout</a>
    <h1>Academic Information System</h1>
    <p>Management Dashboard</p>
</header>

<div class="container">

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
    <p>Role: <?php echo htmlspecialchars($_SESSION["role"]); ?></p>

    <h2>System Overview</h2>

    <div class="cards">

        <div class="card">
            <h3>Total Students</h3>
            <h2><?php echo $students; ?></h2>
        </div>

        <div class="card">
            <h3>Total Courses</h3>
            <h2><?php echo $courses; ?></h2>
        </div>

        <div class="card">
            <h3>Total Lecturers</h3>
            <h2><?php echo $lecturers; ?></h2>
        </div>

        <div class="card">
            <h3>Total Enrollments</h3>
            <h2><?php echo $enrollments; ?></h2>
        </div>

    </div>

    <h2>System Management</h2>

   <div class="links">
    <a href="index.php">Student Management</a>
    <a href="courses.php">Course Management</a>
    <a href="lecturers.php">Lecturer Management</a>
    <a href="enrollments.php">Enrollment Management</a>
    <a href="semesters.php">Semester Management</a>
    <a href="allocations.php">Course Allocation</a>
    <a href="grades.php">Grade Management</a>\
</div>

</div>

</body>
</html>
