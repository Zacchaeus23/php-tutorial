<?php
try {
  $pdo = new PDO('mysql:host=localhost; dbname=ijdb; charset=utf8','root','');
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  //SQL Query
  $sql = 'SELECT `joketext` FROM `joke`';
  $result = $pdo->query($sql);

  $jokes = [];
  while ($row = $result->fetch()) {
    $jokes[] = $row['joketext'];
  }

  $title  = 'Joke List';
  ob_start();
  include 'jokes.html.php';
  $output = ob_get_clean();

} catch (PDOException $e) {
  $output = 'Unable to connect to the database server: '.
  $e->getMessage() . ' in ' .$e->getFile(). ':' . $e->getLine(); 
}

include __DIR__ .'/layout.html.php';