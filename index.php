<?php 
$username = "Adrienne";
$greetings = "Welcome to Sporting Goods";
$offer 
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
    <h2><?= $greetings ?> <?= $username?></h2>



<?php require "footer.php"; ?>