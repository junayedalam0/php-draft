
<?php

include "config.php";

$result= mysqli_query($connection, "SELECT * from address");
$marks= mysqli_query($connection, "SELECT * from register");
?>

<!DOCTYPE html>
<html>


<body>

  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
    </tr>

<?php while($data= mysqli_fetch_assoc($result)): ?>

      <tr>
        <td><?php echo $data['name'] ?></td>
        <td><?php echo $data['email'] ?></td>
        <td><?php echo $data['phone'] ?></td>
      </tr>

<?php endwhile; ?>

</table>

  <table>
    <tr>
      <th>Name</th>
      <th>Subject1</th>
      <th>Subject2</th>
      <th>Subject3</th>
      <th>Subject4</th>
      <th>Subject5</th>
      <th>Total</th>
      <th>Average</th>
      <th>Grade</th>
      
    </tr>

<?php while($number= mysqli_fetch_assoc($marks)): ?>

    <?php 
        $total= $number['sub1'] + $number['sub2']+$number['sub3']+$number['sub4']+$number['sub5'];
        $average= $total/5;

            if ($average >= 80) {
                $grade = "A";
            } elseif ($average >= 60) {
                $grade = "B";
            } elseif ($average >= 40) {
                $grade = "C";
            } else {
                $grade = "F";
            }
?>

      <tr>
        <td><?php echo $number['name'] ?></td>
        <td><?php echo $number['sub1'] ?></td>
        <td><?php echo $number['sub2'] ?></td>
        <td><?php echo $number['sub3'] ?></td>
        <td><?php echo $number['sub4'] ?></td>
        <td><?php echo $number['sub5'] ?></td>
        <td><?php echo $total ?></td>
        <td><?php echo number_format($average,2) ?></td>
        <td><?php echo $grade ?></td>
      </tr>

<?php endwhile; ?>

</table>

</body>
</html>


