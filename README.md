# Gestión de Incidencias Eléctricas

Sistema web para reportar, gestionar y hacer seguimiento de incidencias del servicio eléctrico, con notificaciones automáticas por **WhatsApp** (bot Node.js) y correo de bienvenida (PHPMailer).

## Pila tecnológica

| Capa | Tecnología |
|------|------------|
| Servidor local | XAMPP (Apache + MySQL/MariaDB) |
| Backend | PHP 8.x, PDO, sesiones |
| Base de datos | MySQL (`gestion_incidencias`) |
| Frontend | HTML, Bootstrap 5, Bootstrap Icons, JavaScript (Fetch API) |
| Correo | PHPMailer (SMTP Gmail) |
| Bot | Node.js, **whatsapp-web.js**, **Puppeteer** (Chrome), **mysql2** |

## Funcionalidades implementadas

- **Público:** aviso de incidencia sin cuenta, seguimiento por código (`INC-XXXX`).
- **Cliente fijo:** panel con sus incidencias, nueva incidencia, mi cuenta.
- **Técnico:** cola de incidencias, gestión (estado, técnico, resolución, dificultad), historial, estadísticas, notificación WhatsApp opcional al cliente.
- **Administrador:** todo lo anterior + gestión de usuarios (alta, edición, baja lógica, reactivación), estadísticas globales y filtro de incidencias por técnico asignado.
- **Historial de gestión:** al pasar a finalizada, la línea de tiempo del modal muestra la resolución final registrada en `historial_incidencias.resolucion_informe`.
- **Auth:** login por nombre o email, contraseña obligatoria en primer acceso (`isNuevo`), middleware de rol en APIs y vistas.
- **Bot WhatsApp:** lee la cola `whatsapp_logs` y envía mensajes al crear avisos públicos o al cambiar el estado en gestión (si se marca «Notificar al cliente»).

## Dependencias

### Servidor y PHP

| Requisito | Uso |
|-----------|-----|
| **XAMPP** (Apache + MySQL/MariaDB) | Servir PHP y base de datos |
| **PHP 8.x** | Backend, sesiones, APIs |
| Extensiones PHP: `pdo_mysql`, `mbstring`, `openssl` | BD, texto y SMTP (PHPMailer) |

No se usa **Composer**. Las librerías PHP van en **`vendor/`** (ya incluidas en el repositorio).

| En `vendor/` | Versión / origen | Uso |
|--------------|------------------|-----|
| **PHPMailer** | Copia manual en `vendor/phpmailer/` | Email de bienvenida al crear usuarios |
| **Bootstrap 5** | CSS/JS en `vendor/css` y `vendor/js` | Interfaz (dashboards, login, páginas públicas) |

Opcional en la raíz del proyecto: `package.json` declara Bootstrap por si quieres actualizar assets con `npm install` en la raíz; **no es obligatorio** si usas el `vendor/` del repo.

### Frontend (navegador)

| Dependencia | Cómo se carga | Dónde se usa |
|-------------|---------------|--------------|
| **Bootstrap 5** | Local (`vendor/`) | Todas las vistas principales |
| **Bootstrap Icons** | CDN jsDelivr `1.11.3` | Iconos en tablas, modales, menús |
| **Chart.js** | CDN jsDelivr | Gráficos en dashboards **admin** y **técnico** |
| **JavaScript propio** | `assets/js/` | Fetch API hacia `app/api/` |

> **Conexión a internet:** hace falta en el navegador para cargar Bootstrap Icons y Chart.js desde CDN. El resto de la app funciona en local con XAMPP.

### Bot WhatsApp (`bot/`)

Instalación: `cd bot` → `npm install` (genera `node_modules/`; no se sube a Git).

| Paquete npm | Uso |
|-------------|-----|
| **whatsapp-web.js** | Cliente WhatsApp Web (`LocalAuth`, QR en consola) |
| **mysql2** | Lee y actualiza la cola `whatsapp_logs` |
| **qrcode-terminal** | Muestra el QR en la terminal al vincular la sesión |
| **Puppeteer** (transitivo de whatsapp-web.js) | Controla Chrome; no hace falta instalarlo aparte |

| Requisito adicional | Detalle |
|---------------------|---------|
| **Node.js 18+** | Ejecutar `node app.js` |
| **Google Chrome** | Ruta en `bot/app.js` → `puppeteer.executablePath` (por defecto Windows) |
| **MySQL** | Misma BD que PHP; credenciales en `bot/db.js` (copiar desde `db.js.example`) |
| **Grupo de WhatsApp** | Debe existir un grupo llamado **`Gestión Incidencias`** (nombre en `bot/app.js` → `enviarMensajeGrupo`). El número vinculado al bot debe ser miembro. |

### Configuración opcional

| Variable / archivo | Obligatorio | Uso |
|--------------------|-------------|-----|
| `app/soporte/config.php` | **Sí** | MySQL, `SITE_URL` |
| `PASS_MAIL` en `config.php` | No | Solo si das de alta usuarios y quieres enviar el email de bienvenida (Gmail + contraseña de aplicación) |
| `bot/db.js` | **Sí** (para el bot) | Conexión MySQL del bot |
| Bot en ejecución | No | Sin `node app.js`, la web funciona; no se envían WhatsApps |

## Estructura del proyecto

```
Gestion_Incidencias/
├── app/
│   ├── api/              # Endpoints JSON y formularios (auth, incidencias, usuarios, estadísticas)
│   ├── middlewares/      # requerir_sesion.php, requerir_rol.php
│   ├── servicios/        # Lógica de negocio (incidencias, notificaciones, estadísticas)
│   └── soporte/          # config.php, db.php, validacion.php
├── assets/               # CSS, JS, imágenes
├── bot/                  # Microservicio WhatsApp (Node.js)
├── sql/base.sql          # Esquema y datos de prueba
├── vistas/               # Dashboards, páginas públicas, parciales
├── vendor/               # Bootstrap y PHPMailer (sin Composer; incluidos en el repo)
├── package.json          # Opcional: actualizar Bootstrap en vendor/
├── index.php             # Página de inicio
└── login.php
```

## Arquitectura (resumen)

El código se organiza en capas sencillas:

- **`vistas/`** — HTML que ve el usuario (público, dashboards, modales).
- **`assets/js/`** — Lógica del navegador (Fetch hacia la API).
- **`app/api/`** — Un archivo por endpoint (JSON o redirecciones de formulario).
- **`app/middlewares/`** — Sesión y control de rol (`requerir_sesion`, `requerir_rol`).
- **`app/servicios/`** — Reglas de negocio y consultas SQL.
- **`app/soporte/`** — Conexión BD, configuración y validación compartida.
- **`bot/`** — Proceso Node.js aparte; lee la cola `whatsapp_logs` y envía mensajes.

El esquema de base de datos y datos de ejemplo están en **`sql/base.sql`**.

## Requisitos previos (resumen)

1. **XAMPP** (Apache + MySQL) y **PHP 8.x** (`pdo_mysql`, `mbstring`, `openssl`).
2. **Navegador con internet** para CDN (Bootstrap Icons, Chart.js).
3. Para WhatsApp: **Node.js 18+**, **Chrome**, `npm install` en `bot/`, grupo **`Gestión Incidencias`** en WhatsApp.
4. **Gmail** (contraseña de aplicación) solo si usas emails de bienvenida al crear usuarios.

Detalle completo en la sección [Dependencias](#dependencias).

## Instalación en un PC nuevo

### 1. Clonar o copiar el proyecto

Coloca la carpeta en el directorio de XAMPP, por ejemplo:

`C:\xampp\htdocs\Gestion_Incidencias`

### 2. Base de datos

1. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Importa o ejecuta el script `sql/base.sql` (crea la BD `gestion_incidencias`, tablas y datos de prueba).

### 3. Configuración PHP

1. Copia `app/soporte/config.php.example` → `app/soporte/config.php`.
2. Ajusta credenciales MySQL (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
3. Si vas a enviar emails de bienvenida al crear usuarios, define `PASS_MAIL` (contraseña de aplicación de Gmail). Si no usas esa función, puedes dejar un valor de ejemplo.
4. Revisa `SITE_URL` en `config.php` (por defecto `http://localhost/Gestion_Incidencias/` en local).

> `config.php` está en `.gitignore`; no subas credenciales al repositorio.

### 4. Bot de WhatsApp

```bash
cd bot
copy db.js.example db.js    # Windows; en Linux: cp db.js.example db.js
```

Edita `bot/db.js` con los mismos datos MySQL que `config.php`.

```bash
npm install
node app.js
```

1. Escanea el código QR en la consola con WhatsApp (sesión `LocalAuth`).
2. Deja el proceso en ejecución mientras quieras que se envíen notificaciones.

En `bot/app.js` puedes ajustar:

- **`puppeteer.executablePath`** — ruta de Chrome si no está en la predeterminada de Windows.
- **`nombreGrupo`** en `enviarMensajeGrupo` — debe coincidir con el nombre del grupo de avisos en WhatsApp (por defecto `Gestión Incidencias`).

Tras `npm install`, Puppeteer y el resto de dependencias del bot quedan en `bot/node_modules/` (incluido Puppeteer vía `whatsapp-web.js`).

### 5. Probar la aplicación

**URL de inicio:** `http://localhost/Gestion_Incidencias/`

Tras importar `sql/base.sql`, puedes entrar con estos usuarios (contraseña común **`123456`**). También vale el **nombre** como identificador de login:

| Rol | Email | Panel |
|-----|-------|--------|
| Administrador | `admin@electricidad.com` | `vistas/admin/dashboard.php` |
| Técnico | `juan@tecnico.com`, `pedro@tecnico.com`, `maria@tecnico.com` | `vistas/tecnico/dashboard.php` |
| Cliente fijo | `centro@cliente.com`, `hotel@cliente.com`, `pepe@cliente.com` | `vistas/cliente/dashboard.php` |

**Flujos recomendados para revisar el sistema:**

1. **Público:** Inicio → Avisar o Seguimiento (`vistas/publica/`) — crear aviso y consultar un código (ej. `INC-001` del script SQL).
2. **Admin:** Login → incidencias, usuarios, estadísticas, filtro por técnico, gestión de una incidencia (estado, resolución, historial).
3. **Técnico:** Login → cola asignada, modal de gestión, estadísticas personales.
4. **Cliente fijo:** Login → mis incidencias y nueva incidencia vinculada a la cuenta.
5. **WhatsApp (opcional):** Con el bot en marcha (`node app.js`), los avisos públicos y las notificaciones al cliente (solo si cambias el estado y marcas el check) encolan mensajes en `whatsapp_logs`.

## Seguridad (resumen)

- Consultas de escritura con **PDO preparado**.
- APIs protegidas con `requerir_rol()`; vistas con `requerir_sesion.php` y `$rol_requerido`.
- Validación compartida en `app/soporte/validacion.php` y `assets/js/soporte/validacion.js` (email, teléfono 9–15 dígitos).

## Licencia y autoría

Proyecto académico — Proyecto Final DAW.
