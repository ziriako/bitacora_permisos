<?php
// registrar.php
require_once 'config/database.php';
require_once 'includes/departamentos.php';
require_once 'includes/header.php';

$mensaje = '';
$tipo_mensaje = '';
$fecha_solicitud_default = date('Y-m-d\TH:i');

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($_POST['tipo_cambio'] === 'TEMPORAL' && empty($_POST['fin_vigencia'])) {
            throw new Exception('La fecha de fin de vigencia es obligatoria para permisos temporales.');
        }

        $fecha_solicitud = !empty($_POST['fecha_solicitud'])
            ? date('Y-m-d H:i:s', strtotime($_POST['fecha_solicitud']))
            : date('Y-m-d H:i:s');

        $sql = "INSERT INTO bitacora_permisos (
            Fecha_Solicitud,
            Clave_Solicitante, 
            Nombre_Solicitante, 
            Departamento, 
            Tipo_Cambio, 
            Recurso_Afectado, 
            Permiso_Anterior, 
            Permiso_Nuevo, 
            Fin_Vigencia, 
            Status, 
            Notas
        ) VALUES (
            :fecha_solicitud,
            :clave, 
            :nombre, 
            :departamento, 
            :tipo_cambio, 
            :recurso, 
            :permiso_anterior, 
            :permiso_nuevo, 
            :fin_vigencia, 
            'PENDIENTE', 
            :notas
        )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':fecha_solicitud' => $fecha_solicitud,
            ':clave' => $_POST['clave_solicitante'],
            ':nombre' => $_POST['nombre_solicitante'],
            ':departamento' => $_POST['departamento'],
            ':tipo_cambio' => $_POST['tipo_cambio'],
            ':recurso' => $_POST['recurso_afectado'],
            ':permiso_anterior' => !empty($_POST['permiso_anterior']) ? $_POST['permiso_anterior'] : null,
            ':permiso_nuevo' => $_POST['permiso_nuevo'],
            ':fin_vigencia' => !empty($_POST['fin_vigencia']) ? $_POST['fin_vigencia'] : null,
            ':notas' => $_POST['notas'] ?: null
        ]);
        
        $mensaje = '✅ Solicitud registrada exitosamente con ID #' . $pdo->lastInsertId();
        $tipo_mensaje = 'success';
    } catch (PDOException $e) {
        $mensaje = '❌ Error: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    } catch (Exception $e) {
        $mensaje = '❌ Error: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3">
                <h4 class="mb-0">
                    <i class="fas fa-file-signature me-2"></i>
                    Nueva Solicitud de Permiso
                </h4>
                <small class="text-light">Registro de cambios de acceso a sistemas y recursos</small>
            </div>
            <div class="card-body">
                
                <!-- Mensajes de alerta -->
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
                        <?= $mensaje ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" id="formRegistro" novalidate>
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
                                       value="<?= $_POST['clave_solicitante'] ?? '' ?>"
                                       required>
                            </div>
                            <div class="invalid-feedback">La clave del empleado es obligatoria</div>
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
                                       value="<?= $_POST['nombre_solicitante'] ?? '' ?>"
                                       required>
                            </div>
                            <div class="invalid-feedback">El nombre completo es obligatorio</div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="departamento" class="form-label fw-bold">
                                Departamento <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                <select class="form-select" id="departamento" name="departamento" required>
                                    <option value="">Seleccionar...</option>
                                    <?php foreach ($departamentos_lista as $dept): ?>
                                        <option value="<?= htmlspecialchars($dept) ?>" <?= ($_POST['departamento'] ?? '') === $dept ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dept) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="invalid-feedback">Selecciona un departamento</div>
                        </div>

                        <!-- Sección: Fechas -->
                        <div class="col-12 mt-3">
                            <h5 class="border-bottom pb-2 text-primary">
                                <i class="fas fa-calendar-alt me-2"></i>Fechas
                            </h5>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fecha_solicitud" class="form-label fw-bold">
                                Fecha de Solicitud <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                <input type="datetime-local"
                                       class="form-control"
                                       id="fecha_solicitud"
                                       name="fecha_solicitud"
                                       value="<?= htmlspecialchars($_POST['fecha_solicitud'] ?? $fecha_solicitud_default) ?>"
                                       required>
                            </div>
                            <small class="text-muted">Fecha y hora en que se realiza la solicitud</small>
                            <div class="invalid-feedback">Indica la fecha de solicitud</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fin_vigencia" class="form-label fw-bold">
                                Fin de Vigencia
                                <span id="fin_vigencia_requerido" class="text-danger" style="display: none;">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar-times"></i></span>
                                <input type="date"
                                       class="form-control"
                                       id="fin_vigencia"
                                       name="fin_vigencia"
                                       value="<?= htmlspecialchars($_POST['fin_vigencia'] ?? '') ?>">
                            </div>
                            <small class="text-muted" id="fin_vigencia_ayuda">Opcional. Obligatoria para permisos temporales</small>
                            <div class="invalid-feedback">La fecha de fin de vigencia es obligatoria para permisos temporales</div>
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
                                <select class="form-select" id="tipo_cambio" name="tipo_cambio" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="ALTA" <?= ($_POST['tipo_cambio'] ?? '') == 'ALTA' ? 'selected' : '' ?>>ALTA (Nuevo permiso)</option>
                                    <option value="MODIFICACION" <?= ($_POST['tipo_cambio'] ?? '') == 'MODIFICACION' ? 'selected' : '' ?>>MODIFICACIÓN (Cambiar nivel)</option>
                                    <option value="BAJA" <?= ($_POST['tipo_cambio'] ?? '') == 'BAJA' ? 'selected' : '' ?>>BAJA (Revocar permiso)</option>
                                    <option value="TEMPORAL" <?= ($_POST['tipo_cambio'] ?? '') == 'TEMPORAL' ? 'selected' : '' ?>>TEMPORAL (Con fecha de vencimiento)</option>
                                </select>
                            </div>
                            <div class="invalid-feedback">Selecciona el tipo de cambio</div>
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
                                       value="<?= $_POST['recurso_afectado'] ?? '' ?>"
                                       required>
                            </div>
                            <div class="invalid-feedback">Especifica el recurso afectado</div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="permiso_anterior" class="form-label fw-bold">
                                Permiso Anterior
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-arrow-left"></i></span>
                                <select class="form-select" id="permiso_anterior" name="permiso_anterior">
                                    <option value="">Sin permiso previo</option>
                                    <option value="Sin Acceso" <?= ($_POST['permiso_anterior'] ?? '') == 'Sin Acceso' ? 'selected' : '' ?>>Sin Acceso</option>
                                    <option value="Solo Lectura" <?= ($_POST['permiso_anterior'] ?? '') == 'Solo Lectura' ? 'selected' : '' ?>>Solo Lectura</option>
                                    <option value="Lectura/Escritura" <?= ($_POST['permiso_anterior'] ?? '') == 'Lectura/Escritura' ? 'selected' : '' ?>>Lectura/Escritura</option>
                                    <option value="Administrador" <?= ($_POST['permiso_anterior'] ?? '') == 'Administrador' ? 'selected' : '' ?>>Administrador</option>
                                </select>
                            </div>
                            <small class="text-muted">Solo si aplica (para MODIFICACIÓN o BAJA)</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="permiso_nuevo" class="form-label fw-bold">
                                Permiso Nuevo <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-arrow-right"></i></span>
                                <select class="form-select" id="permiso_nuevo" name="permiso_nuevo" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="Sin Acceso" <?= ($_POST['permiso_nuevo'] ?? '') == 'Sin Acceso' ? 'selected' : '' ?>>Sin Acceso</option>
                                    <option value="Solo Lectura" <?= ($_POST['permiso_nuevo'] ?? '') == 'Solo Lectura' ? 'selected' : '' ?>>Solo Lectura</option>
                                    <option value="Lectura/Escritura" <?= ($_POST['permiso_nuevo'] ?? '') == 'Lectura/Escritura' ? 'selected' : '' ?>>Lectura/Escritura</option>
                                    <option value="Administrador" <?= ($_POST['permiso_nuevo'] ?? '') == 'Administrador' ? 'selected' : '' ?>>Administrador</option>
                                </select>
                            </div>
                            <div class="invalid-feedback">Selecciona el nuevo nivel de permiso</div>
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
                                      placeholder="Explica el motivo de la solicitud, justificación y cualquier detalle relevante..."><?= $_POST['notas'] ?? '' ?></textarea>
                        </div>

                        <!-- Botones de acción -->
                        <div class="col-12 mt-3">
                            <hr>
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>
                                <button type="reset" class="btn btn-warning">
                                    <i class="fas fa-eraser"></i> Limpiar
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Guardar Solicitud
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Fin de vigencia obligatorio solo para permisos TEMPORAL
function actualizarFinVigencia() {
    const tipoCambio = document.getElementById('tipo_cambio').value;
    const inputFinVigencia = document.getElementById('fin_vigencia');
    const indicadorRequerido = document.getElementById('fin_vigencia_requerido');
    const ayuda = document.getElementById('fin_vigencia_ayuda');
    const esTemporal = tipoCambio === 'TEMPORAL';

    if (esTemporal) {
        inputFinVigencia.setAttribute('required', 'required');
        indicadorRequerido.style.display = 'inline';
        ayuda.textContent = 'Obligatoria: fecha en que expira el permiso temporal';
    } else {
        inputFinVigencia.removeAttribute('required');
        indicadorRequerido.style.display = 'none';
        ayuda.textContent = 'Opcional. Obligatoria para permisos temporales';
    }
}

document.getElementById('tipo_cambio').addEventListener('change', actualizarFinVigencia);
actualizarFinVigencia();

// Validación del formulario con Bootstrap
(() => {
    'use strict';
    const form = document.getElementById('formRegistro');
    form.addEventListener('submit', function(event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        this.classList.add('was-validated');
    }, false);
})();
</script>

<?php require_once 'includes/footer.php'; ?>