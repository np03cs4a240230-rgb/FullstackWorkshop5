<?php

function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map("trim", $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $skills = implode(", ", $skillsArray);
    $data = "$name | $email | $skills\n";

    if (!file_put_contents("students.txt", $data, FILE_APPEND)) {
        throw new Exception("Failed to save student data.");
    }
}

function uploadPortfolioFile($file) {
    $allowedTypes = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024;

    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedTypes)) {
        throw new Exception("Invalid file type.");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB.");
    }

    if (!is_dir("uploads")) {
        throw new Exception("Upload directory not found.");
    }

    $newName = time() . "_" . basename($file['name']);
    $destination = "uploads/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("File upload failed.");
    }

    return $newName;
}
