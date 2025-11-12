<?php
    session_start();
    session_destroy();
    header('location: RegistrarPlatos.php');
?>