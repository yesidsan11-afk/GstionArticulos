<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

// CONEXIÓN ALWAYS DATA
$conn = new mysqli(
    "mysql-yesidsan.alwaysdata.net",
    "yesidsan",
    "Cc14635767",
    "yesidsan_inventario1"
);

if ($conn->connect_error) {
    die(json_encode([
        "error" => "Error de conexión: " . $conn->connect_error
    ]));
}

$metodo = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? $_GET['id'] : null;

// CONSULTAR TODOS
if ($metodo == 'GET' && !$id) {

    $sql = "SELECT * FROM articulos";
    $resultado = $conn->query($sql);

    $datos = [];

    while ($fila = $resultado->fetch_assoc()) {
        $datos[] = $fila;
    }

    echo json_encode($datos);
}

// CONSULTAR UNO
elseif ($metodo == 'GET' && $id) {

    $sql = "SELECT * FROM articulos WHERE id=$id";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        echo json_encode($resultado->fetch_assoc());
    } else {
        echo json_encode([
            "mensaje" => "Artículo no encontrado"
        ]);
    }
}

// CREAR
elseif ($metodo == 'POST') {

    $datos = json_decode(file_get_contents("php://input"), true);

    $nombre = $datos['nombre'];
    $marca = $datos['marca'];
    $cantidad = $datos['cantidad'];
    $bodega = $datos['bodega'];

    $sql = "INSERT INTO articulos(nombre, marca, cantidad, bodega)
            VALUES('$nombre','$marca','$cantidad','$bodega')";

    if ($conn->query($sql)) {

        echo json_encode([
            "mensaje" => "Artículo creado"
        ]);

    } else {

        echo json_encode([
            "mensaje" => "Error al crear"
        ]);
    }
}

// MODIFICAR
elseif ($metodo == 'PUT' && $id) {

    $datos = json_decode(file_get_contents("php://input"), true);

    $nombre = $datos['nombre'];
    $marca = $datos['marca'];
    $cantidad = $datos['cantidad'];
    $bodega = $datos['bodega'];

    $sql = "UPDATE articulos
            SET nombre='$nombre',
                marca='$marca',
                cantidad='$cantidad',
                bodega='$bodega'
            WHERE id=$id";

    if ($conn->query($sql)) {

        echo json_encode([
            "mensaje" => "Artículo actualizado"
        ]);

    } else {

        echo json_encode([
            "mensaje" => "Error al actualizar"
        ]);
    }
}

// ELIMINAR
elseif ($metodo == 'DELETE' && $id) {

    $sql = "DELETE FROM articulos WHERE id=$id";

    if ($conn->query($sql)) {

        echo json_encode([
            "mensaje" => "Artículo eliminado"
        ]);

    } else {

        echo json_encode([
            "mensaje" => "Error al eliminar"
        ]);
    }
}

else {

    echo json_encode([
        "mensaje" => "Ruta inválida"
    ]);
}

$conn->close();
?>