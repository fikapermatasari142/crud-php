<?php

session_start();

// membatasi hlmn sblm login
if (!isset($_SESSION["login"])){
  echo "<script>
          alert('login dulu');
          document.location.href = 'login.php';
          </script>";
        exit;
}
// kosongkn usr login
$_SESSION = [];

session_unset();
session_destroy();
header("Location: login.php");