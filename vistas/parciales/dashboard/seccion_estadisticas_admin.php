<div class="tab-pane fade" id="seccion-estadisticas" role="tabpanel">
    <header class="estadisticas-panel-header mb-3">
        <h2 class="estadisticas-panel-header__titulo">
            <i class="bi bi-bar-chart" aria-hidden="true"></i>
            Análisis y Estadísticas
        </h2>
        <p class="text-muted small mb-0 estadisticas-panel-header__intro">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Consulta la situación operativa y el análisis histórico del servicio.
        </p>
    </header>

    <section class="estadisticas-bloque estadisticas-bloque--operativa mb-3" aria-labelledby="estadisticas-titulo-operativa">
        <h3 id="estadisticas-titulo-operativa" class="estadisticas-bloque__titulo">
            <i class="bi bi-activity" aria-hidden="true"></i>
            Situación actual
        </h3>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 admin-kpi-cola border-start border-warning border-4">
                    <div class="card-body py-3">
                        <div class="text-muted text-uppercase small mb-1">Sin técnico</div>
                        <div id="cola-sin-asignar" class="display-6 fw-bold text-dark">—</div>
                        <div class="form-text">Abiertas sin asignar</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 admin-kpi-cola border-start border-danger border-4">
                    <div class="card-body py-3">
                        <div class="text-muted text-uppercase small mb-1">Pendiente &gt; 7 días</div>
                        <div id="cola-pendientes" class="display-6 fw-bold text-dark">—</div>
                        <div class="form-text">Sigue en pendiente</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 admin-kpi-cola border-start border-danger border-4">
                    <div class="card-body py-3">
                        <div class="text-muted text-uppercase small mb-1">Alta prioridad</div>
                        <div id="cola-alta" class="display-6 fw-bold text-dark">—</div>
                        <div class="form-text">Abiertas (no finalizadas)</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 admin-kpi-cola border-start border-primary border-4">
                    <div class="card-body py-3">
                        <div class="text-muted text-uppercase small mb-1">En curso &gt; 14 días</div>
                        <div id="cola-en-curso" class="display-6 fw-bold text-dark">—</div>
                        <div class="form-text">Arrastre prolongado</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-0">
            <div class="card-header bg-white fw-bold text-muted text-uppercase small py-2 d-flex align-items-center gap-2">
                <i class="bi bi-people text-primary" aria-hidden="true"></i>
                <span>Carga por técnico</span>
            </div>
            <div class="card-body py-3">
                <div id="cargaTecnicosCards" class="carga-tecnico-cards-list d-md-none mb-0" aria-label="Carga por técnico en tarjetas">
                    <p class="text-center text-muted small py-3 mb-0">Cargando…</p>
                </div>
                <div id="cargaTecnicosTablaWrap" class="table-responsive d-none d-md-block">
                    <table class="table table-hover table-bordered align-middle mb-0 table-sm">
                        <thead class="table-secondary">
                            <tr>
                                <th><i class="bi bi-person-badge me-1" aria-hidden="true"></i>Técnico</th>
                                <th class="text-center" title="Pendiente"><i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>Pend.</th>
                                <th class="text-center" title="En curso"><i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>Curso</th>
                                <th class="text-center" title="Abiertas"><i class="bi bi-folder2-open me-1" aria-hidden="true"></i>Abiertas</th>
                                <th class="text-center" title="Finalizadas"><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Fin.</th>
                                <th class="text-center" title="Prioridad alta"><i class="bi bi-lightning-charge-fill me-1" aria-hidden="true"></i>Alta</th>
                                <th class="text-center" title="Prioridad media"><i class="bi bi-dash-lg me-1" aria-hidden="true"></i>Media</th>
                                <th class="text-center" title="Prioridad baja"><i class="bi bi-arrow-down-circle me-1" aria-hidden="true"></i>Baja</th>
                                <th class="text-center" title="Total asignadas"><i class="bi bi-collection me-1" aria-hidden="true"></i>Total</th>
                            </tr>
                        </thead>
                        <tbody id="tablaCargaTecnicos">
                            <tr>
                                <td colspan="9" class="text-center text-muted small py-3">Cargando…</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section class="estadisticas-bloque estadisticas-bloque--analisis" aria-labelledby="estadisticas-titulo-analisis">
        <h3 id="estadisticas-titulo-analisis" class="estadisticas-bloque__titulo">
            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
            Análisis histórico
        </h3>

        <div class="card border-0 shadow-sm mb-4 estadisticas-filtro-card">
            <button type="button"
                class="card-header bg-white border-0 w-100 text-start py-2 px-3 d-flex align-items-center gap-2 estadisticas-filtro-toggle collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#collapseFiltroEstadisticasAdmin"
                aria-expanded="false"
                aria-controls="collapseFiltroEstadisticasAdmin"
                id="btnToggleFiltroEstadisticasAdmin">
                <i class="bi bi-calendar-range text-primary" aria-hidden="true"></i>
                <span class="fw-bold text-muted text-uppercase small">Filtrar por fechas</span>
                <span id="adminFiltroResumen" class="ms-auto me-1 text-muted small fw-normal text-end text-truncate" style="max-width: 55%;">Todo el historial</span>
                <i class="bi bi-chevron-down estadisticas-filtro-chevron flex-shrink-0" aria-hidden="true"></i>
            </button>
            <div id="collapseFiltroEstadisticasAdmin" class="collapse">
                <div class="card-body border-top pt-3">
                    <div class="row g-2 align-items-end flex-wrap">
                        <div class="col-auto">
                            <label for="estadisticasDesde" class="form-label small mb-0 text-muted">Desde</label>
                            <input type="date" id="estadisticasDesde" class="form-control form-control-sm">
                        </div>
                        <div class="col-auto">
                            <label for="estadisticasHasta" class="form-label small mb-0 text-muted">Hasta</label>
                            <input type="date" id="estadisticasHasta" class="form-control form-control-sm">
                        </div>
                        <div class="col-auto">
                            <button type="button" id="btnEstadisticasAplicar" class="btn btn-primary btn-sm px-3">
                                Aplicar
                            </button>
                        </div>
                        <div class="col-auto">
                            <button type="button" id="btnEstadisticasTodo" class="btn btn-outline-secondary btn-sm" title="Ver todo el historial (sin filtro de fechas)">
                                Todo el historial
                            </button>
                        </div>
                        <div class="col-12 col-lg mt-2 mt-lg-0">
                            <div class="btn-group btn-group-sm flex-wrap" role="group" aria-label="Presets de fechas">
                                <button type="button" class="btn btn-outline-secondary" data-preset-dias="7">7 días</button>
                                <button type="button" class="btn btn-outline-secondary" data-preset-dias="30">30 días</button>
                                <button type="button" class="btn btn-outline-secondary" data-preset-dias="90">90 días</button>
                            </div>
                        </div>
                    </div>
                    <p class="form-text mb-0 mt-3 small">
                        Los gráficos de estado y prioridad cuentan incidencias <strong>creadas</strong> en el rango.
                        El tiempo medio y el ranking usan incidencias <strong>finalizadas</strong> en el rango (fecha de cierre según historial).
                    </p>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-muted text-uppercase small py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-speedometer2 text-primary"></i>
                        <span>Eficiencia operativa</span>
                    </div>
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <p class="text-muted mb-0 small">Tiempo promedio de resolución</p>
                        <div class="text-end text-info">
                            <span id="tiempo-medio" class="display-6 fw-bold">0</span>
                            <span class="h4"> h</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-muted text-uppercase small">Estado de las Incidencias</div>
                    <div class="card-body">
                        <canvas id="chartEstados" style="max-height: 250px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-muted text-uppercase small">Incidencias por Prioridad</div>
                    <div class="card-body">
                        <canvas id="chartPrioridades" style="max-height: 250px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-0">
            <div class="col-12">
                <div class="card shadow-sm h-100 mb-0">
                    <div class="card-header bg-white fw-bold text-muted text-uppercase small">
                        Ranking de eficiencia (por técnico)
                    </div>
                    <div class="card-body">
                        <canvas id="chartRankingEficiencia" style="max-height: 300px;"></canvas>
                        <div class="form-text mt-2">
                            El cierre se calcula con el primer registro del historial que pasa a <b>finalizada</b>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
