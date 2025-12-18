<?php
include "header.php";

if (!file_exists("students.txt")) {
    echo "<p>No students found.</p>";
} else {
    $lines = file("students.txt");

    echo "<h2>Student List</h2>";

    foreach ($lines as $line) {
        list($name, $email, $skills) = explode("|", $line);
        $skillsArray = explode(",", $skills);

        echo "<p>";
        echo "<strong>Name:</strong> $name<br>";
        echo "<strong>Email:</strong> $email<br>";
        echo "<strong>Skills:</strong>";
        echo "<ul>";
        foreach ($skillsArray as $skill) {
            echo "<li>" . trim($skill) . "</li>";
        }
        echo "</ul>";
        echo "</p><hr>";
    }
}

include "footer.php";
?>
