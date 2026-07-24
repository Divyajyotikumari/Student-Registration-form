<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('db.php');

// SQL query
$sql = "SELECT * FROM test";

// Execute query
$result = mysqli_query($conn, $sql);

// Check query
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch data
$data = array();

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

// Output JSON
echo json_encode($data);

// Close connection
mysqli_close($conn);
?>
