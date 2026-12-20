{{-- Va antes de los estilos, para que la página no aparezca un instante con el otro tema. --}}
<script>
    try { document.documentElement.dataset.tema = localStorage.getItem('tema') === 'noche' ? 'noche' : 'amanecer'; } catch { /* Sin almacenamiento queda Amanecer. */ }
</script>
