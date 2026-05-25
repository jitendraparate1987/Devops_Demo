<?php
$servername = "db";
$username = "root";
$password = "rootpassword";
$dbname = "myappdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $sql = "INSERT INTO users (name) VALUES ('$user')";
    if ($conn->query($sql) === TRUE) {
        echo "User saved successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>