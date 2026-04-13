<?php

$sql = mysqli_connect( "localhost" , "root" , "rpll" , "hah") ;

if (!$sql) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
echo "Koneksi berhasi \n";

?>