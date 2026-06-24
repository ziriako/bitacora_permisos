<?php
// api/cambiar_status.php - Endpoint para cambiar el estado de una solicitud
require_once '../config/database.php';

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Validar datos requeridos
if (!isset($_POST['id']) || !isset($_POST['status'])) {
    header('Location: ../index.php?mensaje=error_datos');
    exit;
}

$id = (int)$_POST['id'];
$status = $_POST['status'];
$comentario = $_POST['comentario'] ?? '';

// Validar que el status sea válido
$status_validos = ['PENDIENTE', 'APROBADO', 'RECHAZADO', 'EJECUTADO', 'REVERTIDO'];
if (!in_array($status, $status_validos)) {
    header('Location: ../index.php?mensaje=error_status');
    exit;
}

try {
    // Obtener el estado actual
    $stmt = $pdo->prepare("SELECT Status FROM bitacora_permisos WHERE Id_Solicitud = :id");
    $stmt->execute([':id' => $id]);
    $actual = $stmt->fetch();
    
    if (!$actual) {
        header('Location: ../index.php?mensaje=no_encontrado');
        exit;
    }
    
    // Actualizar el estado
    $sql = "UPDATE bitacora_permisos SET 
                Status = :status,
                Notas = CONCAT(IFNULL(Notas, ''), '\n[', NOW(), '] Cambio de estado: ', :status, ' - ', :comentario)
            WHERE Id_Solicitud = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':status' => $status,
        ':comentario' => $comentario
    ]);
    
    // Redirigir con mensaje de éxito
    header("Location: ../ver.php?id={$id}&mensaje=status_actualizado");
    
} catch (PDOException $e) {
    die("Error al actualizar: " . $e->getMessage());
}
?>