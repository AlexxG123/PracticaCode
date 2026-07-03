document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Búsqueda en vivo (Live Search)
    const buscador = document.getElementById('buscador-live');
    const tarjetas = document.querySelectorAll('.apunte-card');
    const contador = document.getElementById('count-apuntes');

    if (buscador) {
        buscador.addEventListener('keyup', function() {
            const termino = this.value.toLowerCase();
            let visibles = 0;

            tarjetas.forEach(card => {
                const titulo = card.dataset.titulo || '';
                const materia = card.dataset.materia || '';
                
                if (titulo.includes(termino) || materia.includes(termino)) {
                    card.style.display = 'flex';
                    visibles++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (contador) contador.textContent = visibles;
        });
    }

    // 2. Contador de caracteres en el textarea
    const textarea = document.getElementById('texto-contenido');
    const contadorLetras = document.getElementById('contador-letras');
    if (textarea && contadorLetras) {
        contadorLetras.textContent = textarea.value.length;
        textarea.addEventListener('input', function() {
            contadorLetras.textContent = this.value.length;
        });
    }
});

// 3. Confirmación elegante antes de eliminar
function confirmarEliminar(id) {
    if (confirm('¿Estás seguro de que quieres eliminar este apunte? Esta acción no se puede deshacer.')) {
        window.location.href = `index.php?accion=apuntes_eliminar&id=${id}&confirm=1`;
    }
}