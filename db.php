<?php
// Datos de simulación de DB
/* $usersdb = [
    [
        "dni" => 12345678,
        "fullname" => "Pepito Andres Perez",
        "username" => "pepito",
        "password" => "Pepe123"
    ],
    [
        "dni" => 8765432,
        "fullname" => "Juanito Ernesto Alimaña",
        "username" => "juanito",
        "password" => "Juan*123"
    ]
]; */

$products = [
    [
        "id" => 1,
        "codigo" => "PRD001",
        "descripcion" => "Producto No. 001",
        "precio" => 3250,
        "stock" => 25,
    ],
    [
        "id" => 2,
        "codigo" => "PRD002",
        "descripcion" => "Producto No. 002",
        "precio" => 35600,
        "stock" => 36,
    ],
    [
        "id" => 3,
        "codigo" => "PRD003",
        "descripcion" => "Producto No. 003",
        "precio" => 3600,
        "stock" => 42,
    ],
];

// Función para validar un usuario
function validate_user($username, $password) {
    global $usersdb;
    foreach ($usersdb as $user) {
        if ($username === $user["username"] && $password === $user["password"]) {
            return [
                "valid" => true,
                "username" => $user["username"],
                "fullname" => $user["fullname"]
            ];
        }
    }
    return ["valid" => false];
}


