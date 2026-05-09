
<?php include 'config/db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Student Management System</h1>

<form action="save.php" method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="text" name="course" placeholder="Course" required>
    <input type="email" name="email" placeholder="Email" required>

    <button type="submit">Add Student</button>
</form>

<hr>

<table border="1" width="100%">
    <tr>
        <th>ID</th>
        <th>Fullname</th>
        <th>Course</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

<?php

$query = mysqli_query($conn, "SELECT * FROM students");

while($row = mysqli_fetch_assoc($query)) {

?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['email']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>