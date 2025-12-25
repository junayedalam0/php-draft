
<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "wd_practice");

// Insert note
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description  = $_POST['description'];
    mysqli_query($conn, "INSERT INTO notes (title, description) VALUES ('$title', '$description')");
}

// Get all notes
$result = mysqli_query($conn, "SELECT * FROM notes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notes App</title>
</head>
<body>

<h2>Add Note</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Title"><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <button type="submit">Save</button>
</form>

<h2>All Notes</h2>
<?php while($row = mysqli_fetch_assoc($result)): ?>
    <h3><?php echo $row['title']; ?></h3>
    <p><?php echo $row['description']; ?></p>
    <hr>
<?php endwhile; ?>

</body>
</html>