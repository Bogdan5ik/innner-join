<?php
$con = mysqli_connect("127.0.0.1","root","","slian");
if (!$con) {
	die("Connection failed: " . mysqli_connect_error());
}

$select = "SELECT authors.author, books.book FROM authors INNER JOIN books ON authors.id = books.author_id ORDER BY authors.author";
$result = mysqli_query($con, $select);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div style="display: block;">
        <?php while ($row = mysqli_fetch_assoc($result)) {
    echo "<h1>" . $row['author'] . "</h1>";
    echo "<p>" . $row['book'] . "</p>";
}
?>
    </div>
    
</body>
</html>