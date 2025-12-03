<?php 
$name = "Adrienne";
$greetings = "Welcome!";
if (!empty($name)){
    $greetings = "Welcome, " . $name . "!";
}

$product = "Sport Goods";
$cost = "15";

$totals = []
?>



<!DOCTYPE html>
<html>
  <head>
    <title>Sporting Goods</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
    <h1>Sporting Goods</h1>
    <nav>
      <a href="index.php">Home</a> | 
      <a href="product.php">Sport Merchs</a> | 
     
    </nav>
    <h2><?= $greetings ?></h2>
    <div class = "container">
        <table>
        <tr>
            <th>Quantity</th>
            <th>Discounted Price</th>

        </tr>
        </table>
    </div>

<?php require "footer.php"; ?>