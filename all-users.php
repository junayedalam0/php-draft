<?php

session_start();

$id=$_SESSION['id'] ?? '';

if($id==''){
  header("location: login.php");
  return;

}

    include "config.php";

    $query = "SELECT * from users where id='$id'";

    $result = mysqli_query($connection, $query);
    $data  = mysqli_fetch_assoc($result);

    $allMembers    = "SELECT * from users";
    $allMembersres = mysqli_query($connection, $allMembers);

?>

<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
  <?php if(mysqli_num_rows($allMembersres)>0) { ?>

  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Password</th>
      <th>age</th>
      <th>status</th>
        <?php
            if ($data['status'] !=3) {?>
            <th >Action</th>
            <?php
                }
                ?>
      
    </tr>

    <?php while($singleMember=mysqli_fetch_assoc($allMembersres)){
      if($singleMember['id']!=$data['id']){
    ?>

    
      <tr>
        <td><?php echo $singleMember['name'] ?></td>
        <td><?php echo $singleMember['email'] ?></td>
        <td><?php echo $singleMember['password'] ?></td>
        <td><?php echo $singleMember['age'] ?></td>

        
         <?php
            if ($singleMember['status'] == 1 || $singleMember['status'] == 2) {?>
            <td style="background-color: #ff2929;">Admin</td>
            <?php
                } else {
                            ?>
            <td style="background-color: #47cd39;">Member</td>
            <?php }?>
        
        <?php if($data['status']==1){ ?>
          <td>
           
              <a href="edit-status.php?editId=<?php echo $singleMember['id']; ?>" class="btn-edit btn-info">Edit</a>

              <form action="task.php" method='POST' style="display:inline-block;">
                <input type="hidden" name='action' value='deleteRequest'>
                <input type="hidden" name='taskid' value='<?php echo $singleMember['id'];?>'>
                <button type='submit' class='btn-delete' onclick="return confirm('Are you sure to delete?')">Delete</button>

              </form>
              
              <?php if($singleMember['status']==2){ ?>
                <form action="task.php" method='POST' style="display:inline-block;">
                  <input type="hidden" name="action" value="memberRequest">
                    <input type="hidden" name="taskid" value="<?php echo $singleMember['id']; ?>">
                    <button type="submit" class="btn-edit btn-make"
                        onclick="return confirm('Are you sure to make him as Member?')">
                        Make as member
                    </button>

                </form>
                <?php }elseif($singleMember['status']==3) { ?>
                 <form method="POST" action="task.php" style="display:inline-block;">
                    <input type="hidden" name="action" value="adminRequest">
                    <input type="hidden" name="taskid" value="<?php echo $singleMember['id']; ?>">
                    <button type="submit" class="btn-edit btn-make"
                        onclick="return confirm('Are you sure to make him as Admin?')">
                        Make as admin
                    </button>
                </form>
                  <?php } ?>
                

              <?php }elseif($data['status']==2) { ?>
                <td>
                <a href="edit-status.php?editId=<?php echo $singleMember['id']; ?>" class="btn-edit btn-info">Edit</a>
                <?php } ?>



          </td> 
          <?php } ?>
      </tr>
    <?php }?>


  </table>
  <?php } ?>
  

</body>

</html>