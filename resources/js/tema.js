const aplicar = (tema) => {
    document.documentElement.dataset.tema = tema;
};

/** El tema elegido se guarda en este navegador, así cada persona usa el suyo. */
export const activarTema = () => {
    document.addEventListener('click', (evento) => {
        if (!evento.target.closest('[data-cambiar-tema]')) {
            return;
        }

        const tema = document.documentElement.dataset.tema === 'noche' ? 'amanecer' : 'noche';
        aplicar(tema);

        try {
            localStorage.setItem('tema', tema);
        } catch {
            // Sin almacenamiento el tema dura solo hasta cambiar de página.
        }
    });

    // Mantiene iguales las demás pestañas abiertas.
    window.addEventListener('storage', ({ key, newValue }) => {
        if (key === 'tema') {
            aplicar(newValue === 'noche' ? 'noche' : 'amanecer');
        }
    });
};
