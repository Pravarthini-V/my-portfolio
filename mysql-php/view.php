<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student List</title>
<style>
table { border-collapse: collapse; width: 80%; margin: auto; }
td, th { border: 1px solid black; padding: 10px; }
a { padding: 5px 10px; background: blue; color: white; text-decoration: none; border-radius: 4px; }
.del { background: red; }
</style>
</head>
<body>

<h2 align="center">Student Records</h2>
<center><a href="index.html">Add New Student</a></center>
<br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a class="del" href="delete.php?id=<?= $row['id'] ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
