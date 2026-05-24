<div class="tab-pane fade" id="seccion-cuenta" role="tabpanel">
    <header class="mi-cuenta-header mb-3">
        <h2 class="mi-cuenta-header__titulo">
            <i class="bi bi-person-circle" aria-hidden="true"></i>
            Mi cuenta
        </h2>
        <p class="text-muted small mb-0 mi-cuenta-header__intro">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Puedes actualizar tus datos de contacto y contraseña.
        </p>
    </header>

    <form id="formMiCuenta" class="admin-formulario-panel mi-cuenta-form" novalidate autocomplete="off">
        <input type="hidden" id="mi_cuenta_id" name="id">

        <section class="mi-cuenta-bloque" aria-label="Datos de mi cuenta">
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="mi_cuenta_nombre" name="nombre"
                            placeholder="Nombre" required autocomplete="name">
                        <label for="mi_cuenta_nombre">
                            <i class="bi bi-person mi-cuenta-label-icon" aria-hidden="true"></i>Nombre
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="tel" class="form-control" id="mi_cuenta_telefono" name="telefono"
                            placeholder="Teléfono" required autocomplete="tel">
                        <label for="mi_cuenta_telefono">
                            <i class="bi bi-telephone mi-cuenta-label-icon" aria-hidden="true"></i>Teléfono
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="mi_cuenta_email" name="correo"
                            placeholder="Correo" required autocomplete="email" inputmode="email" spellcheck="false">
                        <label for="mi_cuenta_email">
                            <i class="bi bi-envelope mi-cuenta-label-icon" aria-hidden="true"></i>Correo electrónico
                        </label>
                    </div>
                </div>
            </div>

            <p class="form-text mi-cuenta-bloque__ayuda mb-2 mt-3">
                <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                Para cambiar la contraseña, rellena ambos campos. Si no quieres cambiarla, déjalos vacíos.
            </p>

            <div class="row g-2">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="mi_cuenta_pass_actual"
                            name="pass_actual_cuenta" placeholder="Contraseña actual" value=""
                            autocomplete="current-password">
                        <label for="mi_cuenta_pass_actual">
                            <i class="bi bi-lock mi-cuenta-label-icon" aria-hidden="true"></i>Contraseña actual
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="mi_cuenta_pass_nueva"
                            name="nueva_pass_cuenta" placeholder="Nueva contraseña" value=""
                            autocomplete="new-password" minlength="6">
                        <label for="mi_cuenta_pass_nueva">
                            <i class="bi bi-key mi-cuenta-label-icon" aria-hidden="true"></i>Nueva contraseña
                        </label>
                    </div>
                </div>
            </div>

            <div id="miCuentaMensaje" class="d-none" role="status" aria-live="polite"></div>

            <div class="mi-cuenta-form__acciones pt-1 mb-0">
                <div class="d-grid mi-cuenta-form__btn-wrap">
                    <button type="submit" class="btn btn-primary shadow-sm" id="btnGuardarMiCuenta">
                        <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>
                        Guardar cambios
                    </button>
                </div>
            </div>
        </section>
    </form>
</div>
