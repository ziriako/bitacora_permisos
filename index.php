<?php
// index.php
require_once 'config/database.php';
require_once 'includes/mensajes.php';
require_once 'includes/header.php';

// Obtener todas las solicitudes
$sql = "SELECT * FROM bitacora_permisos ORDER BY Fecha_Solicitud DESC";
$stmt = $pdo->query($sql);
$solicitudes = $stmt->fetchAll();
?>

<?php mostrarMensajeFlash(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-list me-2 text-primary"></i>
        Solicitudes de Permisos
    </h2>
    <a href="registrar.php" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Nueva Solicitud
    </a>
</div>

<!-- Filtros rápidos -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Buscar</label>
                <input type="text" id="buscar" class="form-control" placeholder="Nombre, recurso...">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Estado</label>
                <select id="filtro_status" class="form-select">
                    <option value="">Todos</option>
                    <option value="PENDIENTE">Pendientes</option>
                    <option value="APROBADO">Aprobados</option>
                    <option value="EJECUTADO">Ejecutados</option>
                    <option value="RECHAZADO">Rechazados</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Departamento</label>
                <select id="filtro_departamento" class="form-select">
                    <option value="">Todos</option>
                    <?php
                    $departamentos = $pdo->query("SELECT DISTINCT Departamento FROM bitacora_permisos ORDER BY Departamento");
                    foreach ($departamentos as $dept):
                    ?>
                        <option value="<?= $dept['Departamento'] ?>"><?= $dept['Departamento'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-outline-primary w-100" onclick="aplicarFiltros()">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <span class="badge bg-secondary fs-6 p-2">
                    Total: <?= count($solicitudes) ?> solicitudes
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de solicitudes -->
<div class="table-responsive">
    <table class="table table-hover table-striped shadow-sm" id="tablaSolicitudes">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Solicitante</th>
                <th>Departamento</th>
                <th>Tipo</th>
                <th>Recurso</th>
                <th>Permiso Nuevo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($solicitudes) > 0): ?>
                <?php foreach ($solicitudes as $row): ?>
                    <tr>
                        <td><strong>#<?= $row['Id_Solicitud'] ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['Fecha_Solicitud'])) ?></td>
                        <td>
                            <div><strong><?= htmlspecialchars($row['Nombre_Solicitante']) ?></strong></div>
                            <small class="text-muted"><?= htmlspecialchars($row['Clave_Solicitante']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['Departamento']) ?></td>
                        <td>
                            <span class="badge bg-<?= $row['Tipo_Cambio'] == 'ALTA' ? 'success' : ($row['Tipo_Cambio'] == 'BAJA' ? 'danger' : ($row['Tipo_Cambio'] == 'TEMPORAL' ? 'warning' : 'info')) ?>">
                                <?= $row['Tipo_Cambio'] ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars(mb_strlen($row['Recurso_Afectado']) > 30 ? mb_substr($row['Recurso_Afectado'], 0, 30) . '...' : $row['Recurso_Afectado']) ?></td>
                        <td><?= htmlspecialchars($row['Permiso_Nuevo']) ?></td>
                        <td>
                            <span class="badge bg-<?= $row['Status'] == 'PENDIENTE' ? 'warning' : ($row['Status'] == 'EJECUTADO' ? 'success' : ($row['Status'] == 'RECHAZADO' ? 'danger' : 'info')) ?>">
                                <?= $row['Status'] ?>
                            </span>
                            <?php if ($row['Fin_Vigencia']): ?>
                                <br><small class="text-muted">Vence: <?= date('d/m/Y', strtotime($row['Fin_Vigencia'])) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="ver.php?id=<?= $row['Id_Solicitud'] ?>" class="btn btn-outline-info" title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="editar.php?id=<?= $row['Id_Solicitud'] ?>" class="btn btn-outline-primary" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="eliminarSolicitud(<?= $row['Id_Solicitud'] ?>)" class="btn btn-outline-danger" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="fas fa-inbox fa-2x text-muted d-block mb-2"></i>
                        <span class="text-muted">No hay solicitudes registradas</span>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
// Filtros en tiempo real
function aplicarFiltros() {
    const buscar = document.getElementById('buscar').value.toLowerCase();
    const status = document.getElementById('filtro_status').value;
    const departamento = document.getElementById('filtro_departamento').value;
    const rows = document.querySelectorAll('#tablaSolicitudes tbody tr');
    
    rows.forEach(row => {
        const badge = row.querySelector('td:nth-child(8) .badge');
        if (!badge) return;

        const texto = row.textContent.toLowerCase();
        const statusRow = badge.textContent.trim();
        const deptRow = row.querySelector('td:nth-child(4)').textContent.trim();
        
        let mostrar = true;
        if (buscar && !texto.includes(buscar)) mostrar = false;
        if (status && statusRow !== status) mostrar = false;
        if (departamento && deptRow !== departamento) mostrar = false;
        
        row.style.display = mostrar ? '' : 'none';
    });
}

// Eliminar solicitud con SweetAlert2
function eliminarSolicitud(id) {
    Swal.fire({
        title: '¿Eliminar solicitud?',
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

// Event listeners para filtros automáticos
document.getElementById('buscar').addEventListener('keyup', aplicarFiltros);
document.getElementById('filtro_status').addEventListener('change', aplicarFiltros);
document.getElementById('filtro_departamento').addEventListener('change', aplicarFiltros);
</script>

<?php require_once 'includes/footer.php'; ?>