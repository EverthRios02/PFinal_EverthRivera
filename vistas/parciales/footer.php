<?php
require_once __DIR__ . '/../../app/soporte/config.php';
?>
<footer class="main-footer">
    <div class="footer-container">
        <div class="row footer-cols align-items-start g-4 g-lg-5">
            <div class="col-sm-6 col-lg-4 footer-col footer-col--brand">
                <h2 class="footer-brand-title h6 fw-bold mb-2">
                    <a href="<?= base_url('index.php') ?>" class="footer-brand-title__link">Gestión Eléctrica</a>
                </h2>
                <p class="footer-brand-lead mb-2">
                    Plataforma para avisar fallos del servicio eléctrico, consultar el estado con tu código de seguimiento y coordinar la resolución con el equipo técnico.
                </p>
                <p class="footer-brand-detail mb-0 small">
                    Puedes registrar una incidencia sin cuenta. Si eres técnico, administrador o cliente, accede con tu usuario para gestionar avisos, estadísticas y tu perfil desde el panel.
                </p>
            </div>

            <div class="col-sm-6 col-lg-3 footer-col footer-col--links">
                <h3 class="footer-section-title h6 fw-semibold mb-3">
                    <i class="bi bi-link-45deg footer-heading-icon" aria-hidden="true"></i>
                    Enlaces rápidos
                </h3>
                <nav class="footer-nav" aria-label="Pie de página">
                    <ul class="list-unstyled mb-0 footer-links-list">
                        <li class="footer-links-list__item">
                            <a href="<?= base_url('index.php') ?>" class="footer-link">
                                <i class="bi bi-house-door footer-link-icon" aria-hidden="true"></i>
                                <span class="footer-link__text">Inicio</span>
                            </a>
                        </li>
                        <li class="footer-links-list__item">
                            <a href="<?= base_url('vistas/publica/avisar.php') ?>" class="footer-link">
                                <i class="bi bi-plus-circle footer-link-icon" aria-hidden="true"></i>
                                <span class="footer-link__text">Avisar incidencia</span>
                            </a>
                        </li>
                        <li class="footer-links-list__item">
                            <a href="<?= base_url('vistas/publica/seguimiento.php') ?>" class="footer-link">
                                <i class="bi bi-upc-scan footer-link-icon" aria-hidden="true"></i>
                                <span class="footer-link__text">Seguimiento por código</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="col-12 col-lg-5 footer-col footer-col--contact">
                <h3 class="footer-section-title h6 fw-semibold mb-3">
                    <i class="bi bi-headset footer-heading-icon" aria-hidden="true"></i>
                    Contacto soporte
                </h3>
                <ul class="list-unstyled mb-0 footer-contact-list">
                    <li class="footer-contact-list__item">
                        <a href="mailto:gestionincidenciassoporte@gmail.com" class="footer-link footer-contact-link footer-contact-link--email">
                            <i class="bi bi-envelope-at footer-link-icon" aria-hidden="true"></i>
                            <span class="footer-link__text">gestionincidenciassoporte@gmail.com</span>
                        </a>
                    </li>
                    <li class="footer-contact-list__item">
                        <a href="tel:+34900000000" class="footer-link footer-contact-link">
                            <i class="bi bi-telephone-outbound footer-link-icon" aria-hidden="true"></i>
                            <span class="footer-link__text">+34 900 000 000</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom text-center">
            <p class="footer-bottom__text mb-0">
                &copy; <?= (int) date('Y'); ?> <strong>Proyecto Final DAW</strong>. Todos los derechos reservados.
            </p>
        </div>
    </div>
</footer>
