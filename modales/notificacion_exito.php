<?php

/**
 * ===============================================================
 * 📄 notificacion_exito.php
 * ---------------------------------------------------------------
 * Modal de notificación de éxito reutilizable
 * Mantiene el diseño glassmorphism de COPFLOW
 * ===============================================================
 */
?>

<!-- Modal de Éxito -->
<div id="modalExito"
    class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 opacity-0 invisible transition-all duration-300">
    <div
        class="modal-content glass-effect rounded-3xl shadow-2xl p-8 w-full max-w-md mx-4 transform scale-90 transition-all duration-300">

        <!-- Icono de Éxito SVG Moderno -->
        <div class="text-center mb-6">
            <div class="w-20 h-20 flex items-center justify-center mx-auto mb-4 icon-glow-success"
                style="background: radial-gradient(circle at 60% 40%, #f3f4f6 0%, #e5e7eb 100%); border-radius: 50%; border: 2px solid #e5e7eb;">
                <svg width="56" height="56" viewBox="0 0 56 56" fill="none">
                    <circle cx="28" cy="28" r="26" stroke="#e5e7eb" stroke-width="4" fill="#fff" />
                    <path d="M17 29.5L25 37.5L39 21.5" stroke="#34d399" stroke-width="4" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <h3 class="modal-title" id="tituloExito">¡Éxito!</h3>
            <p class="text-gray-700 text-sm leading-relaxed" id="mensajeExito">La operación se realizó correctamente.
            </p>
        </div>

        <!-- Botón -->
        <div class="flex justify-center">
            <button onclick="cerrarModalExito()"
                class="btn-success px-8 py-3 rounded-2xl font-semibold transition-all duration-300 hover:scale-105 focus:outline-none">
                Aceptar
            </button>
        </div>

    </div>
</div>

<style>
.icon-glow-success {
    filter: drop-shadow(0 0 8px #34d39944);
}

.modal-title {
    color: #222;
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5em;
}

.btn-success {
    background: #34d399;
    color: #222;
    border-radius: 1em;
    font-weight: 600;
    padding: 0.75em 2em;
    border: none;
}

.btn-success:hover {
    background: #059669;
    color: #fff;
}
</style>

<script>
function mostrarModalExito(titulo = '¡Éxito!', mensaje = 'La operación se realizó correctamente.') {
    document.getElementById('tituloExito').textContent = titulo;
    document.getElementById('mensajeExito').textContent = mensaje;

    const modal = document.getElementById('modalExito');
    const content = modal.querySelector('.modal-content');

    modal.classList.remove('opacity-0', 'invisible');
    setTimeout(() => {
        content.classList.remove('scale-90');
        content.classList.add('scale-100');
    }, 10);
}

function cerrarModalExito() {
    const modal = document.getElementById('modalExito');
    const content = modal.querySelector('.modal-content');

    content.classList.remove('scale-100');
    content.classList.add('scale-90');

    setTimeout(() => {
        modal.classList.add('opacity-0', 'invisible');
    }, 200);
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalExito').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModalExito();
    }
});
</script>