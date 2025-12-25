<?php

include "config.php";

session_start();

$user_id=$_SESSION['id'];

$query = "SELECT * from users where id='$user_id'";

$res = mysqli_query($connection, $query);

$data=mysqli_fetch_assoc($res);


?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="css/style.css" />
    <title>Edit Your Profile</title>
</head>

<body>

    <?php if (mysqli_num_rows($res) > 0) { ?>
        <form action="task.php" method="POST">
            <label for="name">Name</label>
            <input type="text" value="<?php echo $data['name'] ?>" id="fname" name="name">

            <label for="Email">Email</label>
            <input type="email" value="<?php echo $data['email'] ?>" id="lname" name="email">

            <label for="Password">Password</label>
            <input type="text" value="<?php echo $data['password'] ?>" id="lname" name="password">

            <label for="Password">Age</label>
            <input type="text" value="<?php echo $data['age'] ?>" id="lname" name="age">

             <input type="hidden" name="action" value="editProfile">
            <input type="hidden" name="user-id" value="<?php echo $data['id'] ?>">

            <input type="submit" style="margin-top: 6px;" name="do" value="Update">
            <input type="submit" style="margin-top: 6px;" name="do" value="Delete" onclick="return confirm('Are you sure?')">
           
        </form>
    <?php } ?>


</body>

</html>