<?php

include 'config/db.php';

$fullname = $_POST['fullname'];
$course = $_POST['course'];
$email = $_POST['email'];

$sql = "INSERT INTO students(fullname, course, email)
VALUES('$fullname', '$course', '$email')";

mysqli_query($conn, $sql);

header("Location: index.php");

?>