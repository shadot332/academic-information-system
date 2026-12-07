
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

$sql = "SELECT course_code, course_name, credit_hours, department_id
        FROM course
        ORDER BY course_code";

$result = $conn->query($sql);

$xml = new DOMDocument("1.0", "UTF-8");
$xml->formatOutput = true;

$root = $xml->createElement("courses");
$xml->appendChild($root);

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

$file = __DIR__ . "/courses.xml";

if ($xml->save($file)) {
    echo "Success! Course data has been saved to courses.xml.";
} else {
    echo "Unable to save the XML file.";
}
?>
