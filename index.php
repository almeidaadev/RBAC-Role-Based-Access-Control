<?php
require "./database.php";

session_start();
$_SESSION["role"] = "cliente";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>editar</h1>
    <form action="">
        <input type="text" <?php if($_SESSION["role"] != "admin") echo "disabled" ?> >
    </form>
</body>
</html>