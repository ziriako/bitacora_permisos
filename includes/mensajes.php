<?php
// includes/mensajes.php - Mensajes flash vía parámetro GET ?mensaje=
$mensajes_flash = [
    'eliminado'           => ['tipo' => 'success', 'texto' => 'Solicitud eliminada correctamente.'],
    'status_actualizado'  => ['tipo' => 'success', 'texto' => 'Estado actualizado correctamente.'],
    'error_id'            => ['tipo' => 'danger',  'texto' => 'ID de solicitud no válido.'],
    'no_encontrado'       => ['tipo' => 'warning', 'texto' => 'La solicitud no fue encontrada.'],
    'error_datos'         => ['tipo' => 'danger',  'texto' => 'Datos incompletos para la operación.'],
    'error_status'        => ['tipo' => 'danger',  'texto' => 'Estado no válido.'],
];

function mostrarMensajeFlash(): void {
    global $mensajes_flash;
    if (!isset($_GET['mensaje']) || !isset($mensajes_flash[$_GET['mensaje']])) {
        return;
    }
    $msg = $mensajes_flash[$_GET['mensaje']];
    echo '<div class="alert alert-' . htmlspecialchars($msg['tipo']) . ' alert-dismissible fade show" role="alert">';
    echo htmlspecialchars($msg['texto']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
    echo '</div>';
}
