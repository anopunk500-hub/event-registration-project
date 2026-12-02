<?php
session_start();
date_default_timezone_set('Asia/Dhaka');

$conn = new mysqli("localhost", "root", "", "event_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>