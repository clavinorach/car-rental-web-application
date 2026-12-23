<?php
/*
  | Source Code Aplikasi Rental Mobil PHP & MySQL
  | 
  | @package   : rental_mobil
  | @file	   : koneksi.php 
  | @author    : fauzan1892 / Fauzan Falah
  | @copyright : Copyright (c) 2017-2021 Codekop.com (https://www.codekop.com)
  | @blog      : https://www.codekop.com/products/source-code-aplikasi-rental-mobil-php-mysql-7.html 
  | 
  | 
  | 
  | 
 */
    $user = 'root';
    $pass = '';

    $koneksi = new PDO("mysql:host=127.0.0.1;port=" . (getenv("RENTAL_DB_PORT") ?: "3306") . ";dbname=codekop_free_rental_mobil", $user, $pass);

    global $url;
    $url = (getenv("RENTAL_BASE_URL") ?: "http://localhost/rental_mobil-master/");

    $sql_web = "SELECT * FROM infoweb WHERE id = 1";
    $row_web = $koneksi->prepare($sql_web);
    $row_web->execute();
    global $info_web;
    $info_web = $row_web->fetch(PDO::FETCH_OBJ);

    error_reporting(E_ALL);
?>