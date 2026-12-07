
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

// Retrieve courses from the database
$sql = "SELECT course_code, course_name, credit_hours, department_id
        FROM course
        ORDER BY course_code";

$result = $conn->query($sql);

if (!$result) {
    die("Could not retrieve courses: " . $conn->error);
}

// Create XML document
$xml = new DOMDocument("1.0", "UTF-8");
$xml->formatOutput = true;

// Root XML element
$root = $xml->createElement("courses");
$xml->appendChild($root);

// Add each course to the XML document
while ($row = $result->fetch_assoc()) {
    $course = $xml->createElement("course");

    foreach ($row as $key => $value) {
        $element = $xml->createElement($key);
        $element->appendChild(
            $xml->createTextNode((string)$value)
        );
        $course->appendChild($element);
    }

    $root->appendChild($course);
}

// Display XML in the browser
header("Content-Type: application/xml; charset=UTF-8");
echo $xml->saveXML($root);
?>
