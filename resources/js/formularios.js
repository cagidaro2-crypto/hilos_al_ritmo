// Formularios y detalles flotantes.
// Todo enlace que termina en /create, /edit o un número (/ventas/5) se abre en una ventana sobre la página actual.
// Si algo falla, el enlace funciona como una página normal.
import { actualizar } from './filas';

const CABECERA = { 'X-Formulario-Flotante': '1' };
const FORMULARIO = /\/(create|edit)$/;
const DETALLE = /\/\d+$/;

export function activarFormulariosFlotantes(dibujarIconos) {
    const dialogo = document.getElementById('formulario-flotante');

    if (!dialogo) {
        return;
    }

    const titulo = dialogo.querySelector('h2');
    const cuerpo = dialogo.querySelector('[data-cuerpo]');

    // Lo que estaba abierto antes, para poder volver. Por ejemplo, de una venta a su cliente.
    let abierto = null;
    let anteriores = [];

    const abrir = async (direccion) => {
        const { pathname } = new URL(direccion);
        const esDetalle = DETALLE.test(pathname);

        try {
            const respuesta = await fetch(direccion, { headers: CABECERA, cache: 'no-store' });

            if (!respuesta.ok || respuesta.redirected) {
                throw new Error('No disponible');
            }

            cuerpo.innerHTML = await respuesta.text();
            const encabezado = cuerpo.querySelector('h1');
            titulo.textContent = encabezado.textContent;
            // El título ya está arriba. En un detalle se conservan la descripción y los botones.
            (esDetalle ? encabezado : encabezado.closest('[data-encabezado]')).remove();
            dialogo.toggleAttribute('data-detalle', esDetalle);

            if (esDetalle && anteriores.length > 0) {
                cuerpo.prepend(botonVolver());
            }

            dibujarIconos();

            if (!dialogo.open) {
                dialogo.showModal();
            }

            dialogo.scrollTop = 0;
            abierto = direccion;

            if (!esDetalle) {
                actualizar(cuerpo.querySelector('form'));
                cuerpo.querySelector('input:not([type=hidden]), select, textarea')?.focus();
            }
        } catch {
            location.href = direccion;
        }
    };

    dialogo.addEventListener('close', (evento) => {
        if (evento.target === dialogo) {
            abierto = null;
            anteriores = [];
        }
    });

    document.addEventListener('click', (evento) => {
        const enlace = evento.target.closest('a[href]');

        if (!enlace || evento.button !== 0 || evento.ctrlKey || evento.metaKey || evento.shiftKey) {
            return;
        }

        const dentro = cuerpo.contains(enlace);
        const esFlotante = FORMULARIO.test(enlace.pathname) || DETALLE.test(enlace.pathname);

        // Cancelar no abre su enlace: regresa a lo anterior o cierra la ventana.
        if (dentro && enlace.matches('[data-cancelar]')) {
            evento.preventDefault();
            volver();
            return;
        }

        // Las páginas del historial, en un detalle abierto como página, siguen siendo enlaces normales.
        if (!esFlotante || enlace.origin !== location.origin || (!dentro && enlace.pathname === location.pathname)) {
            return;
        }

        evento.preventDefault();

        if (dentro && abierto && new URL(abierto).pathname !== enlace.pathname) {
            anteriores.push(abierto);
        }

        abrir(enlace.href);
    });

    const volver = () => (anteriores.length > 0 ? abrir(anteriores.pop()) : dialogo.close());

    cuerpo.addEventListener('click', (evento) => {
        if (evento.target.closest('[data-volver]')) {
            volver();
        }
    });

    cuerpo.addEventListener('submit', async (evento) => {
        const formulario = evento.target;

        // Anular o eliminar primero pide confirmación (app.js) y luego vuelve a enviarse.
        if (formulario.dataset.confirmar && !formulario.dataset.confirmado) {
            return;
        }

        evento.preventDefault();
        const botones = [...formulario.elements].filter((campo) => campo.type === 'submit');
        // El botón usado también viaja: distingue guardar un borrador de confirmar.
        const datos = new FormData(formulario, evento.submitter);

        limpiarErrores(formulario);
        botones.forEach((boton) => (boton.disabled = true));

        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: { ...CABECERA, Accept: 'application/json' },
                body: datos,
            });

            if (respuesta.ok) {
                const { destino } = await respuesta.json();
                location.href = aLista(destino);
                return;
            }

            if (respuesta.status === 422) {
                mostrarErrores(formulario, (await respuesta.json()).errors);
            } else if (respuesta.status === 401 || respuesta.status === 419) {
                avisar(formulario, 'Tu sesión terminó. Recarga la página y vuelve a entrar.');
            } else if (respuesta.status === 413) {
                avisar(formulario, 'La foto es demasiado pesada.');
            } else {
                avisar(formulario, 'No se pudo guardar. Inténtalo de nuevo.');
            }
        } catch {
            avisar(formulario, 'No hay conexión con el servidor. Comprueba que esté encendido.');
        }

        botones.forEach((boton) => (boton.disabled = false));
    });
}

// Guardar desde una ventana deja a la persona en la lista, con sus filtros, en vez de abrir el detalle como página.
function aLista(destino) {
    const { pathname } = new URL(destino);

    if (!DETALLE.test(pathname) || pathname === location.pathname) {
        return destino;
    }

    const lista = pathname.replace(DETALLE, '');

    return lista === location.pathname ? location.href : lista;
}

function botonVolver() {
    const boton = document.createElement('button');
    boton.type = 'button';
    boton.dataset.volver = '';
    boton.className = 'min-h-11 self-start text-sm font-medium text-enlace underline underline-offset-2';
    boton.textContent = 'Volver';

    return boton;
}

function limpiarErrores(formulario) {
    formulario.querySelectorAll('[data-error]').forEach((error) => error.remove());
    formulario.querySelectorAll('[aria-invalid]').forEach((campo) => campo.removeAttribute('aria-invalid'));
}

function avisar(formulario, mensaje) {
    const aviso = document.createElement('p');
    aviso.dataset.error = '';
    aviso.setAttribute('role', 'alert');
    aviso.className = 'rounded-lg border border-error-borde bg-error-fondo px-4 py-3 text-sm text-error';
    aviso.textContent = mensaje;
    formulario.prepend(aviso);
    aviso.scrollIntoView({ block: 'nearest' });
}

function mostrarErrores(formulario, errores) {
    let primero = null;

    for (const [clave, mensajes] of Object.entries(errores)) {
        // detalles.0.cantidad es detalles[0][cantidad] en el formulario.
        const [raiz, ...partes] = clave.split('.');
        const campo = formulario.elements.namedItem(raiz + partes.map((parte) => `[${parte}]`).join(''));

        if (!(campo instanceof HTMLElement)) {
            avisar(formulario, mensajes[0]);
            continue;
        }

        const error = document.createElement('p');
        error.dataset.error = '';
        error.id = `${clave}-error`;
        error.className = 'text-sm text-error';
        error.textContent = mensajes[0];
        campo.after(error);
        campo.setAttribute('aria-invalid', 'true');
        campo.setAttribute('aria-errormessage', error.id);
        primero ??= campo;
    }

    primero?.focus({ preventScroll: true });
    primero?.scrollIntoView({ block: 'center' });
}
