<?php
require_once 'config.php';

$action = $_GET['action'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

// Obtener datos del request
$data = json_decode(file_get_contents('php://input'), true) ?? $_GET;

switch ($action) {
    case 'listar':
        listar();
        break;
    case 'crear':
        crear($data);
        break;
    case 'actualizar':
        actualizar($data);
        break;
    case 'eliminar':
        eliminar($data);
        break;
    default:
        echo json_encode(['error' => 'Acción no válida']);
}

function listar() {
    global $conn;
    $result = $conn->query("SELECT * FROM contactos ORDER BY id DESC");
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    echo json_encode($items);
}

function crear($data) {
    global $conn;
    $nombre = $conn->real_escape_string($data['nombre'] ?? '');
    $email = $conn->real_escape_string($data['email'] ?? '');
    $telefono = $conn->real_escape_string($data['telefono'] ?? '');
    $direccion = $conn->real_escape_string($data['direccion'] ?? '');

    $sql = "INSERT INTO contactos (nombre, email, telefono, direccion) VALUES ('$nombre', '$email', '$telefono', '$direccion')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Contacto creado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

function actualizar($data) {
    global $conn;
    $id = intval($data['id'] ?? 0);
    $nombre = $conn->real_escape_string($data['nombre'] ?? '');
    $email = $conn->real_escape_string($data['email'] ?? '');
    $telefono = $conn->real_escape_string($data['telefono'] ?? '');
    $direccion = $conn->real_escape_string($data['direccion'] ?? '');

    $sql = "UPDATE contactos SET nombre='$nombre', email='$email', telefono='$telefono', direccion='$direccion' WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Contacto actualizado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

function eliminar($data) {
    global $conn;
    $id = intval($data['id'] ?? 0);
    
    $sql = "DELETE FROM contactos WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Contacto eliminado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
?>
