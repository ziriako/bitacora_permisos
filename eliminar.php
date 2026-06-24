<?php
// eliminar.php
require_once 'config/database.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM bitacora_permisos WHERE Id_Solicitud = ?");
        $stmt->execute([$id]);
        
        // Redirigir con mensaje de éxito
        header("Location: index.php?mensaje=eliminado");
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
}
?>