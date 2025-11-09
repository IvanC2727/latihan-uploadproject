<?php

$koneksi = mysqli_connect("localhost","root","mysql","regis");


if(mysqli_connect_error()){
    echo "error weh: " . mysqli_connect_error();
}

?>