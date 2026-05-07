<?php
    $sql = "SELECT * FROM articulos WHERE id=$id";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        echo json_encode($resultado->fetch_assoc());
    } else {
        echo json_encode(["mensaje" => "Artículo no encontrado"]);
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
        echo json_encode(["mensaje" => "Artículo creado"]);
    } else {
        echo json_encode(["mensaje" => "Error al crear"]);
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
        echo json_encode(["mensaje" => "Artículo actualizado"]);
    } else {
        echo json_encode(["mensaje" => "Error al actualizar"]);
    }
}

// ELIMINAR
elseif ($metodo == 'DELETE' && $id) {
    $sql = "DELETE FROM articulos WHERE id=$id";

    if ($conn->query($sql)) {
        echo json_encode(["mensaje" => "Artículo eliminado"]);
    } else {
        echo json_encode(["mensaje" => "Error al eliminar"]);
    }
}

else {
    echo json_encode(["mensaje" => "Ruta inválida"]);
}

$conn->close();
?>