/**
 * Bot WhatsApp: lee whatsapp_logs (pendiente) y envía mensajes al cliente o al grupo de avisos.
 */
const { Client, LocalAuth } = require('whatsapp-web.js');
const qrcode = require('qrcode-terminal');
const db = require('./db');
//const ID_GRUPO_AVISOS = "120363422430652000@g.us";

const cliente = new Client({
    authStrategy: new LocalAuth(),
    puppeteer: {
        executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
        headless: false,
        args: [
            '--no-sandbox',
            '--disable-setuid-sandbox',
            '--disable-dev-shm-usage',
            '--disable-gpu'
        ]
    }
});

/** true cuando la sesión de WhatsApp Web está operativa. */
let botListo = false;

/** true = pulsa Enter y espera antes de volver a la lista; false = solo escribe (pruebas). */
const enviar_mensaje_cliente = true;
/** Espera tras Enter para que WhatsApp termine de enviar antes de navegar. */
const pausa_clientEnvio = 3500;
/** Espera tras escribir sin enviar (modo pruebas). */
const pausa_SinEnvios = 2000;
/** Espera tras Enter en el grupo antes de marcar éxito y volver a la lista. */
const pausa_grupoEnvio = 3500;

cliente.on('qr', (qr) => {
    console.log('ESCANEA ESTE QR (NUEVA SESIÓN):');
    qrcode.generate(qr, { small: true });
});

cliente.on('ready', () => {
    console.log('CONEXIÓN ESTABLECIDA CORRECTAMENTE');
    botListo = true;
});

/** Respaldo si el evento ready tarda: detecta #pane-side en la interfaz. */
setInterval(async () => {
    if (botListo) return;
    try {
        if (cliente.pupPage) {
            const hayChats = await cliente.pupPage.evaluate(() => {
                return document.querySelector('#pane-side') !== null;
            });
            if (hayChats) {
                console.log('INTERFAZ LISTA...BOT FUNCIONANDO');
                botListo = true;
            }
        }
    } catch (e) { /* ignore */ }
}, 5000);

/** Evita procesar dos logs a la vez. */
let procesando = false;

/**
 * Actualiza el estado de un registro en whatsapp_logs (deja de estar pendiente).
 * @param {number} logId
 * @param {'exito'|'error'} estado
 */
async function marcarLogWhatsApp(logId, estado) {
    try {
        if (estado === 'exito') {
            await db.query(
                "UPDATE whatsapp_logs SET estado_envio = 'exito', fecha_envio = NOW() WHERE id = ?",
                [logId]
            );
        } else {
            await db.query(
                "UPDATE whatsapp_logs SET estado_envio = 'error' WHERE id = ?",
                [logId]
            );
        }
    } catch (e) {
        console.error(`No se pudo actualizar whatsapp_logs id=${logId}:`, e.message);
    }
}

/**
 * Deja solo dígitos del teléfono (quita espacios, +, guiones).
 * @param {unknown} telefono
 * @returns {string}
 */
function digitosTelefono(telefono) {
    return String(telefono || '').replace(/\D/g, '');
}

/**
 * Comprueba longitud mínima/máxima para intentar un chat directo.
 * @param {unknown} telefono
 * @returns {boolean}
 */
function telefonoValidoParaWhatsApp(telefono) {
    const d = digitosTelefono(telefono);
    return d.length >= 9 && d.length <= 15;
}

/**
 * Número para la URL send?phone= (España: 34 + 9 dígitos).
 * @param {unknown} telefono
 * @returns {string}
 */
function telefonoParaUrlWhatsApp(telefono) {
    let d = digitosTelefono(telefono);
    if (d.startsWith('34') && d.length >= 11) {
        return d;
    }
    if (d.length === 9) {
        return '34' + d;
    }
    return d;
}

/**
 * Vuelve a la lista principal de chats (evita quedar en pantalla de número inválido).
 * @param {import('puppeteer').Page} page
 */
async function volverAListaChats(page) {
    try {
        await page.bringToFront();
        await page.goto('https://web.whatsapp.com/', {
            waitUntil: 'networkidle2',
            timeout: 60000
        });
        await page.waitForSelector('#pane-side', { timeout: 20000 });
        await new Promise((r) => setTimeout(r, 1500));
    } catch (e) {
        console.warn('No se pudo volver a la lista de chats:', e.message);
    }
}

/**
 * Envía (o escribe en pruebas) el mensaje al cliente por chat directo en WhatsApp Web.
 * @param {import('puppeteer').Page} page
 * @param {{ log_id: number, telefono_destino: string, mensaje: string }} reg Fila de whatsapp_logs + incidencia
 */
async function enviarMensajeCliente(page, reg) {
    const telefono = reg.telefono_destino;

    if (!telefonoValidoParaWhatsApp(telefono)) {
        console.log(`Teléfono inválido o vacío (${telefono}). Log ${reg.log_id} → error.`);
        await marcarLogWhatsApp(reg.log_id, 'error');
        return;
    }

    const phoneUrl = telefonoParaUrlWhatsApp(telefono);
    console.log('Abriendo chat directo para:', phoneUrl);

    await page.bringToFront();
    await page.goto(`https://web.whatsapp.com/send?phone=${phoneUrl}`, {
        waitUntil: 'networkidle2',
        timeout: 60000
    });

    const selectorMensaje = 'div[contenteditable="true"][data-tab="10"]';

    try {
        await page.waitForSelector(selectorMensaje, { timeout: 15000 });
    } catch (e) {
        console.log(`El número ${telefono} parece no tener WhatsApp o la carga falló.`);
        await marcarLogWhatsApp(reg.log_id, 'error');
        await volverAListaChats(page);
        return;
    }

    console.log('Chat abierto. Escribiendo...');
    await new Promise((r) => setTimeout(r, 2000));

    const lineas = reg.mensaje.split('\n');
    for (let i = 0; i < lineas.length; i++) {
        await page.keyboard.type(lineas[i]);
        if (i < lineas.length - 1) {
            await saltoLinea(page);
        }
    }

    await new Promise((r) => setTimeout(r, 500));

    if (enviar_mensaje_cliente) {
        await page.keyboard.press('Enter');
        console.log('Mensaje enviado al cliente. Esperando antes de volver a la lista...');
        await new Promise((r) => setTimeout(r, pausa_clientEnvio));
    } else {
        console.log('Mensaje escrito en el chat (modo pruebas, sin Enter).');
        await new Promise((r) => setTimeout(r, pausa_SinEnvios));
    }

    await marcarLogWhatsApp(reg.log_id, 'exito');
    await volverAListaChats(page);
}

/**
 * Busca el grupo de avisos, escribe el mensaje y lo envía con Enter.
 * @param {import('puppeteer').Page} page
 * @param {{ log_id: number, mensaje: string }} reg Fila de whatsapp_logs + incidencia
 */
async function enviarMensajeGrupo(page, reg) {
    const nombreGrupo = 'Gestión Incidencias';

    await volverAListaChats(page);
    await page.bringToFront();
    await page.mouse.click(500, 500);
    await new Promise((r) => setTimeout(r, 1000));

    const lupa = 'input[data-tab="3"]';

    try {
        await page.waitForSelector(lupa, { timeout: 10000 });
        await page.click(lupa);

        await page.keyboard.down('Control');
        await page.keyboard.press('A');
        await page.keyboard.up('Control');
        await page.keyboard.press('Backspace');
        await page.keyboard.type(nombreGrupo, { delay: 100 });

        await new Promise((r) => setTimeout(r, 3000));

        await page.keyboard.press('ArrowDown');
        await new Promise((r) => setTimeout(r, 800));
        await page.keyboard.press('Enter');

        console.log(`Chat abierto: ${nombreGrupo}`);
        await new Promise((r) => setTimeout(r, 2000));

        const lineas = reg.mensaje.split('\n');
        for (let i = 0; i < lineas.length; i++) {
            await page.keyboard.type(lineas[i]);
            if (i < lineas.length - 1) {
                await saltoLinea(page);
            }
        }

        await new Promise((r) => setTimeout(r, 500));
        await page.keyboard.press('Enter');
        console.log(`Enviado con éxito para ID ${reg.log_id}. Esperando antes de volver a la lista...`);
        await new Promise((r) => setTimeout(r, pausa_grupoEnvio));

        await marcarLogWhatsApp(reg.log_id, 'exito');
        await volverAListaChats(page);
        
    } catch (error) {
        console.log('Error en envío al grupo:', error.message);
        await marcarLogWhatsApp(reg.log_id, 'error');
        await volverAListaChats(page);
    }
}

/**
 * Toma el log pendiente más antiguo, lo procesa (cliente o grupo) y evita solapamientos con procesando.
 */
async function revisarYEnviar() {
    if (!botListo || procesando) return;
    const page = cliente.pupPage;
    if (!page) return;

    procesando = true;

    try {
        const [rows] = await db.query(`
            SELECT wl.id as log_id, wl.telefono_destino, wl.mensaje, wl.destino, i.*
            FROM whatsapp_logs wl
            INNER JOIN incidencias i ON wl.incidencias_id = i.id
            WHERE wl.estado_envio = 'pendiente' ORDER BY wl.id ASC 
            LIMIT 1
        `);

        if (rows.length === 0) {
            return;
        }

        const reg = rows[0];
        console.log(`Procesando ID ${reg.log_id} (Incidencia: ${reg.codigo_seguimiento}, destino: ${reg.destino})...`);

        try {
            if (reg.destino === 'cliente') {
                await enviarMensajeCliente(page, reg);
            } else {
                await enviarMensajeGrupo(page, reg);
            }
        } catch (err) {
            console.error(`Error procesando log ${reg.log_id}:`, err.message);
            await marcarLogWhatsApp(reg.log_id, 'error');
            await volverAListaChats(page);
        }
    } catch (err) {
        console.error('Error general:', err.message);
    } finally {
        setTimeout(() => { procesando = false; }, 5000);
    }
}

/**
 * Inserta un salto de línea en el cuadro de mensaje (Shift+Enter, sin enviar).
 * @param {import('puppeteer').Page} p
 */
async function saltoLinea(p) {
    await p.keyboard.down('Shift');
    await p.keyboard.press('Enter');
    await p.keyboard.up('Shift');
}

// Revisa la cola de whatsapp_logs cada 15 segundos
cliente.initialize();
setInterval(revisarYEnviar, 15000);
