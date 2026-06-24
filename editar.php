<?php
// editar.php - Editar una solicitud existente
require_once 'config/database.php';
require_once 'includes/departamentos.php';
require_once 'includes/header.php';

// Verificar que se recibió un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?mensaje=error_id");
    exit;
}

$id = (int)$_GET['id'];
$mensaje = '';
$tipo_mensaje = '';
$sql_select = "SELECT * FROM bitacora_permisos WHERE Id_Solicitud = :id";

// Obtener los datos actuales
try {
    $stmt = $pdo->prepare($sql_select);
    $stmt->execute([':id' => $id]);
    $solicitud = $stmt->fetch();
    
    if (!$solicitud) {
        header("Location: index.php?mensaje=no_encontrado");
        exit;
    }
} catch (PDOException $e) {
    die("Error al consultar: " . $e->getMessage());
}

// Procesar la actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validar que no se pueda editar si ya está ejecutado o rechazado
        if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])) {
            throw new Exception("No se puede editar una solicitud con estado '{$solicitud['Status']}'");
        }
        
        $sql = "UPDATE bitacora_permisos SET 
                    Clave_Solicitante = :clave,
                    Nombre_Solicitante = :nombre,
                    Departamento = :departamento,
                    Tipo_Cambio = :tipo_cambio,
                    Recurso_Afectado = :recurso,
                    Permiso_Anterior = :permiso_anterior,
                    Permiso_Nuevo = :permiso_nuevo,
                    Fin_Vigencia = :fin_vigencia,
                    Notas = :notas,
                    Status = :status,
                    Clave_Tecnico = :clave_tecnico
                WHERE Id_Solicitud = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':clave' => $_POST['clave_solicitante'],
            ':nombre' => $_POST['nombre_solicitante'],
            ':departamento' => $_POST['departamento'],
            ':tipo_cambio' => $_POST['tipo_cambio'],
            ':recurso' => $_POST['recurso_afectado'],
            ':permiso_anterior' => !empty($_POST['permiso_anterior']) ? $_POST['permiso_anterior'] : null,
            ':permiso_nuevo' => $_POST['permiso_nuevo'],
            ':fin_vigencia' => !empty($_POST['fin_vigencia']) ? $_POST['fin_vigencia'] : null,
            ':notas' => $_POST['notas'] ?: null,
            ':status' => $_POST['status'],
            ':clave_tecnico' => $_POST['clave_tecnico'] ?? null
        ]);
        
        $mensaje = '✅ Solicitud actualizada exitosamente';
        $tipo_mensaje = 'success';
        
        // Recargar los datos actualizados
        $stmt = $pdo->prepare($sql_select);
        $stmt->execute([':id' => $id]);
        $solicitud = $stmt->fetch();
        
    } catch (Exception $e) {
        $mensaje = '❌ Error: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}

// Función para seleccionar opción en selects
function selected($valor_actual, $valor_comparar) {
    return ($valor_actual == $valor_comparar) ? 'selected' : '';
}
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Editar Solicitud #<?= $solicitud['Id_Solicitud'] ?>
                        </h4>
                        <small class="text-light">Modifica los campos necesarios y guarda los cambios</small>
                    </div>
                    <a href="ver.php?id=<?= $solicitud['Id_Solicitud'] ?>" class="btn btn-light btn-sm">
                        <i class="fas fa-eye"></i> Ver detalle
                    </a>
                </div>
            </div>
            <div class="card-body">
                
                <!-- Mensajes de alerta -->
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
                        <?= $mensaje ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Estado actual -->
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Estado actual:</strong> 
                    <span class="badge bg-<?= $solicitud['Status'] == 'PENDIENTE' ? 'warning' : ($solicitud['Status'] == 'EJECUTADO' ? 'success' : ($solicitud['Status'] == 'RECHAZADO' ? 'danger' : 'info')) ?> fs-6">
                        <?= $solicitud['Status'] ?>
                    </span>
                    <?php if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                        <span class="text-danger ms-2">
                            <i class="fas fa-exclamation-triangle"></i>
                            Esta solicitud no se puede editar
                        </span>
                    <?php endif; ?>
                </div>

                <form method="POST" id="formEditar" novalidate>
                    <div class="row">
                        <!-- Sección: Datos del Solicitante -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="fas fa-user me-2"></i>Datos del Solicitante
                            </h5>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="clave_solicitante" class="form-label fw-bold">
                                Clave del Empleado <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                <input type="text" 
                                       class="form-control" 
                                       id="clave_solicitante" 
                                       name="clave_solicitante" 
                                       placeholder="Ej: EMP001"
                                       value="<?= htmlspecialchars($solicitud['Clave_Solicitante']) ?>"
                                       <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'readonly' : 'required' ?>>
                            </div>
                            <?php if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                                <small class="text-muted">Campo bloqueado por el estado actual</small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="nombre_solicitante" class="form-label fw-bold">
                                Nombre Completo <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre_solicitante" 
                                       name="nombre_solicitante" 
                                       placeholder="Ej: María Pérez Gómez"
                                       value="<?= htmlspecialchars($solicitud['Nombre_Solicitante']) ?>"
                                       <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'readonly' : 'required' ?>>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="departamento" class="form-label fw-bold">
                                Departamento <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                <select class="form-select" id="departamento" name="departamento" 
                                        <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'disabled' : 'required' ?>>
                                    <option value="">Seleccionar...</option>
                                    <?php if ($solicitud['Departamento'] && !in_array($solicitud['Departamento'], $departamentos_lista, true)): ?>
                                        <option value="<?= htmlspecialchars($solicitud['Departamento']) ?>" selected>
                                            <?= htmlspecialchars($solicitud['Departamento']) ?>
                                        </option>
                                    <?php endif; ?>
                                    <?php foreach ($departamentos_lista as $dept): ?>
                                        <option value="<?= htmlspecialchars($dept) ?>" <?= selected($solicitud['Departamento'], $dept) ?>>
                                            <?= htmlspecialchars($dept) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                                <input type="hidden" name="departamento" value="<?= htmlspecialchars($solicitud['Departamento']) ?>">
                            <?php endif; ?>
                        </div>

                        <!-- Sección: Detalle del Cambio -->
                        <div class="col-12 mt-3">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="fas fa-shield-alt me-2"></i>Detalle del Permiso
                            </h5>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="tipo_cambio" class="form-label fw-bold">
                                Tipo de Cambio <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-exchange-alt"></i></span>
                                <select class="form-select" id="tipo_cambio" name="tipo_cambio" 
                                        <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'disabled' : 'required' ?>>
                                    <option value="">Seleccionar...</option>
                                    <option value="ALTA" <?= selected($solicitud['Tipo_Cambio'], 'ALTA') ?>>ALTA (Nuevo permiso)</option>
                                    <option value="MODIFICACION" <?= selected($solicitud['Tipo_Cambio'], 'MODIFICACION') ?>>MODIFICACIÓN (Cambiar nivel)</option>
                                    <option value="BAJA" <?= selected($solicitud['Tipo_Cambio'], 'BAJA') ?>>BAJA (Revocar permiso)</option>
                                    <option value="TEMPORAL" <?= selected($solicitud['Tipo_Cambio'], 'TEMPORAL') ?>>TEMPORAL (Con fecha de vencimiento)</option>
                                </select>
                            </div>
                            <?php if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                                <input type="hidden" name="tipo_cambio" value="<?= htmlspecialchars($solicitud['Tipo_Cambio']) ?>">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="recurso_afectado" class="form-label fw-bold">
                                Recurso Afectado <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-database"></i></span>
                                <input type="text" 
                                       class="form-control" 
                                       id="recurso_afectado" 
                                       name="recurso_afectado" 
                                       placeholder="Ej: Carpeta \Finanzas\, Sistema SAP, Active Directory"
                                       value="<?= htmlspecialchars($solicitud['Recurso_Afectado']) ?>"
                                       <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'readonly' : 'required' ?>>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="permiso_anterior" class="form-label fw-bold">
                                Permiso Anterior
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-arrow-left"></i></span>
                                <select class="form-select" id="permiso_anterior" name="permiso_anterior"
                                        <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'disabled' : '' ?>>
                                    <option value="">Sin permiso previo</option>
                                    <option value="Sin Acceso" <?= selected($solicitud['Permiso_Anterior'], 'Sin Acceso') ?>>Sin Acceso</option>
                                    <option value="Solo Lectura" <?= selected($solicitud['Permiso_Anterior'], 'Solo Lectura') ?>>Solo Lectura</option>
                                    <option value="Lectura/Escritura" <?= selected($solicitud['Permiso_Anterior'], 'Lectura/Escritura') ?>>Lectura/Escritura</option>
                                    <option value="Administrador" <?= selected($solicitud['Permiso_Anterior'], 'Administrador') ?>>Administrador</option>
                                </select>
                            </div>
                            <small class="text-muted">Solo si aplica (para MODIFICACIÓN o BAJA)</small>
                            <?php if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                                <input type="hidden" name="permiso_anterior" value="<?= htmlspecialchars($solicitud['Permiso_Anterior']) ?>">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="permiso_nuevo" class="form-label fw-bold">
                                Permiso Nuevo <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-arrow-right"></i></span>
                                <select class="form-select" id="permiso_nuevo" name="permiso_nuevo" 
                                        <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'disabled' : 'required' ?>>
                                    <option value="">Seleccionar...</option>
                                    <option value="Sin Acceso" <?= selected($solicitud['Permiso_Nuevo'], 'Sin Acceso') ?>>Sin Acceso</option>
                                    <option value="Solo Lectura" <?= selected($solicitud['Permiso_Nuevo'], 'Solo Lectura') ?>>Solo Lectura</option>
                                    <option value="Lectura/Escritura" <?= selected($solicitud['Permiso_Nuevo'], 'Lectura/Escritura') ?>>Lectura/Escritura</option>
                                    <option value="Administrador" <?= selected($solicitud['Permiso_Nuevo'], 'Administrador') ?>>Administrador</option>
                                </select>
                            </div>
                            <?php if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                                <input type="hidden" name="permiso_nuevo" value="<?= htmlspecialchars($solicitud['Permiso_Nuevo']) ?>">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 mb-3" id="div_fin_vigencia" 
                             style="display: <?= $solicitud['Tipo_Cambio'] == 'TEMPORAL' ? 'block' : 'none' ?>;">
                            <label for="fin_vigencia" class="form-label fw-bold">
                                Fecha de Vigencia <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar-times"></i></span>
                                <input type="date" 
                                       class="form-control" 
                                       id="fin_vigencia" 
                                       name="fin_vigencia"
                                       value="<?= $solicitud['Fin_Vigencia'] ? date('Y-m-d', strtotime($solicitud['Fin_Vigencia'])) : '' ?>"
                                       <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'readonly' : '' ?>>
                            </div>
                            <small class="text-muted">Fecha en que expira el permiso temporal</small>
                        </div>

                        <!-- Estado y técnico (solo visible para administradores/técnicos) -->
                        <div class="col-12 mt-3">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="fas fa-tasks me-2"></i>Estado y Asignación
                            </h5>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">Estado</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-flag"></i></span>
                                <select class="form-select" id="status" name="status"
                                        <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'disabled' : '' ?>>
                                    <option value="PENDIENTE" <?= selected($solicitud['Status'], 'PENDIENTE') ?>>PENDIENTE</option>
                                    <option value="APROBADO" <?= selected($solicitud['Status'], 'APROBADO') ?>>APROBADO</option>
                                    <option value="RECHAZADO" <?= selected($solicitud['Status'], 'RECHAZADO') ?>>RECHAZADO</option>
                                    <option value="EJECUTADO" <?= selected($solicitud['Status'], 'EJECUTADO') ?>>EJECUTADO</option>
                                    <option value="REVERTIDO" <?= selected($solicitud['Status'], 'REVERTIDO') ?>>REVERTIDO</option>
                                </select>
                            </div>
                            <?php if (in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                                <input type="hidden" name="status" value="<?= htmlspecialchars($solicitud['Status']) ?>">
                                <small class="text-warning">
                                    <i class="fas fa-lock me-1"></i>
                                    El estado está bloqueado para esta solicitud
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="clave_tecnico" class="form-label fw-bold">Técnico Ejecutor</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-cog"></i></span>
                                <input type="text" 
                                       class="form-control" 
                                       id="clave_tecnico" 
                                       name="clave_tecnico" 
                                       placeholder="Ej: TEC001"
                                       value="<?= htmlspecialchars($solicitud['Clave_Tecnico'] ?? '') ?>"
                                       <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'readonly' : '' ?>>
                            </div>
                            <small class="text-muted">Clave del técnico que ejecutó o ejecutará el cambio</small>
                        </div>

                        <!-- Sección: Observaciones -->
                        <div class="col-12 mt-3">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="fas fa-comment me-2"></i>Observaciones
                            </h5>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="notas" class="form-label fw-bold">Notas / Justificación</label>
                            <textarea class="form-control" 
                                      id="notas" 
                                      name="notas" 
                                      rows="3" 
                                      placeholder="Explica el motivo de la solicitud, justificación y cualquier detalle relevante..."
                                      <?= in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO']) ? 'readonly' : '' ?>><?= htmlspecialchars($solicitud['Notas']) ?></textarea>
                        </div>

                        <!-- Botones de acción -->
                        <div class="col-12 mt-3">
                            <hr>
                            <div class="d-flex gap-2 justify-content-end flex-wrap">
                                <a href="ver.php?id=<?= $id ?>" class="btn btn-secondary">
                                    <i class="fas fa-eye"></i> Ver detalle
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>
                                <?php if (!in_array($solicitud['Status'], ['EJECUTADO', 'RECHAZADO', 'REVERTIDO'])): ?>
                                    <button type="reset" class="btn btn-warning">
                                        <i class="fas fa-eraser"></i> Restablecer
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save"></i> Guardar Cambios
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-secondary btn-lg" disabled>
                                        <i class="fas fa-lock"></i> Bloqueado para edición
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Mostrar/ocultar campo de fecha de vigencia según tipo de cambio
document.getElementById('tipo_cambio').addEventListener('change', function() {
    const divFinVigencia = document.getElementById('div_fin_vigencia');
    const inputFinVigencia = document.getElementById('fin_vigencia');
    
    if (this.value === 'TEMPORAL') {
        divFinVigencia.style.display = 'block';
        inputFinVigencia.setAttribute('required', 'required');
    } else {
        divFinVigencia.style.display = 'none';
        inputFinVigencia.removeAttribute('required');
        inputFinVigencia.value = '';
    }
});

// Validación del formulario con Bootstrap
(() => {
    'use strict';
    const form = document.getElementById('formEditar');
    form.addEventListener('submit', function(event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        this.classList.add('was-validated');
    }, false);
})();

// Confirmar eliminación si existe el botón
const btnEliminar = document.getElementById('btnEliminar');
if (btnEliminar) {
    btnEliminar.addEventListener('click', function(e) {
        e.preventDefault();
        const id = this.dataset.id;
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
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>