<?php

/**
 * ===============================================================
 * 📄 notificacion_error.php  
 * ---------------------------------------------------------------
 * Modal de notificación de error reutilizable
 * Mantiene el diseño glassmorphism de COPFLOW
 * ===============================================================
 */
?>

<!-- Modal de Error -->
<div id="modalError"
    class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 opacity-0 invisible transition-all duration-300">
    <div
        class="modal-content glass-effect rounded-3xl shadow-2xl p-8 w-full max-w-md mx-4 transform scale-90 transition-all duration-300">

        <!-- Icono de Error SVG Moderno -->
        <div class="text-center mb-6">
            <div class="w-20 h-20 flex items-center justify-center mx-auto mb-4 icon-glow-error"
                style="background: radial-gradient(circle at 60% 40%, #f3f4f6 0%, #e5e7eb 100%); border-radius: 50%; border: 2px solid #e5e7eb;">
                <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                    <circle cx="28" cy="28" r="26" stroke="#e5e7eb" stroke-width="4" fill="#fff" />
                    <line x1="18" y1="18" x2="38" y2="38" stroke="#ef4444" stroke-width="4" stroke-linecap="round" />
                    <line x1="38" y1="18" x2="18" y2="38" stroke="#ef4444" stroke-width="4" stroke-linecap="round" />
                </svg>
            </div>
            <h3 class="modal-title" id="tituloError">¡Error!</h3>
            <p class="text-gray-700 text-sm leading-relaxed" id="mensajeError">Ha ocurrido un error inesperado.</p>
        </div>

        <!-- Botón -->
        <div class="flex justify-center">
            <button onclick="cerrarModalError()"
                class="btn-error px-8 py-3 rounded-2xl font-semibold transition-all duration-300 hover:scale-105 focus:outline-none">
                Entendido
            </button>
        </div>

    </div>
</div>

<style>
.icon-glow-error {
    filter: drop-shadow(0 0 8px #ef444444);
}

.modal-title {
    color: #222;
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5em;
}

.btn-error {
    background: #ef4444;
    color: #fff;
    border-radius: 1em;
    font-weight: 600;
    padding: 0.75em 2em;
    border: none;
}

.btn-error:hover {
    background: #b91c1c;
    color: #fff;
}
</style>

<script>
function mostrarModalError(titulo = '¡Error!', mensaje = 'Ha ocurrido un error inesperado.') {
    document.getElementById('tituloError').textContent = titulo;
    document.getElementById('mensajeError').textContent = mensaje;

    const modal = document.getElementById('modalError');
    const content = modal.querySelector('.modal-content');

    modal.classList.remove('opacity-0', 'invisible');
    setTimeout(() => {
        content.classList.remove('scale-90');
        content.classList.add('scale-100');
    }, 10);
}

function cerrarModalError() {
    const modal = document.getElementById('modalError');
    const content = modal.querySelector('.modal-content');

    content.classList.remove('scale-100');
    content.classList.add('scale-90');

    setTimeout(() => {
        modal.classList.add('opacity-0', 'invisible');
    }, 200);
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalError').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModalError();
    }
});
</script>