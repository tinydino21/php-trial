<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hello</title>
</head>

<body>
  <form action="index.php" method="post">
    <label>Username:</label>
    <input type="text" name="username">
    <input type="submit" name="submit" value="submit">
  </form>
</body>

</html>
<?php
  if(isset($_POST["submit"])){
    $username = $_POST["username"];
    echo"Username: {$username}";
  }
?>
