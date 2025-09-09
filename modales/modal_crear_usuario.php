<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - CopFlow</title>
</head>

<body>

    <!-- Modal Crear Usuario - CopFlow v3.0 -->
    <div id="userModal" class="copflow-modal-overlay" style="display: none;">
        <div class="copflow-modal-container">
            <div class="copflow-modal-content">
                <!-- Header -->
                <div class="copflow-modal-header">
                    <h2>Crear Nuevo Usuario</h2>
                    <p>Complete los datos para agregar un usuario al sistema CopFlow</p>
                    <button type="button" class="copflow-modal-close" onclick="cerrarModal()">×</button>
                </div>

                <!-- Formulario -->
                <form id="crearUsuarioForm" class="copflow-form">
                    <!-- Nombre -->
                    <div class="copflow-input-group">
                        <label for="nombre">Nombre Completo *</label>
                        <input type="text" id="nombre" name="nombre" required minlength="2"
                            placeholder="Ej: Juan Pérez García" autocomplete="name">
                        <span class="copflow-error" id="error-nombre"></span>
                    </div>

                    <!-- Email -->
                    <div class="copflow-input-group">
                        <label for="email">Correo Electrónico *</label>
                        <input type="email" id="email" name="email" required placeholder="Ej: juan.perez@empresa.com"
                            autocomplete="email">
                        <span class="copflow-error" id="error-email"></span>
                        <span class="copflow-success" id="success-email"></span>
                    </div>

                    <!-- Contraseña -->
                    <div class="copflow-input-group">
                        <label for="password">Contraseña *</label>
                        <div class="copflow-password-wrapper">
                            <input type="password" id="password" name="password" required minlength="8"
                                placeholder="Mínimo 8 caracteres" autocomplete="new-password">
                            <button type="button" class="copflow-toggle-password" onclick="togglePassword()">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor"
                                        stroke-width="2" fill="none" />
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" fill="none" />
                                </svg>
                            </button>
                        </div>
                        <div class="copflow-password-strength" id="password-strength"></div>
                        <span class="copflow-error" id="error-password"></span>
                    </div>

                    <!-- Rol -->
                    <div class="copflow-input-group">
                        <label for="role">Rol del Usuario *</label>
                        <select id="role" name="role" required>
                            <option value="">Seleccione un rol</option>
                            <option value="user">Usuario</option>
                            <option value="admin">Administrador</option>
                        </select>
                        <span class="copflow-error" id="error-role"></span>
                    </div>

                    <!-- Estado -->
                    <div class="copflow-input-group">
                        <label for="status">Estado Inicial *</label>
                        <select id="status" name="status" required>
                            <option value="activo" selected>Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                        <span class="copflow-error" id="error-status"></span>
                    </div>

                    <!-- Botones -->
                    <div class="copflow-modal-footer">
                        <button type="button" class="copflow-btn copflow-btn-secondary" onclick="cerrarModal()">
                            Cancelar
                        </button>
                        <button type="submit" class="copflow-btn copflow-btn-primary" id="btn-crear">
                            <span id="btn-text">Crear Usuario</span>
                            <span id="btn-loading" style="display: none;">
                                <svg class="copflow-spinner" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                                        stroke-dasharray="31.416" stroke-dashoffset="31.416" fill="none">
                                        <animate attributeName="stroke-dasharray" dur="2s"
                                            values="0 31.416;15.708 15.708;0 31.416" repeatCount="indefinite" />
                                        <animate attributeName="stroke-dashoffset" dur="2s" values="0;-15.708;-31.416"
                                            repeatCount="indefinite" />
                                    </circle>
                                </svg>
                                Procesando...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Estilos CSS -->
    <style>
    /* === MODAL CREAR USUARIO - COPFLOW V3.0 === */
    .copflow-modal-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(0, 0, 0, 0.75) !important;
        backdrop-filter: blur(8px) !important;
        z-index: 99999 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 20px !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        animation: copflowFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    @keyframes copflowFadeIn {
        from {
            opacity: 0;
            backdrop-filter: blur(0px);
        }

        to {
            opacity: 1;
            backdrop-filter: blur(8px);
        }
    }

    .copflow-modal-container {
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(20px) !important;
        border-radius: 16px !important;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.05) !important;
        width: 100% !important;
        max-width: 480px !important;
        max-height: 90vh !important;
        overflow-y: auto !important;
        animation: copflowSlideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        position: relative !important;
    }

    @keyframes copflowSlideUp {
        from {
            opacity: 0;
            transform: translateY(40px) scale(0.95);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .copflow-modal-content {
        padding: 32px !important;
    }

    /* Header */
    .copflow-modal-header {
        text-align: center !important;
        margin-bottom: 32px !important;
        position: relative !important;
        border-bottom: 1px solid #e5e7eb !important;
        padding-bottom: 24px !important;
    }

    .copflow-modal-header h2 {
        margin: 0 0 8px 0 !important;
        font-size: 24px !important;
        font-weight: 600 !important;
        color: #1f2937 !important;
        letter-spacing: -0.025em !important;
    }

    .copflow-modal-header p {
        margin: 0 !important;
        color: #6b7280 !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
    }

    .copflow-modal-close {
        position: absolute !important;
        top: -8px !important;
        right: -8px !important;
        width: 32px !important;
        height: 32px !important;
        border: none !important;
        background: #f3f4f6 !important;
        color: #6b7280 !important;
        border-radius: 50% !important;
        font-size: 18px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-weight: 400 !important;
    }

    .copflow-modal-close:hover {
        background: #ef4444 !important;
        color: white !important;
        transform: scale(1.05) !important;
    }

    /* Formulario */
    .copflow-form {
        display: flex !important;
        flex-direction: column !important;
        gap: 24px !important;
    }

    .copflow-input-group {
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
    }

    .copflow-input-group label {
        font-weight: 500 !important;
        color: #374151 !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
    }

    .copflow-input-group input,
    .copflow-input-group select {
        padding: 12px 16px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        transition: all 0.2s ease !important;
        background: white !important;
        outline: none !important;
        color: #1f2937 !important;
    }

    .copflow-input-group input:focus,
    .copflow-input-group select:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }

    .copflow-input-group input.valid {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
    }

    .copflow-input-group input.invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
    }

    /* Wrapper para contraseña */
    .copflow-password-wrapper {
        position: relative !important;
        display: flex !important;
        align-items: center !important;
    }

    .copflow-password-wrapper input {
        flex: 1 !important;
        padding-right: 48px !important;
    }

    .copflow-toggle-password {
        position: absolute !important;
        right: 12px !important;
        background: none !important;
        border: none !important;
        cursor: pointer !important;
        padding: 4px !important;
        border-radius: 4px !important;
        transition: background 0.2s ease !important;
        color: #6b7280 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .copflow-toggle-password:hover {
        background: rgba(0, 0, 0, 0.05) !important;
        color: #374151 !important;
    }

    /* Indicador de fuerza de contraseña */
    .copflow-password-strength {
        height: 3px !important;
        background: #e5e7eb !important;
        border-radius: 2px !important;
        overflow: hidden !important;
        margin-top: 8px !important;
    }

    .copflow-password-strength::after {
        content: '' !important;
        display: block !important;
        height: 100% !important;
        width: 0% !important;
        background: linear-gradient(90deg, #ef4444, #f59e0b, #10b981) !important;
        transition: width 0.3s ease !important;
        border-radius: 2px !important;
    }

    .copflow-password-strength.weak::after {
        width: 33% !important;
    }

    .copflow-password-strength.medium::after {
        width: 66% !important;
    }

    .copflow-password-strength.strong::after {
        width: 100% !important;
    }

    /* Mensajes de error/éxito */
    .copflow-error {
        color: #ef4444 !important;
        font-size: 12px !important;
        display: none !important;
        margin-top: 4px !important;
        line-height: 1.4 !important;
    }

    .copflow-error.show {
        display: block !important;
        animation: copflowSlideDown 0.2s ease !important;
    }

    .copflow-success {
        color: #10b981 !important;
        font-size: 12px !important;
        display: none !important;
        margin-top: 4px !important;
        line-height: 1.4 !important;
    }

    .copflow-success.show {
        display: block !important;
        animation: copflowSlideDown 0.2s ease !important;
    }

    @keyframes copflowSlideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Select personalizado */
    .copflow-input-group select {
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e") !important;
        background-position: right 12px center !important;
        background-repeat: no-repeat !important;
        background-size: 16px !important;
        padding-right: 40px !important;
        cursor: pointer !important;
    }

    /* Footer con botones */
    .copflow-modal-footer {
        display: flex !important;
        gap: 12px !important;
        margin-top: 32px !important;
        padding-top: 24px !important;
        border-top: 1px solid #e5e7eb !important;
    }

    .copflow-btn {
        flex: 1 !important;
        padding: 12px 24px !important;
        border: none !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        min-height: 44px !important;
        letter-spacing: 0.025em !important;
    }

    .copflow-btn-primary {
        background: #3b82f6 !important;
        color: white !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06) !important;
    }

    .copflow-btn-primary:hover:not(:disabled) {
        background: #2563eb !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06) !important;
        transform: translateY(-1px) !important;
    }

    .copflow-btn-primary:disabled {
        opacity: 0.6 !important;
        cursor: not-allowed !important;
        transform: none !important;
        background: #9ca3af !important;
    }

    .copflow-btn-secondary {
        background: white !important;
        color: #374151 !important;
        border: 1px solid #d1d5db !important;
    }

    .copflow-btn-secondary:hover {
        background: #f9fafb !important;
        border-color: #9ca3af !important;
    }

    /* Spinner */
    .copflow-spinner {
        width: 18px !important;
        height: 18px !important;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .copflow-modal-content {
            padding: 24px !important;
        }

        .copflow-modal-footer {
            flex-direction: column !important;
        }

        .copflow-modal-container {
            margin: 16px !important;
            max-height: calc(100vh - 32px) !important;
        }
    }

    /* Scrollbar personalizada */
    .copflow-modal-container::-webkit-scrollbar {
        width: 6px !important;
    }

    .copflow-modal-container::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.05) !important;
        border-radius: 3px !important;
    }

    .copflow-modal-container::-webkit-scrollbar-thumb {
        background: rgba(156, 163, 175, 0.5) !important;
        border-radius: 3px !important;
    }

    .copflow-modal-container::-webkit-scrollbar-thumb:hover {
        background: rgba(156, 163, 175, 0.7) !important;
    }
    </style>

    <!-- JavaScript del Modal -->
    <script>
    (function() {
        'use strict';

        let passwordVisible = false;
        let emailVerified = false;
        let formValid = false;
        let enviandoFormulario = false;
        let formEventAdded = false;

        // === FUNCIONES PRINCIPALES ===

        window.abrirModal = function() {
            console.log('CopFlow: Abriendo modal crear usuario');
            const modal = document.getElementById('userModal');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';

                setTimeout(() => {
                    configurarEventosFormulario();
                    document.getElementById('nombre')?.focus();
                }, 200);
            }
        };

        window.cerrarModal = function() {
            if (enviandoFormulario) {
                console.log('No se puede cerrar modal mientras se procesa');
                return;
            }

            console.log('Cerrando modal');
            const modal = document.getElementById('userModal');
            if (modal) {
                modal.style.animation = 'copflowFadeIn 0.3s ease reverse';
                setTimeout(() => {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                    limpiarFormulario();

                    const wrapper = document.getElementById('userModalWrapper');
                    if (wrapper) {
                        wrapper.remove();
                    }
                }, 300);
            }
        };

        window.togglePassword = function() {
            const input = document.getElementById('password');
            const btn = document.querySelector('.copflow-toggle-password');
            const svg = btn.querySelector('svg');

            passwordVisible = !passwordVisible;
            input.type = passwordVisible ? 'text' : 'password';

            if (passwordVisible) {
                svg.innerHTML =
                    '<path d="m1 1 22 22" stroke="currentColor" stroke-width="2"/><path d="m1 1 22 22" stroke="currentColor" stroke-width="2"/><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" stroke="currentColor" stroke-width="2" fill="none"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 11 8 11 8a13.16 13.16 0 0 1-1.67 2.68" stroke="currentColor" stroke-width="2" fill="none"/><path d="M6.61 6.61A13.526 13.526 0 0 0 1 12s4 8 11 8a9.74 9.74 0 0 0 5-1.17" stroke="currentColor" stroke-width="2" fill="none"/>';
            } else {
                svg.innerHTML =
                    '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" fill="none"/>';
            }
        };

        // === CONFIGURAR EVENTOS DEL FORMULARIO ===

        function configurarEventosFormulario() {
            const form = document.getElementById('crearUsuarioForm');

            if (!form) {
                console.error('Formulario no encontrado en el DOM');
                return;
            }

            if (formEventAdded) {
                console.log('Eventos ya configurados');
                return;
            }

            console.log('Configurando eventos del formulario');

            form.addEventListener('submit', function(e) {
                console.log('Evento submit capturado');
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                console.log('preventDefault ejecutado - página no se recargará');

                if (!formValid || enviandoFormulario) {
                    console.warn('Formulario no válido o ya procesándose');
                    return false;
                }

                enviarFormularioAjax();
                return false;
            });

            configurarValidaciones();
            formEventAdded = true;
            console.log('Eventos del formulario configurados');
        }

        // === CONFIGURAR VALIDACIONES ===

        function configurarValidaciones() {
            const nombreInput = document.getElementById('nombre');
            if (nombreInput) {
                nombreInput.addEventListener('input', function() {
                    const error = validarNombre(this.value.trim());
                    if (error) {
                        mostrarError('nombre', error);
                    } else {
                        ocultarError('nombre');
                    }
                    validarFormulario();
                });
            }

            const emailInput = document.getElementById('email');
            if (emailInput) {
                emailInput.addEventListener('input', function() {
                    const email = this.value.trim();
                    const error = validarEmail(email);

                    const successElement = document.getElementById('success-email');
                    if (successElement) {
                        successElement.classList.remove('show');
                    }

                    if (error) {
                        mostrarError('email', error);
                        emailVerified = false;
                    } else {
                        ocultarError('email');
                        verificarEmailDisponible(email);
                    }
                    validarFormulario();
                });
            }

            const passwordInput = document.getElementById('password');
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    const error = validarPassword(password);

                    if (error) {
                        mostrarError('password', error);
                    } else {
                        ocultarError('password');
                    }

                    const strengthBar = document.getElementById('password-strength');
                    if (strengthBar && password.length > 0) {
                        const strength = calcularFuerzaPassword(password);
                        strengthBar.className = `copflow-password-strength ${strength}`;
                    } else if (strengthBar) {
                        strengthBar.className = 'copflow-password-strength';
                    }

                    validarFormulario();
                });
            }

            ['role', 'status'].forEach(campo => {
                const select = document.getElementById(campo);
                if (select) {
                    select.addEventListener('change', validarFormulario);
                }
            });

            console.log('Validaciones configuradas');
        }

        // === ENVÍO AJAX DEL FORMULARIO ===

        function enviarFormularioAjax() {
            console.log('Iniciando envío AJAX del formulario');

            enviandoFormulario = true;

            const formData = {
                name: document.getElementById('nombre').value.trim(),
                email: document.getElementById('email').value.trim(),
                password: document.getElementById('password').value,
                role: document.getElementById('role').value,
                status: document.getElementById('status').value
            };

            console.log('Datos a enviar:', formData);

            mostrarLoading(true);

            fetch('/public_html/dashboard/paginas/usuarios/api/crear_usuario.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(formData)
                })
                .then(response => {
                    console.log('Respuesta recibida:', response.status, response.statusText);
                    return response.json();
                })
                .then(data => {
                    console.log('Datos de respuesta:', data);

                    mostrarLoading(false);
                    enviandoFormulario = false;

                    if (data.success) {
                        console.log('Usuario creado exitosamente');
                        mostrarNotificacion('success', 'Usuario creado exitosamente');

                        setTimeout(() => {
                            cerrarModal();

                            setTimeout(() => {
                                if (typeof window.onUsuarioCreado === 'function') {
                                    window.onUsuarioCreado(data.data);
                                }

                                if (typeof window.actualizarEstadisticasUsuarios ===
                                    'function') {
                                    window.actualizarEstadisticasUsuarios();
                                }

                                if (typeof window.ajaxFiltrar === 'function') {
                                    window.ajaxFiltrar();
                                }
                            }, 500);
                        }, 1500);

                    } else {
                        console.error('Error del servidor:', data.message);
                        mostrarNotificacion('error', data.message || 'Error al crear usuario');
                    }
                })
                .catch(error => {
                    console.error('Error de conexión:', error);
                    mostrarLoading(false);
                    enviandoFormulario = false;
                    mostrarNotificacion('error', 'Error de conexión. Intente nuevamente');
                });
        }

        // === FUNCIONES DE UI ===

        function mostrarLoading(show) {
            const btnCrear = document.getElementById('btn-crear');
            const btnText = document.getElementById('btn-text');
            const btnLoading = document.getElementById('btn-loading');

            if (show) {
                btnCrear.disabled = true;
                btnText.style.display = 'none';
                btnLoading.style.display = 'flex';
            } else {
                btnCrear.disabled = false;
                btnText.style.display = 'flex';
                btnLoading.style.display = 'none';
            }
        }

        function mostrarNotificacion(tipo, mensaje) {
            console.log(`Notificación ${tipo}: ${mensaje}`);

            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed; top: 24px; right: 24px; z-index: 999999;
                background: ${tipo === 'success' ? '#10b981' : '#ef4444'};
                color: white; padding: 16px 24px; border-radius: 8px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.15);
                animation: slideInRight 0.3s ease;
                font-family: inherit; max-width: 400px;
                font-size: 14px; line-height: 1.5;
            `;
            notification.innerHTML = `
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span>${mensaje}</span>
                    <button onclick="this.parentElement.parentElement.remove()" 
                            style="background: none; border: none; color: white; 
                                   font-size: 18px; cursor: pointer; opacity: 0.8;
                                   padding: 0; margin: 0; line-height: 1;">×</button>
                </div>
            `;

            if (!document.getElementById('notification-styles')) {
                const style = document.createElement('style');
                style.id = 'notification-styles';
                style.textContent = `
                    @keyframes slideInRight {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                `;
                document.head.appendChild(style);
            }

            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 5000);
        }

        // === FUNCIONES DE VALIDACIÓN ===

        function validarNombre(nombre) {
            if (nombre.length < 2) return 'El nombre debe tener al menos 2 caracteres';
            if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/.test(nombre)) return 'Solo se permiten letras y espacios';
            return null;
        }

        function validarEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!regex.test(email)) return 'Formato de email no válido';
            return null;
        }

        function validarPassword(password) {
            if (password.length < 8) return 'Mínimo 8 caracteres';
            if (!/[A-Z]/.test(password)) return 'Debe contener una letra mayúscula';
            if (!/[a-z]/.test(password)) return 'Debe contener una letra minúscula';
            if (!/[0-9]/.test(password)) return 'Debe contener un número';
            return null;
        }

        function calcularFuerzaPassword(password) {
            let score = 0;
            if (password.length >= 8) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[a-z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;

            if (score < 3) return 'weak';
            if (score < 4) return 'medium';
            return 'strong';
        }

        function mostrarError(campo, mensaje) {
            const errorElement = document.getElementById(`error-${campo}`);
            const inputElement = document.getElementById(campo);

            if (errorElement && inputElement) {
                errorElement.textContent = mensaje;
                errorElement.classList.add('show');
                inputElement.classList.add('invalid');
                inputElement.classList.remove('valid');
            }
        }

        function ocultarError(campo) {
            const errorElement = document.getElementById(`error-${campo}`);
            const inputElement = document.getElementById(campo);

            if (errorElement && inputElement) {
                errorElement.classList.remove('show');
                inputElement.classList.remove('invalid');
                inputElement.classList.add('valid');
            }
        }

        function mostrarExito(campo, mensaje) {
            const successElement = document.getElementById(`success-${campo}`);
            if (successElement) {
                successElement.textContent = mensaje;
                successElement.classList.add('show');
            }
        }

        let emailTimeout;

        function verificarEmailDisponible(email) {
            clearTimeout(emailTimeout);
            emailTimeout = setTimeout(() => {
                fetch('/public_html/dashboard/paginas/usuarios/api/verificar_email.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.disponible) {
                            mostrarExito('email', 'Email disponible');
                            emailVerified = true;
                        } else {
                            mostrarError('email', 'Email ya registrado');
                            emailVerified = false;
                        }
                        validarFormulario();
                    })
                    .catch(err => {
                        console.error('Error verificando email:', err);
                        emailVerified = true;
                    });
            }, 500);
        }

        function validarFormulario() {
            const nombre = document.getElementById('nombre')?.value.trim() || '';
            const email = document.getElementById('email')?.value.trim() || '';
            const password = document.getElementById('password')?.value || '';
            const role = document.getElementById('role')?.value || '';
            const status = document.getElementById('status')?.value || '';

            const nombreValido = !validarNombre(nombre);
            const emailValido = !validarEmail(email) && emailVerified;
            const passwordValido = !validarPassword(password);

            formValid = nombreValido && emailValido && passwordValido && role && status;

            const btnCrear = document.getElementById('btn-crear');
            if (btnCrear) {
                btnCrear.disabled = !formValid || enviandoFormulario;
            }
        }

        function limpiarFormulario() {
            const form = document.getElementById('crearUsuarioForm');
            if (form) {
                form.reset();
            }

            ['nombre', 'email', 'password', 'role', 'status'].forEach(campo => {
                const input = document.getElementById(campo);
                const error = document.getElementById(`error-${campo}`);
                const success = document.getElementById(`success-${campo}`);

                if (input) {
                    input.classList.remove('valid', 'invalid');
                }
                if (error) {
                    error.classList.remove('show');
                }
                if (success) {
                    success.classList.remove('show');
                }
            });

            passwordVisible = false;
            emailVerified = false;
            formValid = false;
            enviandoFormulario = false;
            formEventAdded = false;

            const strengthBar = document.getElementById('password-strength');
            if (strengthBar) {
                strengthBar.className = 'copflow-password-strength';
            }

            const toggleBtn = document.querySelector('.copflow-toggle-password');
            if (toggleBtn) {
                const svg = toggleBtn.querySelector('svg');
                if (svg) {
                    svg.innerHTML =
                        '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" fill="none"/>';
                }
            }
        }

        // === EVENTOS GLOBALES ===

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.getElementById('userModal')?.style.display === 'flex') {
                cerrarModal();
            }
        });

        document.addEventListener('click', function(e) {
            const modal = document.getElementById('userModal');
            if (modal && e.target === modal) {
                cerrarModal();
            }
        });

        console.log('Script del modal inicializado');
    })();
    </script>

</body>

</html>