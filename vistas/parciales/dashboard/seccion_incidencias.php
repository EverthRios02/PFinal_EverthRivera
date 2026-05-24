<?php
/**
 * Bloque compartido: KPIs, filtros y tabla de incidencias (admin y técnico).
 *
 * Variables opcionales antes del include:
 *   $incidencias_titulo (string)
 *   $mostrar_columna_tecnico (bool)
 *   $mostrar_filtro_tecnico (bool) — solo admin; listado de técnicos en JS
 *   $mostrar_prioridad (bool) — false en panel cliente
 */
$incidencias_titulo = $incidencias_titulo ?? 'Incidencias';
$mostrar_columna_tecnico = $mostrar_columna_tecnico ?? true;
$mostrar_filtro_tecnico = $mostrar_filtro_tecnico ?? $mostrar_columna_tecnico;
$mostrar_prioridad = $mostrar_prioridad ?? true;
?>
<div class="tab-pane fade show active<?= $mostrar_prioridad ? '' : ' incidencias-panel--sin-prioridad' ?>" id="seccion-incidencias" role="tabpanel">
    <header class="incidencias-panel-header mb-3">
        <h2 class="incidencias-panel-header__titulo">
            <i class="bi bi-ticket-detailed" aria-hidden="true"></i>
            <?= htmlspecialchars($incidencias_titulo) ?>
        </h2>
        <p class="text-muted small mb-0 incidencias-panel-header__intro">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Consulta el resumen, filtra y gestiona las incidencias del panel.
        </p>
    </header>

    <section class="incidencias-panel-bloque incidencias-panel-bloque--resumen mb-3" aria-labelledby="incidencias-titulo-resumen">
        <h3 id="incidencias-titulo-resumen" class="incidencias-panel-bloque__titulo">
            <i class="bi bi-pie-chart" aria-hidden="true"></i>
            Resumen
        </h3>
        <div id="contendor-resumen" class="row row-cols-1 row-cols-sm-3 g-3 mb-0">
            <div class="col">
                <div class="card admin-kpi admin-kpi--pendiente h-100 p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="admin-kpi__icon text-danger" aria-hidden="true">
                            <i class="bi bi-hourglass-split fs-3"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <p class="admin-kpi__titulo small text-muted text-uppercase mb-1">Pendientes</p>
                            <p class="admin-kpi__valor display-6 fw-bold mb-0 text-dark lh-1" id="p" aria-live="polite">0</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card admin-kpi admin-kpi--en-curso h-100 p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="admin-kpi__icon text-primary" aria-hidden="true">
                            <i class="bi bi-arrow-repeat fs-3"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <p class="admin-kpi__titulo small text-muted text-uppercase mb-1">En curso</p>
                            <p class="admin-kpi__valor display-6 fw-bold mb-0 text-dark lh-1" id="c" aria-live="polite">0</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card admin-kpi admin-kpi--finalizada h-100 p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="admin-kpi__icon text-success" aria-hidden="true">
                            <i class="bi bi-check-circle fs-3"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <p class="admin-kpi__titulo small text-muted text-uppercase mb-1">Finalizadas</p>
                            <p class="admin-kpi__valor display-6 fw-bold mb-0 text-dark lh-1" id="f" aria-live="polite">0</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="incidencias-panel-bloque incidencias-panel-bloque--listado" aria-labelledby="incidencias-titulo-listado">
        <h3 id="incidencias-titulo-listado" class="incidencias-panel-bloque__titulo">
            <i class="bi bi-table" aria-hidden="true"></i>
            Listado
        </h3>
        <div class="admin-filtros-incidencias admin-filtros-incidencias--en-bloque mb-3" role="region" aria-label="Filtros de la tabla de incidencias">
            <div class="admin-filtros-incidencias__campos d-flex flex-wrap align-items-center gap-2 gap-md-3 w-100">
                <?php if ($mostrar_prioridad): ?>
                <div class="input-group input-group-sm admin-filtros-field">
                    <label for="filtroPrioridad" class="input-group-text mb-0" title="Prioridad">
                        <i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>
                    </label>
                    <select name="filtroPrioridad" id="filtroPrioridad" class="form-select" aria-label="Filtrar por prioridad">
                        <option value="todos">Todas las prioridades</option>
                        <option value="alta">Alta</option>
                        <option value="media">Media</option>
                        <option value="baja">Baja</option>
                    </select>
                </div>
                <?php endif; ?>
                <div class="input-group input-group-sm admin-filtros-field">
                    <label for="filtroEstado" class="input-group-text mb-0" title="Estado">
                        <i class="bi bi-kanban" aria-hidden="true"></i>
                    </label>
                    <select name="filtroEstado" id="filtroEstado" class="form-select" aria-label="Filtrar por estado">
                        <option value="todos">Todos los estados</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="en_curso">En curso</option>
                        <option value="finalizada">Finalizada</option>
                    </select>
                </div>
                <?php if ($mostrar_filtro_tecnico): ?>
                <div class="input-group input-group-sm admin-filtros-field">
                    <label for="filtroTecnico" class="input-group-text mb-0" title="Técnico asignado">
                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                    </label>
                    <select name="filtroTecnico" id="filtroTecnico" class="form-select" aria-label="Filtrar por técnico asignado">
                        <option value="todos">Todos los técnicos</option>
                        <option value="sin_asignar">Sin asignar</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div id="contenedorPrincipal">
            <div id="incidenciasCards" class="incidencias-cards-list d-md-none mb-0" aria-label="Listado de incidencias en tarjetas"></div>
            <div id="tablaContenedor" class="table-responsive mb-0 d-none d-md-block">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-secondary">
                        <tr id="incidenciasTheadRow"></tr>
                    </thead>
                    <tbody id="incidencias"></tbody>
                </table>
            </div>
            <div id="mensajeVacio" class="d-none text-center py-5 shadow-sm rounded bg-light border mt-3">
                <i class="bi bi-search text-muted" style="font-size: 3rem;" aria-hidden="true"></i>
                <h4 class="mt-3 text-secondary">No hay incidencias</h4>
                <p class="text-muted mb-0">No se encontraron registros para el filtro seleccionado.</p>
            </div>
        </div>
    </section>
</div>
