<!DOCTYPE html>
<html>

<head>
     <link rel="stylesheet" href="css/form.css" />
</head>
<body>
    <form action="task.php" method="POST">

    <p>
        <?php
        $status=$_GET['status']?? '';
          if ($status) {
                                    echo $status;
                                }

                            ?>
    </p>
  

  <div class="container">
    <label for="uname"><b>email</b></label>
    <input type="email" placeholder="Enter email" name="email" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="password" required>

    <input type="hidden"  name="action" value="insert">

    <button type="submit">Login</button>
    <label>
      <input type="checkbox" checked="checked" name="remember"> Remember me
    </label>
  </div>

  <div class="container" style="background-color:#f1f1f1">
    <button type="button" class="cancelbtn">Cancel</button>
    <span class="psw">Forgot <a href="#">password?</a></span>
  </div>
</form>