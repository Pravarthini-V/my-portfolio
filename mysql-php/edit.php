<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<style>
form { width: 300px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; }
input, select { width: 100%; padding: 10px; margin-top: 10px; }
button { width: 100%; padding: 10px; background: orange; color: white; border: none; }
</style>
</head>
<body>

<h2 align="center">Edit Student</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <input type="text" name="name" value="<?= $data['name'] ?>" required>
    <input type="email" name="email" value="<?= $data['email'] ?>" required>

    <select name="course">
        <option <?= $data['course']=='BCA'?'selected':'' ?>>BCA</option>
        <option <?= $data['course']=='BSc CS'?'selected':'' ?>>BSc CS</option>
        <option <?= $data['course']=='MCA'?'selected':'' ?>>MCA</option>
    </select>

    <button type="submit">Update</button>
</form>

</body>
</html>
