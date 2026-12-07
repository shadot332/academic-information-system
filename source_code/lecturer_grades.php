
<?php
require_once "auth.php";
requireRole(["Lecturer"]);
require_once "db_connect.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT lecturer_id FROM users WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$lecturer = $stmt->get_result()->fetch_assoc();

$lecturer_id = $lecturer["lecturer_id"] ?? 0;

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enrollment_id = (int)$_POST["enrollment_id"];
    $grade = trim($_POST["grade"]);

    $allowed_grades = [
        "A", "A-", "B+", "B", "B-", "C+",
        "C", "C-", "D+", "D", "D-", "E", "F"
    ];

    if (in_array($grade, $allowed_grades, true)) {
        $update = $conn->prepare(
            "UPDATE enrollment
             SET grade = ?
             WHERE enrollment_id = ?
             AND course_id IN (
                 SELECT course_id FROM course_offering
                 WHERE lecturer_id = ?
             )"
        );

        $update->bind_param(
            "sii", $grade, $enrollment_id, $lecturer_id
        );
        $update->execute();

        $message = $update->affected_rows > 0
            ? "Grade updated successfully!"
            : "No grade was changed. Check the enrollment and allocation.";
    } else {
        $message = "Invalid grade.";
    }
}

$sql = "SELECT DISTINCT e.enrollment_id,
               s.first_name, s.last_name,
               c.course_code, c.course_name, e.grade
        FROM enrollment e
        JOIN student s ON e.student_id = s.student_id
        JOIN course c ON e.course_id = c.course_id
        JOIN course_offering o ON c.course_id = o.course_id
        WHERE o.lecturer_id = ?
        ORDER BY c.course_code";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $lecturer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Student Grades</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<table border="1" cellpadding="8">
<tr>
    <th>Student</th>
    <th>Course</th>
    <th>Current Grade</th>
    <th>Update Grade</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td>
        <?php echo htmlspecialchars(
            $row["first_name"] . " " . $row["last_name"]
        ); ?>
    </td>
    <td>
        <?php echo htmlspecialchars($row["course_code"]); ?>
    </td>
    <td>
        <?php echo htmlspecialchars($row["grade"] ?? "Not graded"); ?>
    </td>
    <td>
        <form method="POST">
            <input type="hidden" name="enrollment_id"
                   value="<?php echo $row["enrollment_id"]; ?>">

            <select name="grade" required>
                <option value="">Select grade</option>
                <?php foreach (
                    ["A","A-","B+","B","B-","C+","C","C-",
                     "D+","D","D-","E","F"] as $g
                ): ?>
                    <option value="<?php echo $g; ?>">
                        <?php echo $g; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Save</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>
