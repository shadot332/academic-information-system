
<?php
require_once "auth.php";
requireRole(["Admin"]);
require_once "db_connect.php";

// Generate the XML from the database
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

// Validate XML against the XSD schema
libxml_use_internal_errors(true);

if ($xml->schemaValidate(__DIR__ . "/courses.xsd")) {
    echo "Success! The course XML is valid according to courses.xsd.";
} else {
    echo "XML validation failed:";

    foreach (libxml_get_errors() as $error) {
        echo "<p>" . htmlspecialchars(trim($error->message)) . "</p>";
    }
}

libxml_clear_errors();
?>
