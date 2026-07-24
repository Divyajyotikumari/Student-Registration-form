<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$name = $_POST['name'] ?? '';
$fathers_name = $_POST['fathers_name'] ?? '';
$mothers_name = $_POST['mothers_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$gender = $_POST['gender'] ?? '';
$pass = $_POST['password'] ?? '';
$department = $_POST['department'] ?? '';
$course = $_POST['course'] ?? '';
$address = $_POST['address'] ?? '';
$hobbies = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : '';

$sql = "INSERT INTO test
(`name`, `fathers name`, `mothers name`, `email`, `phone number`, `hobbies`, `gender`, `password`, `department`, `course`, `address`, `date and time`)
VALUES
('$name', '$fathers_name', '$mothers_name', '$email', '$phone_number', '$hobbies', '$gender', '$pass', '$department', '$course', '$address', NOW())";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['status' => 'ok']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
}

mysqli_close($conn);
exit;
