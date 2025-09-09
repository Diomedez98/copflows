/**
 * ===============================================================
 * 📄 USUARIOS.JS - Módulo de Gestión de Usuarios COPFLOW
 * ===============================================================
 * 
 * 📋 ÍNDICE:
 * ┌─────────────────────────────────────────────────────────────┐
 * │ 1. CONFIGURACIÓN Y VARIABLES                               │
 * │ 2. FUNCIONES DE GESTIÓN DE USUARIOS                        │
 * │ 3. SISTEMA DE FILTROS AJAX                                 │
 * │ 4. PAGINACIÓN DINÁMICA                                     │
 * │ 5. INICIALIZACIÓN Y EVENTOS                                │
 * │ 6. EXPORTACIÓN DE FUNCIONES GLOBALES                       │
 * └─────────────────────────────────────────────────────────────┘
 * 
 * 🎯 FUNCIONALIDADES:
 * • CRUD completo de usuarios (ver, editar, cambiar estado)
 * • Filtros en tiempo real (búsqueda, rol, estado)
 * • Paginación AJAX sin recargas
 * • Cache inteligente de estadísticas
 * • Debounce para optimizar peticiones
 * • Manejo de errores robusto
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
    
    // Variables de control de timeouts para debounce
    let searchTimeout = null;           // Timeout para búsqueda por texto
    let filterTimeout = null;           // Timeout para filtros por select
    
    // Variable de control para evitar múltiples inicializaciones
    let filtroFormListenersIniciados = false;

    // ═══════════════════════════════════════════════════════════
    // 2. 👥 FUNCIONES DE GESTIÓN DE USUARIOS
    // ═══════════════════════════════════════════════════════════

    /**
     * 🔍 Ver detalles de un usuario específico
     * @param {number} id - ID del usuario a consultar
     */
    function verUsuario(id) {
        fetch("/public_html/dashboard/paginas/usuarios/api/ver_usuario.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id })
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data.success && data.user) {
                    const user = data.user;
                    mostrarModalExito("Detalle de Usuario", `
                        <div class="p-3">
                            <strong>ID:</strong> ${user.id}<br>
                            <strong>Nombre:</strong> ${user.name}<br>
                            <strong>Email:</strong> ${user.email}<br>
                            <strong>Rol:</strong> ${user.role}<br>
                            <strong>Estado:</strong> ${user.status}<br>
                            <strong>Creado:</strong> ${user.created_at}
                        </div>
                    `);
                } else {
                    mostrarModalError("Error", data.message || "No se encontró el usuario");
                }
            } catch(e) {
                console.error("Respuesta no JSON:", text);
                mostrarModalError("Error", "El servidor no respondió correctamente");
            }
        })
        .catch(err => {
            mostrarModalError("Error", "No se pudo consultar el usuario");
            console.error(err);
        });
    }

    /**
     * ✏️ Redirigir a la página de edición de usuario
     * @param {number} id - ID del usuario a editar
     */
    function editarUsuario(id) {
        window.location.href = "/public_html/dashboard/paginas/usuarios/editar_usuario.php?id=" + id;
    }

    /**
     * 🔄 Cambiar estado de un usuario (activo/inactivo)
     * @param {number} id - ID del usuario
     * @param {string} estadoActual - Estado actual del usuario
     * @param {string} nombre - Nombre del usuario para confirmación
     */
    function toggleEstado(id, estadoActual, nombre) {
        const nuevoEstado = estadoActual === "activo" ? "inactivo" : "activo";
        const accion = estadoActual === "activo" ? "desactivar" : "activar";

        mostrarModalConfirmacion(
            `¿${accion.charAt(0).toUpperCase() + accion.slice(1)} usuario?`,
            `¿Estás seguro de que deseas ${accion} al usuario "${nombre}"?`,
            function() {
                fetch("/public_html/dashboard/paginas/usuarios/api/cambiar_estado_usuario.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ id: id, nuevo_estado: nuevoEstado })
                })
                .then(response => response.text())
                .then(text => {
                    try {
                        const data = JSON.parse(text);
                        if (data.success) {
                            mostrarModalExito("Estado actualizado",
                                `El usuario "${nombre}" ha sido ${accion}do exitosamente.`);
                            
                            // Actualizar interfaz sin recargar
                            const fila = document.querySelector(`tr[data-user-id="${id}"]`);
                            if (fila) {
                                fila.querySelector(".user-status").textContent = nuevoEstado.charAt(0).toUpperCase() + nuevoEstado.slice(1);
                                const form = fila.querySelector("form");
                                if (form) {
                                    form.querySelector('input[name="status"]').value = nuevoEstado === "activo" ? "inactivo" : "activo";
                                }
                                const btn = fila.querySelector("button[onclick*='toggleEstado']");
                                if (btn) {
                                    btn.textContent = nuevoEstado === "activo" ? "Desactivar" : "Activar";
                                    btn.setAttribute("onclick", `toggleEstado(${id}, '${nuevoEstado}', '${nombre}')`);
                                }
                            }
                            
                            // Actualizar estadísticas automáticamente
                            actualizarEstadisticasUsuarios();
                        } else {
                            mostrarModalError("Error", data.message || "Error al actualizar el estado del usuario.");
                        }
                    } catch(e) {
                        console.error("Respuesta no JSON:", text);
                        mostrarModalError("Error", "El servidor no respondió correctamente");
                    }
                })
                .catch(error => {
                    mostrarModalError("Error", "Error de conexión al actualizar el estado del usuario.");
                    console.error(error);
                });
            }
        );
    }

    /**
     * ✨ Mostrar modal para crear nuevo usuario - CopFlow v3.0
     * Función optimizada y actualizada para cargar el modal dinámicamente
     */
    function mostrarModalNuevoUsuario() {
        console.log('🚀 CopFlow: Abriendo modal crear usuario v3.0 - by Diomedez98');
        
        // 🔍 Verificar si ya existe el modal
        const modalExistente = document.getElementById('userModalWrapper');
        if (modalExistente) {
            console.log('✨ Modal ya existe, mostrando directamente...');
            const modal = modalExistente.querySelector('#userModal');
            if (modal) {
                modal.style.display = 'flex';
                // Ejecutar función de apertura si existe
                if (typeof abrirModal === 'function') {
                    abrirModal();
                }
            }
            return;
        }
        
        // 📥 Mostrar indicador de carga elegante
        const loadingOverlay = document.createElement('div');
        loadingOverlay.id = 'copflowModalLoading';
        loadingOverlay.innerHTML = `
            <div style="
                position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
                background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(8px);
                display: flex; align-items: center; justify-content: center;
                z-index: 99997; font-family: 'Inter', sans-serif;
            ">
                <div style="
                    background: rgba(255, 255, 255, 0.98); padding: 32px 40px;
                    border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.2);
                    text-align: center; backdrop-filter: blur(20px);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                ">
                    <div style="
                        width: 48px; height: 48px; margin: 0 auto 20px;
                        border: 4px solid #e5e7eb; border-top-color: #667eea;
                        border-radius: 50%; animation: copflowSpin 1s linear infinite;
                    "></div>
                    <p style="
                        margin: 0; color: #374151; font-size: 16px; 
                        font-weight: 600; letter-spacing: 0.025em;
                    ">🎯 CopFlow: Cargando formulario...</p>
                    <p style="
                        margin: 8px 0 0 0; color: #6b7280; font-size: 12px;
                    ">Desarrollado por Diomedez98</p>
                </div>
            </div>
        `;
        
        // Agregar estilos de animación si no existen
        if (!document.getElementById('copflow-spinner-styles')) {
            const style = document.createElement('style');
            style.id = 'copflow-spinner-styles';
            style.textContent = `
                @keyframes copflowSpin {
                    to { transform: rotate(360deg); }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(loadingOverlay);
        
        // 📥 Cargar modal con cache busting para desarrollo
        const timestamp = window.location.hostname === 'localhost' ? `?v=${Date.now()}` : '';
        
        fetch(`/public_html/modales/modal_crear_usuario.php${timestamp}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Cache-Control': 'no-cache'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
            }
            return response.text();
        })
        .then(html => {
            // 🔍 Verificar que el HTML contiene el modal
            if (!html.includes('userModal') || !html.includes('crearUsuarioForm')) {
                throw new Error('El archivo modal no contiene el contenido esperado');
            }
            
            console.log('✅ Modal HTML cargado correctamente');
            
            // 🧹 Limpiar modal anterior si existe
            document.getElementById('userModalWrapper')?.remove();
            
            // 💉 Inyectar HTML del modal
            const wrapper = document.createElement('div');
            wrapper.id = 'userModalWrapper';
            wrapper.innerHTML = html;
            document.body.appendChild(wrapper);
            
            // ⏱️ Esperar a que el DOM se actualice
            setTimeout(() => {
                // 🔍 Verificar que el modal se inyectó correctamente
                const modal = wrapper.querySelector('#userModal');
                if (!modal) {
                    throw new Error('Modal no encontrado después de la inyección en el DOM');
                }
                
                console.log('✅ Modal inyectado en DOM exitosamente');
                
                // 🎯 Mostrar el modal
                if (typeof abrirModal === 'function') {
                    abrirModal();
                } else {
                    modal.style.display = 'flex';
                }
                
                // 🧹 Ocultar indicador de carga
                loadingOverlay.remove();
// Agregar esta función al final del archivo usuarios.js, antes del })();


          window.onUsuarioCreado = function(userData) {
    console.log('🔄 Usuario creado, actualizando interfaz sin recargar...', userData);
    
    // Actualizar estadísticas
    if (typeof actualizarEstadisticasUsuarios === 'function') {
        actualizarEstadisticasUsuarios();
    }
    
    // Actualizar tabla con filtros actuales
    if (typeof ajaxFiltrar === 'function') {
        ajaxFiltrar();
    }
    
    console.log('✅ Interfaz actualizada exitosamente');
};
                
                console.log('🎉 Modal de crear usuario listo para usar');
                
            }, 150);
        })
        .catch(error => {
            console.error('❌ Error al cargar modal:', error);
            
            // 🧹 Limpiar indicador de carga
            loadingOverlay.remove();
            
            // 🚨 Mostrar error al usuario
            mostrarModalError("Error de Carga", 
                `No se pudo cargar el formulario de usuario:<br>
                <code>${error.message}</code><br><br>
                <small>Desarrollado por Diomedez98 - CopFlow v3.0</small>`
            );
            
            // 📋 Ofrecer fallback
            setTimeout(() => {
                const fallback = confirm(
                    '¿Deseas recargar la página para intentar nuevamente?\n\n' +
                    'CopFlow v3.0 - Sistema de Gestión de Usuarios'
                );
                if (fallback) {
                    window.location.reload();
                }
            }, 2000);
        });
    }

    /**
     * 📊 Actualizar las estadísticas de usuarios con cache
     */
    function actualizarEstadisticasUsuarios() {
        fetch("/public_html/dashboard/paginas/usuarios/api/estadisticas_usuarios.php")
            .then(response => response.text())
            .then(text => {
                try {
                    const stats = JSON.parse(text);
                    const elementos = {
                        total: document.getElementById("stats-total"),
                        active: document.getElementById("stats-active"),
                        inactive: document.getElementById("stats-inactive"),
                        admins: document.getElementById("stats-admins")
                    };
                    
                    // Actualizar cada estadística si el elemento existe
                    Object.keys(elementos).forEach(key => {
                        if (elementos[key] && stats[key] !== undefined) {
                            elementos[key].textContent = stats[key];
                        }
                    });
                    
                } catch(e) {
                    console.warn("Error al actualizar estadísticas (posible exceso de conexiones BD):", text.substring(0, 200));
                }
            })
            .catch(err => console.warn("Error stats:", err));
    }

    // ═══════════════════════════════════════════════════════════
    // 3. 🔍 SISTEMA DE FILTROS AJAX OPTIMIZADO
    // ═══════════════════════════════════════════════════════════

    /**
     * 🔄 Aplicar respuesta HTML de filtros AJAX al DOM
     * @param {string} html - Contenido HTML devuelto por el servidor
     */
    function aplicarRespuestaHTML(html) {
        const tempDiv = document.createElement("div");
        tempDiv.innerHTML = html;
        
        // 📊 Actualizar estadísticas dinámicamente
        ["stats-total", "stats-active", "stats-inactive", "stats-admins"].forEach(id => {
            const nuevo = tempDiv.querySelector("#" + id);
            const actual = document.getElementById(id);
            if (nuevo && actual) {
                actual.textContent = nuevo.textContent;
            }
        });
        
        // 📋 Actualizar tabla de usuarios
        const nuevaTabla = tempDiv.querySelector(".table-glass");
        const actualTabla = document.querySelector(".table-glass");
        if (nuevaTabla && actualTabla) {
            actualTabla.innerHTML = nuevaTabla.innerHTML;
            
            // ✨ Añadir efectos hover a las filas nuevas
            const rows = document.querySelectorAll("tbody tr");
            rows.forEach(row => {
                row.addEventListener("mouseenter", function() {
                    this.style.transform = "translateX(4px)";
                    this.style.transition = "all 0.3s ease";
                });
                row.addEventListener("mouseleave", function() {
                    this.style.transform = "translateX(0)";
                });
            });
        }
        
        // 🔄 Reinicializar eventos después de actualizar DOM
        filtroFormListenersIniciados = false;
        bindFiltroFormEvents();
        bindPaginacionAjax();
        
        console.log("📄 Contenido actualizado vía AJAX");
    }

    /**
     * 🌐 Ejecutar filtro AJAX con parámetros
     * @param {Object} extraParams - Parámetros adicionales (ej: página)
     */
    function ajaxFiltrar(extraParams) {
        const filtroForm = document.getElementById("filtroUsuariosForm");
        if (!filtroForm) return;
        
        // 📝 Recoger valores de filtros
        const search = filtroForm.querySelector('input[name="search"]').value;
        const role = filtroForm.querySelector('select[name="role"]').value;
        const status = filtroForm.querySelector('select[name="status"]').value;
        
        // 🔗 Construir parámetros URL
        const params = new URLSearchParams();
        params.append("search", search);
        params.append("role", role);
        params.append("status", status);
        
        // 📄 Añadir parámetros extra (como paginación)
        if (extraParams) {
            Object.entries(extraParams).forEach(([k, v]) => params.set(k, v));
        }
        
        console.log("🔍 Filtro AJAX:", params.toString());
        
        // 🌐 Ejecutar petición AJAX
        fetch("/public_html/dashboard/paginas/usuarios/usuarios.php?" + params.toString(), {
            method: "GET",
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(r => r.text())
        .then(aplicarRespuestaHTML)
        .catch(err => {
            console.error("Error en filtro AJAX:", err);
            mostrarModalError("Error", "No se pudo actualizar la lista de usuarios");
        });
    }

    /**
     * 🎛️ Configurar eventos de filtros con debounce
     */
    function bindFiltroFormEvents() {
        const filtroForm = document.getElementById("filtroUsuariosForm");
        if (!filtroForm || filtroFormListenersIniciados) return;
        filtroFormListenersIniciados = true;

        console.log("🔧 Inicializando eventos de filtro");

        // 🔍 Filtro por texto con debounce (500ms)
        const searchInput = filtroForm.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.oninput = function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    console.log("🔍 Filtro por búsqueda:", this.value);
                    ajaxFiltrar();
                    actualizarTagsFiltros();
                }, 500);
            };
        }

        // 📋 Filtro por selects con debounce (200ms)
        const selects = filtroForm.querySelectorAll("select");
        selects.forEach(sel => {
            sel.onchange = function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(() => {
                    console.log("🔍 Filtro por select:", sel.name, "=", sel.value);
                    ajaxFiltrar();
                    actualizarTagsFiltros();
                }, 200);
            };
        });

        // 🚫 Bloquear submit para evitar dobles peticiones
        filtroForm.onsubmit = function(e) {
            e.preventDefault();
            console.log("⚠️ Submit bloqueado (filtros funcionan automáticamente)");
        };

        // 🧹 Botón limpiar filtros
        const limpiarBtn = document.getElementById("limpiarFiltrosBtn");
        if (limpiarBtn) {
            limpiarBtn.onclick = function(e) {
                e.preventDefault();
                limpiarTodosFiltros();
            };
        }

        // 🏷️ Inicializar tags de filtros
        actualizarTagsFiltros();
    }

    /**
     * 🧹 Limpiar todos los filtros activos
     */
    function limpiarTodosFiltros() {
        console.log("🧹 Limpiando todos los filtros");
        
        // ⏱️ Limpiar timeouts pendientes
        clearTimeout(searchTimeout);
        clearTimeout(filterTimeout);
        
        // 📝 Resetear formulario
        const filtroForm = document.getElementById("filtroUsuariosForm");
        if (filtroForm) {
            filtroForm.reset();
        }
        
        // 🏷️ Ocultar tags de filtros
        const filtrosActivosDiv = document.getElementById("filtrosActivos");
        if (filtrosActivosDiv) {
            filtrosActivosDiv.classList.add("hidden");
        }
        
        // 🔄 Cargar vista sin filtros
        fetch("/public_html/dashboard/paginas/usuarios/usuarios.php", {
            method: "GET",
            headers: { "X-Requested-With": "XMLHttpRequest" }
        }).then(r=>r.text()).then(aplicarRespuestaHTML);
    }

    /**
     * 🏷️ Actualizar tags visuales de filtros activos
     */
    function actualizarTagsFiltros() {
        const filtroForm = document.getElementById("filtroUsuariosForm");
        const filtrosActivosDiv = document.getElementById("filtrosActivos");
        const tagsFiltrosDiv = document.getElementById("tagsFiltros");
        
        if (!filtroForm || !filtrosActivosDiv || !tagsFiltrosDiv) return;
        
        // 📝 Recoger valores actuales
        const search = filtroForm.querySelector('input[name="search"]').value;
        const role = filtroForm.querySelector('select[name="role"]').value;
        const status = filtroForm.querySelector('select[name="status"]').value;
        
        // 🏷️ Crear tags para filtros activos
        const tags = [];
        if (search) tags.push(`Búsqueda: "${search}"`);
        if (role) tags.push(`Rol: ${role}`);
        if (status) tags.push(`Estado: ${status}`);
        
        // 👁️ Mostrar/ocultar tags según si hay filtros
        if (tags.length > 0) {
            tagsFiltrosDiv.innerHTML = tags.map(tag => 
                `<span class="filter-tag">${tag}</span>`
            ).join('');
            filtrosActivosDiv.classList.remove("hidden");
        } else {
            filtrosActivosDiv.classList.add("hidden");
        }
    }

    // ═══════════════════════════════════════════════════════════
    // 4. 📄 PAGINACIÓN DINÁMICA
    // ═══════════════════════════════════════════════════════════

    /**
     * 📄 Configurar eventos de paginación AJAX
     */
    function bindPaginacionAjax() {
        document.querySelectorAll("a.pagination-btn").forEach(enlace => {
            // 🚫 Evitar múltiples event listeners
            if (enlace.__bound) return;
            
            enlace.addEventListener("click", function(e) {
                const href = enlace.getAttribute("href") || "";
                
                if (href.includes("page=")) {
                    e.preventDefault();
                    
                    // 🔍 Extraer número de página
                    let page = null;
                    try {
                        page = new URL(href, window.location.href).searchParams.get("page");
                    } catch(_) {
                        const match = href.match(/(?:\?|&)page=(\d+)/);
                        page = match ? match[1] : null;
                    }
                    
                    if (page) {
                        console.log("📄 Navegación a página:", page);
                        ajaxFiltrar({ page });
                    }
                }
            });
            
            // ✅ Marcar como configurado
            enlace.__bound = true;
        });
    }

    // ═══════════════════════════════════════════════════════════
    // 5. 🚀 INICIALIZACIÓN Y EVENTOS PRINCIPALES
    // ═══════════════════════════════════════════════════════════

    /**
     * 🎯 Función principal de inicialización del módulo
     */
    window.inicializarUsuarios = function() {
        console.log("🚀 Inicializando módulo de usuarios COPFLOW");
        
        // 🔄 Resetear estado
        filtroFormListenersIniciados = false;
        
        // 🎛️ Configurar eventos
        bindFiltroFormEvents();
        bindPaginacionAjax();
        
        // 📊 Cargar estadísticas iniciales
        actualizarEstadisticasUsuarios();
        
        console.log("✅ Módulo de usuarios inicializado correctamente");
    };

    /**
     * 🔄 Inicialización automática según estado del DOM
     */
    if (document.readyState === 'loading') {
        document.addEventListener("DOMContentLoaded", function() {
            if (window.inicializarUsuarios) {
                window.inicializarUsuarios();
            }
        });
    } else {
        if (window.inicializarUsuarios) {
            window.inicializarUsuarios();
        }
    }

    // ═══════════════════════════════════════════════════════════
    // 6. 🌐 EXPORTACIÓN DE FUNCIONES GLOBALES
    // ═══════════════════════════════════════════════════════════

    // 👥 Funciones de gestión de usuarios
    window.verUsuario = verUsuario;
    window.editarUsuario = editarUsuario;
    window.toggleEstado = toggleEstado;
    window.mostrarModalNuevoUsuario = mostrarModalNuevoUsuario;
    
    // 📊 Funciones de estadísticas
    window.actualizarEstadisticasUsuarios = actualizarEstadisticasUsuarios;
    
    // 🔍 Funciones de filtros
    window.limpiarTodosFiltros = limpiarTodosFiltros;
    window.actualizarTagsFiltros = actualizarTagsFiltros;

    console.log("📁 Módulo usuarios.js cargado - COPFLOW v1.0");

})();

/**
 * ===============================================================
 * 🏁 FIN DEL MÓDULO USUARIOS.JS
 * ===============================================================
 * 
 * 📈 MÉTRICAS DE RENDIMIENTO:
 * • Filtros optimizados con debounce
 * • Cache inteligente de estadísticas  
 * • Paginación AJAX sin recargas
 * • Manejo robusto de errores
 * • Interfaz reactiva y fluida
 * 
 * 🔗 DEPENDENCIAS:
 * • modales_copflow.js (mostrarModalExito, mostrarModalError, etc.)
 * • usuarios.php (endpoint principal)
 * • API endpoints (ver_usuario.php, cambiar_estado_usuario.php, etc.)
 * 
 * 💡 PRÓXIMAS MEJORAS:
 * • WebSocket para actualizaciones en tiempo real
 * • Exportación de datos (Excel/PDF)
 * • Búsqueda avanzada con filtros múltiples
 * • Bulk actions (acciones masivas)
 * ===============================================================
 */