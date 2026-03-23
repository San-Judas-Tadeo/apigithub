<?php
header("Content-Type: application/json");
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {

    // 📖 LEER LIBROS
    case 'GET':
        $result = $conn->query("SELECT * FROM libros");
        $libros = [];

        while ($row = $result->fetch_assoc()) {
            $libros[] = $row;
        }

        echo json_encode($libros);
    break;

    // ➕ AGREGAR LIBRO
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);

        $titulo = $data['titulo'];
        $autor = $data['autor'];
        $anio = $data['anio'];

        $sql = "INSERT INTO libros (titulo, autor, anio)
                VALUES ('$titulo', '$autor', $anio)";

        if ($conn->query($sql)) {
            echo json_encode(["mensaje" => "Libro agregado"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
    break;

    // ✏️ ACTUALIZAR LIBRO
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'];
        $titulo = $data['titulo'];
        $autor = $data['autor'];
        $anio = $data['anio'];

        $sql = "UPDATE libros SET
                titulo='$titulo',
                autor='$autor',
                anio=$anio
                WHERE id=$id";

        if ($conn->query($sql)) {
            echo json_encode(["mensaje" => "Libro actualizado"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
    break;

    // ❌ ELIMINAR LIBRO
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];

        $sql = "DELETE FROM libros WHERE id=$id";

        if ($conn->query($sql)) {
            echo json_encode(["mensaje" => "Libro eliminado"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
    break;

    default:
        echo json_encode(["mensaje" => "Método no permitido"]);
    break;
}
?>