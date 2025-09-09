/**
 * ===============================================================
 * 📄 EDITAR_USUARIO.JS - Módulo de Edición de Usuarios COPFLOW
 * ===============================================================
 * 
 * 📋 ÍNDICE:
 * ┌─────────────────────────────────────────────────────────────┐
 * │ 1. CONFIGURACIÓN Y VARIABLES                               │
 * │ 2. CARGA DE DATOS DEL USUARIO                              │
 * │ 3. VALIDACIÓN DE FORMULARIO                                │
 * │ 4. ENVÍO DE DATOS Y PROCESAMIENTO                          │
 * │ 5. INICIALIZACIÓN Y EVENTOS                                │
 * └─────────────────────────────────────────────────────────────┘
 * 
 * 🎯 FUNCIONALIDADES:
 * • Carga automática de datos del usuario
 * • Validación avanzada de campos en tiempo real
 * • Integración con API REST
 * • Modificación opcional de contraseña
 * • Feedback visual instantáneo
 * 
 * 👨‍💻 Desarrollado por: JCCODE-SAS
 * 📅 Última actualización: 2025-09-06
 * 🔗 Repositorio: https://github.com/JCCODE-SAS/copflow
 * ===============================================================
 */

(function() {
    "use strict";

    // ═══════════════════════════════════════════════════════════
    // 1. 🔧 CONFIGURACIÓN Y VARIABLES GLOBALES
    // ═══════════════════════════════════════════════════════════
    
    // Elementos del formulario
    let form, userId, nameInput, emailInput, passwordInput, 
        resetPasswordCheckbox, passwordFields, 
        roleSelect, statusSelect, submitBtn;
    
    // Datos originales del usuario para comparar cambios
    let datosOriginales = {};
    
    // Indicadores de validación
    const validationState = {
        name: true,  // Asumimos inicialmente válidos
        email: true,
        password: true
    };
    
    // Configuración de complejidad de contraseña
    const passwordConfig = {
        minLength: 8,
        requireUppercase: true,
        requireLowercase: true,
        requireNumber: true,
        requireSpecial: true
    };

    // ═══════════════════════════════════════════════════════════
    // 2. 📥 CARGA DE DATOS DEL USUARIO
    // ═══════════════════════════════════════════════════════════
    
    /**
     * Carga los datos del usuario desde el servidor
     * @param {number} id - ID del usuario a cargar
     */
    function cargarDatosUsuario(id) {
        // Mostrar indicador de carga
        document.querySelector('.user-loading-overlay').classList.remove('hidden');
        
        fetch("/public_html/dashboard/paginas/usuarios/api/ver_usuario.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar los datos del usuario');
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.user) {
                // Guardar datos originales para comparación posterior
                datosOriginales = { ...data.user };
                
                // Rellenar formulario
                nameInput.value = data.user.name || '';
                emailInput.value = data.user.email || '';
                
                if (roleSelect) {
                    for (let i = 0; i < roleSelect.options.length; i++) {
                        if (roleSelect.options[i].value === data.user.role) {
                            roleSelect.selectedIndex = i;
                            break;
                        }
                    }
                }
                
                if (statusSelect) {
                    for (let i = 0; i < statusSelect.options.length; i++) {
                        if (statusSelect.options[i].value === data.user.status) {
                            statusSelect.selectedIndex = i;
                            break;
                        }
                    }
                }
                
                // Actualizar encabezado con datos del usuario
                const userHeader = document.querySelector('.user-header');
                if (userHeader) {
                    userHeader.querySelector('h1').innerHTML = `
                        Editar Usuario: <span class="text-blue-500">${data.user.name}</span>
                    `;
                    userHeader.querySelector('p').innerHTML = `
                        ID: ${data.user.id} | Email: ${data.user.email} | Creado: ${formatearFecha(data.user.created_at)}
                    `;
                }
                
                // Inicializar estado de validación
                validationState.name = true;
                validationState.email = true;
                actualizarEstadoSubmit();
            } else {
                mostrarModalError('Error', 'No se pudo cargar la información del usuario');
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarModalError('Error', 'No se pudo cargar la información del usuario');
        })
        .finally(() => {
            // Ocultar indicador de carga
            document.querySelector('.user-loading-overlay').classList.add('hidden');
        });
    }
    
    /**
     * Formatea una fecha ISO a formato legible
     * @param {string} dateString - Fecha en formato ISO
     * @returns {string} Fecha formateada
     */
    function formatearFecha(dateString) {
        if (!dateString) return '';
        
        const options = { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        
        try {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES', options);
        } catch (e) {
            return dateString;
        }
    }

    // ═══════════════════════════════════════════════════════════
    // 3. 🔍 VALIDACIÓN DE FORMULARIO EN TIEMPO REAL
    // ═══════════════════════════════════════════════════════════
    
    /**
     * Verifica si un campo es válido y actualiza el estado visual
     * @param {HTMLElement} input - Campo a validar
     * @param {string} type - Tipo de validación ('name', 'email', 'password')
     * @returns {boolean} - Resultado de la validación
     */
    function validarCampo(input, type) {
        // Eliminar espacios innecesarios
        const value = input.value.trim();
        let isValid = false;
        let message = '';
        
        // Validación específica por tipo de campo
        switch(type) {
            case 'name':
                isValid = value.length >= 3;
                message = isValid ? '' : 'El nombre debe tener al menos 3 caracteres';
                break;
                
            case 'email':
                const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
                isValid = emailRegex.test(value);
                message = isValid ? '' : 'Ingresa un correo electrónico válido';
                
                // Verificar si el email ya existe (solo si es válido y diferente al original)
                if (isValid && value && value !== datosOriginales.email) {
                    verificarEmailExistente(value);
                    return; // La validación se completará en el callback
                }
                break;
                
            case 'password':
                // Si el checkbox no está marcado, no validamos la contraseña
                if (!resetPasswordCheckbox.checked) {
                    isValid = true;
                    break;
                }
                
                // Validar complejidad de contraseña
                const hasUppercase = /[A-Z]/.test(value);
                const hasLowercase = /[a-z]/.test(value);
                const hasNumber = /[0-9]/.test(value);
                const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(value);
                
                isValid = value.length >= passwordConfig.minLength &&
                         (!passwordConfig.requireUppercase || hasUppercase) &&
                         (!passwordConfig.requireLowercase || hasLowercase) &&
                         (!passwordConfig.requireNumber || hasNumber) &&
                         (!passwordConfig.requireSpecial || hasSpecial);
                
                message = !isValid ? generarMensajePassword(value) : '';
                break;
        }
        
        // Actualizar estado visual del campo
        actualizarEstadoCampo(input, isValid, message);
        
        // Actualizar estado de validación global
        validationState[type] = isValid;
        
        // Actualizar estado del botón de envío
        actualizarEstadoSubmit();
        
        return isValid;
    }
    
    /**
     * Genera un mensaje descriptivo para errores de contraseña
     * @param {string} value - Valor de la contraseña
     * @returns {string} Mensaje de error
     */
    function generarMensajePassword(value) {
        const issues = [];
        
        if (value.length < passwordConfig.minLength) {
            issues.push(`al menos ${passwordConfig.minLength} caracteres`);
        }
        if (passwordConfig.requireUppercase && !/[A-Z]/.test(value)) {
            issues.push('una letra mayúscula');
        }
        if (passwordConfig.requireLowercase && !/[a-z]/.test(value)) {
            issues.push('una letra minúscula');
        }
        if (passwordConfig.requireNumber && !/[0-9]/.test(value)) {
            issues.push('un número');
        }
        if (passwordConfig.requireSpecial && !/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(value)) {
            issues.push('un carácter especial');
        }
        
        return issues.length > 0 
            ? `La contraseña debe contener ${issues.join(', ')}`
            : '';
    }
    
    /**
     * Actualiza el estado visual de un campo según su validación
     * @param {HTMLElement} input - Campo a actualizar
     * @param {boolean} isValid - ¿Es válido?
     * @param {string} message - Mensaje de error (si existe)
     */
    function actualizarEstadoCampo(input, isValid, message) {
        // Encontrar el contenedor del feedback
        const feedbackEl = input.nextElementSibling;
        
        if (isValid) {
            // Estado válido
            input.classList.remove('border-red-300', 'focus:border-red-500');
            input.classList.add('border-green-300', 'focus:border-green-500');
            
            if (feedbackEl && feedbackEl.classList.contains('text-red-500')) {
                feedbackEl.textContent = '';
                feedbackEl.classList.add('hidden');
            }
        } else {
            // Estado inválido
            input.classList.remove('border-green-300', 'focus:border-green-500');
            input.classList.add('border-red-300', 'focus:border-red-500');
            
            if (feedbackEl) {
                feedbackEl.textContent = message;
                feedbackEl.classList.remove('hidden');
            }
        }
    }
    
    /**
     * Verifica si un correo electrónico ya existe en la base de datos
     * @param {string} email - Correo a verificar
     */
    function verificarEmailExistente(email) {
        // Mostrar indicador de carga
        actualizarEstadoCampo(emailInput, true, '');
        emailInput.classList.add('bg-blue-50');
        
        // Realizar verificación vía API
        fetch("/public_html/dashboard/paginas/usuarios/api/verificar_email.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ email, user_id: userId })
        })
        .then(response => response.json())
        .then(data => {
            emailInput.classList.remove('bg-blue-50');
            
            if (data.exists) {
                // Email ya registrado
                actualizarEstadoCampo(emailInput, false, 'Este correo ya está registrado por otro usuario');
                validationState.email = false;
            } else {
                // Email disponible
                actualizarEstadoCampo(emailInput, true, '');
                validationState.email = true;
            }
            
            actualizarEstadoSubmit();
        })
        .catch(error => {
            console.error("Error al verificar email:", error);
            emailInput.classList.remove('bg-blue-50');
            
            // Asumimos que es válido en caso de error para no bloquear al usuario
            actualizarEstadoCampo(emailInput, true, '');
            validationState.email = true;
            actualizarEstadoSubmit();
        });
    }
    
    /**
     * Actualiza el estado del botón de envío según validación
     */
    function actualizarEstadoSubmit() {
        if (submitBtn) {
            const isFormValid = validationState.name && 
                               validationState.email && 
                               validationState.password;
            
            const hayModificaciones = detectarModificaciones();
            
            submitBtn.disabled = !isFormValid || !hayModificaciones;
            
            if (isFormValid && hayModificaciones) {
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.add('hover:bg-blue-700');
            } else {
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:bg-blue-700');
            }
        }
    }
    
    /**
     * Detecta si hay modificaciones en el formulario
     * @returns {boolean} True si hay cambios
     */
    function detectarModificaciones() {
        // Verificar cambios en campos principales
        if (nameInput.value.trim() !== datosOriginales.name) return true;
        if (emailInput.value.trim() !== datosOriginales.email) return true;
        
        // Verificar cambios en rol
        if (roleSelect && roleSelect.value !== datosOriginales.role) return true;
        
        // Verificar cambios en estado
        if (statusSelect && statusSelect.value !== datosOriginales.status) return true;
        
        // Verificar si se va a cambiar la contraseña
        if (resetPasswordCheckbox.checked && passwordInput.value.trim() !== '') return true;
        
        return false;
    }

    // ═══════════════════════════════════════════════════════════
    // 4. 📤 ENVÍO DE DATOS Y PROCESAMIENTO
    // ═══════════════════════════════════════════════════════════
    
    /**
     * Procesa el envío del formulario de edición de usuario
     * @param {Event} e - Evento de submit
     */
    function procesarEnvioFormulario(e) {
        e.preventDefault();
        
        // Deshabilitar botón para evitar doble envío
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Actualizando...
        `;
        
        // Recopilar datos del formulario
        const formData = new FormData(form);
        
        // Añadir ID del usuario
        formData.append('id', userId);
        
        // Si no se va a cambiar la contraseña, eliminarla del formulario
        if (!resetPasswordCheckbox.checked) {
            formData.delete('password');
        }
        
        // Enviar datos vía fetch API
        fetch('/public_html/dashboard/paginas/usuarios/api/editar_usuario.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(Array.isArray(err.error) ? err.error.join(', ') : err.error || 'Error desconocido');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                mostrarModalExito('Usuario Actualizado', `
                    <div class="p-4">
                        <p class="mb-4">El usuario ha sido actualizado exitosamente.</p>
                        <div class="text-center">
                            <a href="/public_html/dashboard/paginas/usuarios/usuarios.php" class="text-blue-600 hover:underline">
                                Volver a la lista de usuarios
                            </a>
                        </div>
                    </div>
                `, () => {
                    // Redireccionar a la lista de usuarios
                    window.location.href = '/public_html/dashboard/paginas/usuarios/usuarios.php';
                });
            } else {
                throw new Error(data.message || 'Error al actualizar el usuario');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarModalError('Error al Actualizar Usuario', error.message || 'Ocurrió un error al procesar la solicitud');
            
            // Restaurar estado del botón
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Guardar Cambios';
        });
    }

    // ═══════════════════════════════════════════════════════════
    // 5. 🚀 INICIALIZACIÓN Y EVENTOS
    // ═══════════════════════════════════════════════════════════
    
    /**
     * Inicializa el módulo de edición de usuarios
     */
    function inicializarEdicionUsuarios() {
        console.log('🚀 Inicializando módulo de edición de usuarios');
        
        // Obtener referencias a elementos del DOM
        form = document.getElementById('editarUsuarioForm');
        if (!form) {
            console.error('❌ Formulario de edición de usuario no encontrado');
            return;
        }
        
        // Obtener ID del usuario desde la URL
        const urlParams = new URLSearchParams(window.location.search);
        userId = urlParams.get('id');
        
        if (!userId) {
            console.error('❌ ID de usuario no especificado');
            mostrarModalError('Error', 'No se especificó el ID del usuario a editar');
            return;
        }
        
        // Obtener referencias a campos del formulario
        nameInput = form.querySelector('input[name="name"]');
        emailInput = form.querySelector('input[name="email"]');
        passwordInput = form.querySelector('input[name="password"]');
        resetPasswordCheckbox = form.querySelector('input[name="reset_password"]');
        passwordFields = document.getElementById('passwordFields');
        roleSelect = form.querySelector('select[name="role"]');
        statusSelect = form.querySelector('select[name="status"]');
        submitBtn = form.querySelector('button[type="submit"]');
        
        // Cargar datos del usuario
        cargarDatosUsuario(userId);
        
        // Configurar eventos de validación
        if (nameInput) {
            nameInput.addEventListener('blur', () => validarCampo(nameInput, 'name'));
            nameInput.addEventListener('input', () => validarCampo(nameInput, 'name'));
        }
        
        if (emailInput) {
            emailInput.addEventListener('blur', () => validarCampo(emailInput, 'email'));
            // Debounce para verificación de email
            let emailTimeout;
            emailInput.addEventListener('input', () => {
                clearTimeout(emailTimeout);
                emailTimeout = setTimeout(() => validarCampo(emailInput, 'email'), 500);
            });
        }
        
        // Configurar checkbox de reseteo de contraseña
        if (resetPasswordCheckbox) {
            resetPasswordCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    passwordFields.classList.remove('hidden');
                    passwordInput.focus();
                    validarCampo(passwordInput, 'password');
                } else {
                    passwordFields.classList.add('hidden');
                    validationState.password = true;
                    actualizarEstadoSubmit();
                }
            });
        }
        
        if (passwordInput) {
            passwordInput.addEventListener('blur', () => validarCampo(passwordInput, 'password'));
            passwordInput.addEventListener('input', () => validarCampo(passwordInput, 'password'));
        }
        
        // Configurar evento de cambio de tipo de contraseña
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        if (togglePasswordBtn) {
            togglePasswordBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                this.innerHTML = isPassword 
                    ? '<i class="fas fa-eye-slash"></i>' 
                    : '<i class="fas fa-eye"></i>';
            });
        }
        
        // Configurar evento de generación de contraseña
        const generatePasswordBtn = document.getElementById('generarPasswordBtn');
        if (generatePasswordBtn) {
            generatePasswordBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const generatedPassword = generarContraseña();
                passwordInput.value = generatedPassword;
                passwordInput.type = 'text';
                
                // Mostrar contraseña generada
                togglePasswordBtn.innerHTML = '<i class="fas fa-eye-slash"></i>';
                
                validarCampo(passwordInput, 'password');
            });
        }
        
        // Detectar cambios en cualquier campo para actualizar estado del botón
        form.querySelectorAll('input, select').forEach(element => {
            element.addEventListener('change', actualizarEstadoSubmit);
            element.addEventListener('input', actualizarEstadoSubmit);
        });
        
        // Configurar envío del formulario
        if (form) {
            form.addEventListener('submit', procesarEnvioFormulario);
        }
        
        // Configurar botón de cancelar
        const cancelarBtn = document.getElementById('cancelarBtn');
        if (cancelarBtn) {
            cancelarBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (detectarModificaciones()) {
                    mostrarModalConfirmacion(
                        'Cancelar edición',
                        '¿Estás seguro de que deseas cancelar? Los cambios no guardados se perderán.',
                        () => {
                            window.location.href = '/public_html/dashboard/paginas/usuarios/usuarios.php';
                        }
                    );
                } else {
                    window.location.href = '/public_html/dashboard/paginas/usuarios/usuarios.php';
                }
            });
        }
        
        console.log('✅ Módulo de edición de usuarios inicializado');
    }
    
    /**
     * Genera una contraseña aleatoria segura
     * @returns {string} Contraseña generada
     */
    function generarContraseña() {
        const charset = {
            uppercase: 'ABCDEFGHJKLMNPQRSTUVWXYZ',
            lowercase: 'abcdefghijkmnopqrstuvwxyz',
            numbers: '23456789',
            special: '!@#$%^&*-_=+'
        };
        
        let password = '';
        
        // Añadir al menos un carácter de cada tipo
        password += charset.uppercase.charAt(Math.floor(Math.random() * charset.uppercase.length));
        password += charset.lowercase.charAt(Math.floor(Math.random() * charset.lowercase.length));
        password += charset.numbers.charAt(Math.floor(Math.random() * charset.numbers.length));
        password += charset.special.charAt(Math.floor(Math.random() * charset.special.length));
        
        // Completar hasta la longitud requerida
        const allCharset = charset.uppercase + charset.lowercase + charset.numbers + charset.special;
        while (password.length < passwordConfig.minLength) {
            password += allCharset.charAt(Math.floor(Math.random() * allCharset.length));
        }
        
        // Mezclar los caracteres
        return password.split('').sort(() => 0.5 - Math.random()).join('');
    }
    
    // Inicializar cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializarEdicionUsuarios);
    } else {
        inicializarEdicionUsuarios();
    }
    
    // Exponer funciones globalmente
    window.generarContraseña = generarContraseña;
    
})();