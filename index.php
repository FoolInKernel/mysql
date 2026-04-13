<?php

include "database.php" ;

$nama = readline("Masukkan nama Anda: ");

$query = mysqli_query($sql, "INSERT INTO anjay (name) VALUES ('$nama')");

$output = mysqli_query($sql , "SELECT (name) FROM anjay") ;
 $data = mysqli_fetch_assoc($output);
 echo "nama : "; while ($row = mysqli_fetch_assoc($output)) {
    echo $row['name'] . "\n"; }