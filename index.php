<?php
require 'connect.php';
$stmt = $pdo->query("SELECT * FROM exam_snacks");
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<link rel="stylesheet" href="styl.css">
</head>
<body>

<h1>Snack</h1>
<form>
  <label for="snackName">Snack Name:</label><br>
  <input type="text" id="name" name="name"><br>
  <label for="price">Price :</label><br>
  <input type="float" id="price" name="price">
  <button>click</button>
</form>
</body>
</html>
