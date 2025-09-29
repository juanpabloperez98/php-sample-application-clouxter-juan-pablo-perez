<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Bootstrap primero: autoload, errores, etc.
require __DIR__ . '/../bootstrap.php';

// Cargar dependencias de dic/
$lastJoinedUsers = (require __DIR__ . '/../dic/users.php')->getLastJoined();

switch (require __DIR__ . '/../dic/negotiated_format.php') {
    case "text/html":
        (new Views\Layout(
            "Twitter - Newcomers",
            new Views\Users\Listing($lastJoinedUsers),
            true
        ))();
        exit;

    case "application/json":
        header("Content-Type: application/json");
        echo json_encode($lastJoinedUsers);
        exit;
}

// Si no es un formato soportado
http_response_code(406);
