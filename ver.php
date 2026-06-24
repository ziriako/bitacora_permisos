<?php
// ver.php - Visualizar detalle completo de una solicitud
require_once 'config/database.php';
require_once 'includes/mensajes.php';
require_once 'includes/header.php';

// Verificar que se recibió un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?mensaje=error_id");
    exit;
}

$id = (int)$_GET['id'];

// Obtener los datos de la solicitud
try {
    $sql = "SELECT * FROM bitacora_permisos WHERE Id_Solicitud = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $solicitud = $stmt->fetch();
    
    if (!$solicitud) {
        header("Location: index.php?mensaje=no_encontrado");
        exit;
    }
} catch (PDOException $e) {
    die("Error al consultar: " . $e->getMessage());
}
?>

<div class="row">
    <div class="col-12">
        <?php mostrarMensajeFlash(); ?>

        <!-- Botón de regreso -->
        <div class="mb-3">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver al listado
            </a>
        </div>

        <!-- Tarjeta principal -->
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>
                        Detalle de Solicitud #<?= $solicitud['Id_Solicitud'] ?>
                    </h4>
                    <small class="text-light">Registro completo de la solicitud de permisos</small>
                </div>
                <div>
                    <span class="badge bg-<?= $solicitud['Status'] == 'PENDIENTE' ? 'warning' : ($solicitud['Status'] == 'EJECUTADO' ? 'success' : ($solicitud['Status'] == 'RECHAZADO' ? 'danger' : 'info')) ?> fs-6 p-3">
                        <i class="fas fa-circle me-1"></i>
                        <?= $solicitud['Status'] ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Información del solicitante -->
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 text-primary">
                                    <i class="fas fa-user me-2"></i>Datos del Solicitante
                                </h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold" style="width: 35%;">Clave del Empleado:</td>
                                        <td><strong><?= htmlspecialchars($solicitud['Clave_Solicitante']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Nombre Completo:</td>
                                        <td><?= htmlspecialchars($solicitud['Nombre_Solicitante']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Departamento:</td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                <i class="fas fa-building me-1"></i>
                                                <?= htmlspecialchars($solicitud['Departamento']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Fecha de Solicitud:</td>
                                        <td><?= date('d/m/Y H:i:s', strtotime($solicitud['Fecha_Solicitud'])) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Información del permiso -->
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 text-primary">
                                    <i class="fas fa-shield-alt me-2"></i>Detalle del Cambio
                                </h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold" style="width: 35%;">Tipo de Cambio:</td>
                                        <td>
                                            <span class="badge bg-<?= $solicitud['Tipo_Cambio'] == 'ALTA' ? 'success' : ($solicitud['Tipo_Cambio'] == 'BAJA' ? 'danger' : ($solicitud['Tipo_Cambio'] == 'TEMPORAL' ? 'warning' : 'info')) ?>">
                                                <i class="fas fa-exchange-alt me-1"></i>
                                                <?= $solicitud['Tipo_Cambio'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Recurso Afectado:</td>
                                        <td>
                                            <code class="bg-light p-1 rounded">
                                                <i class="fas fa-database me-1 text-primary"></i>
                                                <?= htmlspecialchars($solicitud['Recurso_Afectado']) ?>
                                            </code>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Permiso Anterior:</td>
                                        <td>
                                            <?php if ($solicitud['Permiso_Anterior']): ?>
                                                <span class="badge bg-secondary"><?= htmlspecialchars($solicitud['Permiso_Anterior']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted"><em>Sin permiso previo</em></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Permiso Nuevo:</td>
                                        <td>
                                            <span class="badge bg-primary"><?= htmlspecialchars($solicitud['Permiso_Nuevo']) ?></span>
                                        </td>
                                    </tr>
                                    <?php if ($solicitud['Fin_Vigencia']): ?>
                                    <tr>
                                        <td class="fw-bold">Fecha de Vigencia:</td>
                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-calendar-times me-1"></i>
                                                <?= date('d/m/Y', strtotime($solicitud['Fin_Vigencia'])) ?>
                                            </span>
                                            <?php 
                                            $dias_restantes = (strtotime($solicitud['Fin_Vigencia']) - time()) / 86400;
                                            if ($dias_restantes < 0): ?>
                                                <span class="badge bg-danger">VENCIDO</span>
                                            <?php elseif ($dias_restantes <= 7): ?>
                                                <span class="badge bg-warning text-dark"><?= ceil($dias_restantes) ?> días restantes</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Estado y ejecución -->
                    <div class="col-md-6 mt-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 text-primary">
                                    <i class="fas fa-tasks me-2"></i>Estado y Ejecución
                                </h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold" style="width: 35%;">Estado Actual:</td>
                                        <td>
                                            <span class="badge bg-<?= $solicitud['Status'] == 'PENDIENTE' ? 'warning' : ($solicitud['Status'] == 'EJECUTADO' ? 'success' : ($solicitud['Status'] == 'RECHAZADO' ? 'danger' : 'info')) ?> fs-6">
                                                <?= $solicitud['Status'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php if ($solicitud['Clave_Tecnico']): ?>
                                    <tr>
                                        <td class="fw-bold">Técnico Ejecutor:</td>
                                        <td>
                                            <i class="fas fa-user-cog me-1 text-primary"></i>
                                            <?= htmlspecialchars($solicitud['Clave_Tecnico']) ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td class="fw-bold">Última Modificación:</td>
                                        <td>
                                            <i class="fas fa-clock me-1 text-muted"></i>
                                            <?= date('d/m/Y H:i:s', strtotime($solicitud['Fecha_Modificacion'] ?? $solicitud['Fecha_Solicitud'])) ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Notas -->
                    <div class="col-md-6 mt-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 text-primary">
                                    <i class="fas fa-comment me-2"></i>Observaciones
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if ($solicitud['Notas']): ?>
                                    <div class="bg-light p-3 rounded">
                                        <p class="mb-0" style="white-space: pre-wrap;">
                                            <?= htmlspecialchars($solicitud['Notas']) ?>
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted text-center my-3">
                                        <i class="fas fa-comment-slash me-2"></i>
                                        No hay observaciones registradas
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class="col-12 mt-4">
                        <hr>
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="editar.php?id=<?= $solicitud['Id_Solicitud'] ?>" class="btn btn-primary btn-lg"
                               <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'aria-disabled="true" tabindex="-1" style="pointer-events:none;opacity:0.6"' : '' ?>>
                                <i class="fas fa-edit me-2"></i>Editar Solicitud
                            </a>
                            <button onclick="cambiarStatus(<?= $solicitud['Id_Solicitud'] ?>, 'APROBADO')" 
                                    class="btn btn-success btn-lg"
                                    <?= ($solicitud['Status'] != 'PENDIENTE') ? 'disabled' : '' ?>>
                                <i class="fas fa-check-circle me-2"></i>Aprobar
                            </button>
                            <button onclick="cambiarStatus(<?= $solicitud['Id_Solicitud'] ?>, 'EJECUTADO')" 
                                    class="btn btn-info btn-lg text-white"
                                    <?= ($solicitud['Status'] != 'APROBADO' && $solicitud['Status'] != 'PENDIENTE') ? 'disabled' : '' ?>>
                                <i class="fas fa-play-circle me-2"></i>Ejecutar
                            </button>
                            <button onclick="cambiarStatus(<?= $solicitud['Id_Solicitud'] ?>, 'RECHAZADO')" 
                                    class="btn btn-danger btn-lg"
                                    <?= ($solicitud['Status'] != 'PENDIENTE') ? 'disabled' : '' ?>>
                                <i class="fas fa-times-circle me-2"></i>Rechazar
                            </button>
                            <button onclick="cambiarStatus(<?= $solicitud['Id_Solicitud'] ?>, 'REVERTIDO')" 
                                    class="btn btn-warning btn-lg"
                                    <?= ($solicitud['Status'] != 'EJECUTADO') ? 'disabled' : '' ?>>
                                <i class="fas fa-undo-alt me-2"></i>Revertir
                            </button>
                            <a href="index.php" class="btn btn-secondary btn-lg">
                                <i class="fas fa-list me-2"></i>Ver todas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para cambiar status con comentario -->
<div class="modal fade" id="modalStatus" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exchange-alt me-2"></i>
                    Cambiar Estado
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="api/cambiar_status.php">
                <div class="modal-body">
                    <input type="hidden" name="id" id="status_id">
                    <input type="hidden" name="status" id="status_nuevo">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-comment me-1"></i>
                            Comentario adicional (opcional)
                        </label>
                        <textarea class="form-control" name="comentario" rows="3" 
                                  placeholder="Agrega un comentario sobre este cambio de estado..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Nota:</strong> Este cambio quedará registrado en la bitácora
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Confirmar Cambio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Función para cambiar el estado
function cambiarStatus(id, status) {
    document.getElementById('status_id').value = id;
    document.getElementById('status_nuevo').value = status;
    
    const modal = new bootstrap.Modal(document.getElementById('modalStatus'));
    modal.show();
}

// Función para eliminar
function eliminarSolicitud(id) {
    Swal.fire({
        title: '¿Eliminar esta solicitud?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `eliminar.php?id=${id}`;
        }
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>