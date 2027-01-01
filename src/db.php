<?php
$host = "localhost";
$user = "root";
$password = "root";
$database = "rasheed";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Escape text before showing it in a page
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Save a report photo. Returns the new file name, "" if no photo, or false if not allowed
function saveReportImage($file) {
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return "";
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        return false;
    }
    $info = @getimagesize($file['tmp_name']);
    $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'];
    if (!$info || !isset($extensions[$info[2]])) {
        return false;
    }
    $name = time() . "_" . bin2hex(random_bytes(6)) . "." . $extensions[$info[2]];
    return move_uploaded_file($file['tmp_name'], __DIR__ . "/uploads/" . $name) ? $name : false;
}

// Server side checks shared by adding and editing a report
function reportError($fields, $severity) {
    foreach ($fields as $value) {
        if ($value === "") return "Please fill all fields";
    }
    if (mb_strlen($fields['description']) < 20) return "Description must be at least 20 characters";
    if (!in_array($severity, ["Low", "Medium", "High"], true)) return "Invalid severity level";
    return "";
}
?>
