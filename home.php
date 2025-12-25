<?php

    session_start();

?>
<!DOCTYPE html>
<html>

<head>

</head>
<body>
 <p>
    <?php
        $status = $_GET['status'] ?? '';
        if ($status) {
            echo $status;
        }
    ?>
 </p>

<a href="edit_profile.php">Edit Your Profile</a>

</body>
</html>
