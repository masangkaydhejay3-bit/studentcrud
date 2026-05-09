<?php

include 'config/db.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

?>

<form method="POST">

    <input type="text" name="fullname"
    value="<?php echo $row['fullname']; ?>">

    <input type="text" name="course"
    value="<?php echo $row['course']; ?>">

    <input type="email" name="email"
    value="<?php echo $row['email']; ?>">

    <button type="submit" name="update">Update</button>

</form>

<?php

if(isset($_POST['update'])) {

    $fullname = $_POST['fullname'];
    $course = $_POST['course'];
    $email = $_POST['email'];

    mysqli_query($conn,
    "UPDATE students SET
    fullname='$fullname',
    course='$course',
    email='$email'
    WHERE id='$id'");

    header("Location: index.php");
}

?>