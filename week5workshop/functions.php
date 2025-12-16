<?php

function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $file = "students.txt";
    $skills = implode(",", $skillsArray);

    $data = "$name|$email|$skills\n";

    if (!file_put_contents($file, $data, FILE_APPEND)) {
        throw new Exception("Unable to save student data");
    }
}

function uploadPortfolioFile($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    $uploadDir = "uploads/";

    if ($file['error'] !== 0) {
        throw new Exception("File upload error");
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Invalid file type");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB");
    }

    if (!is_dir($uploadDir)) {
        throw new Exception("Upload directory not found");
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $extension;

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        throw new Exception("Failed to move uploaded file");
    }
}
?>