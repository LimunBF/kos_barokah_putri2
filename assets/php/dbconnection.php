<?php
    $con = mysqli_connect("localhost","root","","kos_putri_barokah");
    if($con == false){
        die("Connectiin Error" . mysqli_connect_error());
    }
?>