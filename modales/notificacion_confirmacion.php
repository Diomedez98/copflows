<?php

/**
 * ===============================================================
 * 📄 notificacion_confirmacion.php
 * ---------------------------------------------------------------
 * Modal de confirmación reutilizable con acciones
 * Mantiene el diseño glassmorphism de COPFLOW
 * ===============================================================
 */
?>

<!-- Modal de Confirmación -->
<div id="modalConfirmacion"
    class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 opacity-0 invisible transition-all duration-300">
    <div
        class="modal-content glass-effect rounded-3xl shadow-2xl p-8 w-full max-w-md mx-4 transform scale-90 transition-all duration-300">

        <!-- Icono de Confirmación -->
        <div class="text-center mb-6">
            <div
                class="w-20 h-20 bg-gradient-to-br from-amber-400/25 to-orange-600/10 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm border border-amber-400/20 icon-glow-warning">
                <svg class="w-10 h-10 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
            </div>
            <h3 class="modal-title" id="tituloConfirmacion">¿Estás seguro?</h3>
            <p class="text-gray-700 text-sm leading-relaxed" id="mensajeConfirmacion">Esta acción no se puede deshacer.
            </p>
        </div>

        <!-- Botones -->
        <div class="flex gap-4 justify-center">
            <button onclick="cerrarModalConfirmacion()"
                class="btn-cancel px-6 py-3 rounded-2xl font-semibold transition-all duration-300 hover:scale-105 focus:outline-none">
                Cancelar
            </button>
            <button onclick="confirmarAccion()"
                class="btn-confirm px-6 py-3 rounded-2xl font-semibold transition-all duration-300 hover:scale-105 focus:outline-none">
                Confirmar
            </button>
        </div>

    </div>
</div>

<style>
.icon-glow-warning {
    filter: drop-shadow(0 0 12px rgba(251, 191, 36, 0.25));
}

.modal-title {
    color: #222;
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5em;
}

.btn-cancel,
.btn-confirm {
    border-radius: 1em;
    font-weight: 600;
    padding: 0.75em 2em;
    border: none;
}

.btn-cancel {
    background: #e5e7eb;
    color: #444;
}

.btn-cancel:hover {
    background: #d1d5db;
}

.btn-confirm {
    background: #fbbf24;
    color: #222;
}

.btn-confirm:hover {
    background: #f59e0b;
}
</style>

<script>
let accionConfirmacion = null;

function mostrarModalConfirmacion(titulo = '¿Estás seguro?', mensaje = 'Esta acción no se puede deshacer.', callback =
    null) {
    document.getElementById('tituloConfirmacion').textContent = titulo;
    document.getElementById('mensajeConfirmacion').textContent = mensaje;
    accionConfirmacion = callback;

    const modal = document.getElementById('modalConfirmacion');
    const content = modal.querySelector('.modal-content');

    modal.classList.remove('opacity-0', 'invisible');
    setTimeout(() => {
        content.classList.remove('scale-90');
        content.classList.add('scale-100');
    }, 10);
}

function cerrarModalConfirmacion() {
    const modal = document.getElementById('modalConfirmacion');
    const content = modal.querySelector('.modal-content');

    content.classList.remove('scale-100');
    content.classList.add('scale-90');

    setTimeout(() => {
        modal.classList.add('opacity-0', 'invisible');
        accionConfirmacion = null;
    }, 200);
}

function confirmarAccion() {
    if (typeof accionConfirmacion === 'function') {
        accionConfirmacion();
    }
    cerrarModalConfirmacion();
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalConfirmacion').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModalConfirmacion();
    }
});
</script>