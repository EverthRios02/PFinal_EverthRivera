/**
 * Dashboard técnico: incidencias compartidas + estadísticas personales.
 */
document.addEventListener('DOMContentLoaded', () => {
    initPanelIncidencias('tecnico');
    if (typeof initMiCuenta === 'function') {
        initMiCuenta();
    }
    if (typeof inicializarControlesEstadisticasTecnico === 'function') {
        inicializarControlesEstadisticasTecnico();
    }
    if (typeof recargarPanelEstadisticasTecnico === 'function') {
        recargarPanelEstadisticasTecnico();
    }
});

setInterval(() => {
    refrescarIncidenciasPanel();
    if (typeof recargarPanelEstadisticasTecnico === 'function') {
        recargarPanelEstadisticasTecnico();
    }
}, 60000);
