<?php
$conn = new mysqli("localhost", "root", "", "anime_stream", 3306); // use 3307 if you changed port
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>