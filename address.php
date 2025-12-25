<!DOCTYPE html>
<html>
<body>

<h2>Student Information</h2>

<form action="task.php" method="POST">
  <label>Name:</label><br>
  <input type="text" name="name" required><br>
  <label>Email:</label><br>
  <input type="email" name="email" required><br><br>
  <label>phone:</label><br>
  <input type="text" name="phone" required>
  <input type="hidden" name="action" value="mini-address"><br><br>
  <input type="submit" value="Submit">
</form> 

<h2>Student Marks</h2>

<form action="task.php" method="POST">
  <label>Name:</label><br>
  <input type="text" name="name" required><br>
  <input type="number" name="subject-1" placeholder="subject-1" required><br>
  <input type="number" name="subject-2" placeholder="subject-2" required><br>
  <input type="number" name="subject-3" placeholder="subject-3" required><br>
  <input type="number" name="subject-4" placeholder="subject-4" required><br>
  <input type="number" name="subject-5" placeholder="subject-5" required><br>
  
 
  <input type="hidden" name="action" value="marks"><br><br>
  <input type="submit" value="Submit">
</form> 


</body>
</html>

