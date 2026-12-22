<?php
  
  $birthday = [
    'kevin' => '1987-04-12',
    'Stephanie' => '1980-05-16',
    'David' => '1983-09-09'
  ];

  foreach($birthday as $key => $value){
    echo '<p>'.$key.'\'s birthday is ' .$value. '.</p>';
  }

?>