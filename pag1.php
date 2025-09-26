<?php
session_start();

$_SESSION["nome"]= "Erica";

header("location:pag2.php");