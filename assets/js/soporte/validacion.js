/**
 * Validaciones compartidas
 */
(function (global) {
    const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function esEmailValido(valor) {
        return regexCorreo.test(String(valor ?? '').trim());
    }

    function esTelefonoValido(valor, obligatorio = true) {
        const t = String(valor ?? '').trim();
        if (!t) return !obligatorio;
        const digitos = t.replace(/\D/g, '');
        return digitos.length >= 9 && digitos.length <= 15;
    }

    global.ValidacionFormulario = {
        esEmailValido,
        esTelefonoValido,
        regexCorreo,
    };
})(typeof window !== 'undefined' ? window : globalThis);
