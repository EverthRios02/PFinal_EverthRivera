<div class="tab-pane fade" id="seccion-estadisticas" role="tabpanel">
    <header class="estadisticas-panel-header mb-3">
        <h2 class="estadisticas-panel-header__titulo">
            <i class="bi bi-bar-chart" aria-hidden="true"></i>
            Análisis y Estadísticas
        </h2>
        <p class="text-muted small mb-0 estadisticas-panel-header__intro">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Consulta tu carga actual y tu rendimiento en el período seleccionado.
        </p>
    </header>

    <section class="estadisticas-bloque estadisticas-bloque--operativa mb-3" aria-labelledby="estadisticas-tecnico-titulo-operativa">
        <h3 id="estadisticas-tecnico-titulo-operativa" class="estadisticas-bloque__titulo">
            <i class="bi bi-activity" aria-hidden="true"></i>
            Situación actual
        </h3>

        <div class="row g-3 mb-0">
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 admin-kpi-cola border-start border-danger border-4">
                    <div class="card-body py-3">
                        <div class="text-muted text-uppercase small mb-1">Mis pendientes &gt; 7 días</div>
                        <div id="tecnico-cola-pendientes" class="display-6 fw-bold text-dark">—</div>
                        <div class="form-text">Siguen en pendiente</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 admin-kpi-cola border-start border-danger border-4">
                    <div class="card-body py-3">
                        <div class="text-muted text-uppercase small mb-1">Mi alta prioridad abierta</div>
                        <div id="tecnico-cola-alta" class="display-6 fw-bold text-dark">—</div>
                        <div class="form-text">No finalizadas</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 admin-kpi-cola border-start border-primary border-4">
                    <div class="card-body py-3">
                        <div class="text-muted text-uppercase small mb-1">Mis en curso &gt; 14 días</div>
                        <div id="tecnico-cola-en-curso" class="display-6 fw-bold text-dark">—</div>
                        <div class="form-text">Arrastre prolongado</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="estadisticas-bloque estadisticas-bloque--analisis" aria-labelledby="estadisticas-tecnico-titulo-analisis">
        <h3 id="estadisticas-tecnico-titulo-analisis" class="estadisticas-bloque__titulo">
            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
            Análisis histórico
        </h3>

        <div class="card border-0 shadow-sm mb-4 estadisticas-filtro-card">
            <button type="button"
                class="card-header bg-white border-0 w-100 text-start py-2 px-3 d-flex align-items-center gap-2 estadisticas-filtro-toggle collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#collapseFiltroEstadisticasTecnico"
                aria-expanded="false"
                aria-controls="collapseFiltroEstadisticasTecnico"
                id="btnToggleFiltroEstadisticasTecnico">
                <i class="bi bi-calendar-range text-primary" aria-hidden="true"></i>
                <span class="fw-bold text-muted text-uppercase small">Filtrar por fechas</span>
                <span id="tecnicoFiltroResumen" class="ms-auto me-1 text-muted small fw-normal text-end text-truncate" style="max-width: 55%;">Todo el historial</span>
                <i class="bi bi-chevron-down estadisticas-filtro-chevron flex-shrink-0" aria-hidden="true"></i>
            </button>
            <div id="collapseFiltroEstadisticasTecnico" class="collapse">
                <div class="card-body border-top pt-3">
                    <div class="row g-2 align-items-end flex-wrap">
                        <div class="col-auto">
                            <label for="tecnicoEstadisticasDesde" class="form-label small mb-0 text-muted">Desde</label>
                            <input type="date" id="tecnicoEstadisticasDesde" class="form-control form-control-sm">
                        </div>
                        <div class="col-auto">
                            <label for="tecnicoEstadisticasHasta" class="form-label small mb-0 text-muted">Hasta</label>
                            <input type="date" id="tecnicoEstadisticasHasta" class="form-control form-control-sm">
                        </div>
                        <div class="col-auto">
                            <button type="button" id="btnTecnicoEstadisticasAplicar" class="btn btn-primary btn-sm px-3">Aplicar</button>
                        </div>
                        <div class="col-auto">
                            <button type="button" id="btnTecnicoEstadisticasTodo" class="btn btn-outline-secondary btn-sm">Todo el historial</button>
                        </div>
                        <div class="col-12 col-lg mt-2 mt-lg-0">
                            <div class="btn-group btn-group-sm flex-wrap" role="group" aria-label="Presets de fechas">
                                <button type="button" class="btn btn-outline-secondary" data-tecnico-preset-dias="7">7 días</button>
                                <button type="button" class="btn btn-outline-secondary" data-tecnico-preset-dias="30">30 días</button>
                                <button type="button" class="btn btn-outline-secondary" data-tecnico-preset-dias="90">90 días</button>
                            </div>
                        </div>
                    </div>
                    <p class="form-text mb-0 mt-3 small">
                        KPIs y tabla usan cierres <strong>finalizados</strong> en el rango. El donut cuenta incidencias <strong>asignadas a ti</strong> creadas en el rango.
                        Las alertas de arriba reflejan tu carga <strong>actual</strong>.
                    </p>
                </div>
            </div>
        </div>

        <div id="contendor-resumen-tecnico" class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
            <div class="col">
                <div class="card admin-kpi admin-kpi--finalizada h-100 p-3">
                    <p class="admin-kpi__titulo small text-muted text-uppercase mb-1">Resueltas (período)</p>
                    <p class="admin-kpi__valor display-6 fw-bold mb-0 text-dark lh-1" id="tecnico-kpi-resueltas">0</p>
                </div>
            </div>
            <div class="col">
                <div class="card admin-kpi admin-kpi--en-curso h-100 p-3">
                    <p class="admin-kpi__titulo small text-muted text-uppercase mb-1">Tiempo medio (h)</p>
                    <p class="admin-kpi__valor display-6 fw-bold mb-0 text-dark lh-1" id="tecnico-kpi-tiempo">0</p>
                </div>
            </div>
            <div class="col">
                <div class="card admin-kpi admin-kpi--pendiente h-100 p-3">
                    <p class="admin-kpi__titulo small text-muted text-uppercase mb-1">Índice global</p>
                    <p class="admin-kpi__valor display-6 fw-bold mb-0 text-dark lh-1" id="tecnico-kpi-indice">0</p>
                </div>
            </div>
            <div class="col">
                <div class="card admin-kpi admin-kpi--en-curso h-100 p-3">
                    <p class="admin-kpi__titulo small text-muted text-uppercase mb-1">Abiertas ahora</p>
                    <p class="admin-kpi__valor display-6 fw-bold mb-0 text-dark lh-1" id="tecnico-kpi-abiertas">0</p>
                </div>
            </div>
        </div>

        <div class="row mb-4 g-3">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-muted text-uppercase small py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-pie-chart text-primary" aria-hidden="true"></i>
                        <span>Mis incidencias por estado</span>
                    </div>
                    <div class="card-body">
                        <canvas id="chartEstadosTecnico" style="max-height: 250px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-muted text-uppercase small py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-bar-chart text-primary" aria-hidden="true"></i>
                        <span>Resueltas por dificultad</span>
                    </div>
                    <div class="card-body">
                        <canvas id="chartEficienciaTecnico" style="max-height: 250px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-0">
            <div class="card-header bg-white fw-bold text-muted text-uppercase small py-2 d-flex align-items-center gap-2">
                <i class="bi bi-table text-primary" aria-hidden="true"></i>
                <span>Detalle por dificultad</span>
            </div>
            <div class="card-body p-0">
                <div id="dificultadTecnicoCards" class="dificultad-tecnico-cards-list d-md-none px-3 pt-3 pb-0" aria-label="Detalle por dificultad en tarjetas">
                    <p class="text-center text-muted small py-3 mb-0">Cargando…</p>
                </div>
                <div id="dificultadTecnicoTablaWrap" class="table-responsive d-none d-md-block mb-0">
                    <table class="table table-hover table-bordered align-middle mb-0 table-sm">
                        <thead class="table-secondary">
                            <tr>
                                <th><i class="bi bi-layers me-1" aria-hidden="true"></i>Dificultad</th>
                                <th class="text-center"><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Resueltas</th>
                                <th class="text-center"><i class="bi bi-clock me-1" aria-hidden="true"></i>Horas totales (h)</th>
                                <th class="text-center"><i class="bi bi-speedometer2 me-1" aria-hidden="true"></i>Índice</th>
                            </tr>
                        </thead>
                        <tbody id="tablaDificultadTecnico">
                            <tr>
                                <td colspan="4" class="text-center text-muted small py-4">Cargando…</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-text px-3 pb-3 mb-0">
                El cierre se calcula con el primer registro del historial que pasa a <b>finalizada</b>.
                Solo se incluyen incidencias con dificultad técnica indicada.
            </div>
        </div>

        <div id="tecnicoEstadisticasVacio" class="d-none alert alert-info small mt-3 mb-0">
            No hay incidencias finalizadas con dificultad en este período. Cierra incidencias indicando la dificultad para ver tu rendimiento aquí.
        </div>
    </section>
</div>
