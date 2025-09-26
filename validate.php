<?php
include_once "db.php";

$username = $_POST["username"];
$password = $_POST["password"];

$user_valid = validate_user($username, $password);

if ($user_valid["valid"]) {
    // Crear COOKIE para validar autenticación
    setcookie("USERNAME", $user_valid["username"]);
    setcookie("FULLNAME", $user_valid["fullname"]);

    header("Location: dashboard.php");
} else {
    header("Location: ./");
}
?>
