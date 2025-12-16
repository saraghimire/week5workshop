<?php
require 'header.php';

$file = "students.txt";

if (file_exists($file)) {
    $students = file($file, FILE_IGNORE_NEW_LINES);

    echo "<h2>Student List</h2>";

    foreach ($students as $student) {
        list($name, $email, $skills) = explode("|", $student);
        $skillsArray = explode(",", $skills);

        echo "<strong>Name:</strong> $name <br>";
        echo "<strong>Email:</strong> $email <br>";
        echo "<strong>Skills:</strong> ";
        print_r($skillsArray);
        echo "<hr>";
    }
} else {
    echo "No students found.";
}

require 'footer.php';
?>
