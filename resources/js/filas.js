// Renglones que se agregan y se quitan, totales en vivo y cálculos del servidor mientras se escribe.
// Todo se escucha en el documento, así funciona igual en una página y en una ventana flotante.
const pesos = new Intl.NumberFormat('es-CO', { maximumFractionDigits: 2 });
let espera;
let turno = 0;

export function activarFilas(dibujarIconos) {
    document.addEventListener('click', (evento) => {
        const agregar = evento.target.closest('[data-agregar-fila]');
        const quitar = evento.target.closest('[data-quitar-fila]');
        const subir = evento.target.closest('[data-subir-fila]');

        if (agregar) {
            const filas = agregar.closest('[data-filas]');
            const nueva = filas.querySelector('template').innerHTML.replaceAll('__i__', filas.dataset.siguiente++);
            const lista = filas.querySelector('[data-lista]');
            lista.insertAdjacentHTML('beforeend', nueva);
            dibujarIconos();
            lista.lastElementChild.querySelector('select, input')?.focus();
        } else if (quitar) {
            const formulario = quitar.form;
            quitar.closest('[data-fila]').remove();
            actualizar(formulario);
        } else if (subir) {
            const fila = subir.closest('[data-fila]');
            fila.previousElementSibling?.before(fila);
            subir.focus();
        }
    });

    document.addEventListener('input', (evento) => {
        const campo = evento.target;

        if (campo.matches('[data-llena]')) {
            llenar(campo);
        }

        actualizar(campo.form);
    });
}

// Al elegir un material o producto, completa los valores conocidos de ese renglón.
function llenar(campo) {
    const valores = JSON.parse(campo.closest('[data-filas]').dataset.valores)[campo.value] ?? {};

    for (const [nombre, valor] of Object.entries(valores)) {
        const destino = campo.closest('[data-fila]').querySelector(`[name$="[${nombre}]"]`);

        if (destino) {
            destino.value = valor;
        }
    }
}

export function actualizar(formulario) {
    if (!formulario) {
        return;
    }

    sumar(formulario);

    if (formulario.dataset.calculo) {
        clearTimeout(espera);
        espera = setTimeout(() => calcular(formulario), 300);
    }
}

// Es una guía para quien escribe: el total que se guarda lo calcula el servidor.
function sumar(formulario) {
    const total = formulario.querySelector('[data-total]');

    if (!total) {
        return;
    }

    const leer = (fila, nombre) => Number(fila.querySelector(`[name$="[${nombre}]"]`)?.value || 0);
    const suma = [...formulario.querySelectorAll('[data-fila]')].reduce(
        (acumulado, fila) => acumulado + leer(fila, 'cantidad') * leer(fila, 'precio_unitario') - leer(fila, 'descuento'),
        0,
    );

    total.textContent = `$ ${pesos.format(suma)}`;
}

async function calcular(formulario) {
    const actual = ++turno;
    const datos = new URLSearchParams();

    for (const [nombre, valor] of new FormData(formulario)) {
        if (typeof valor === 'string' && !nombre.startsWith('_')) {
            datos.append(nombre, valor);
        }
    }

    try {
        const respuesta = await fetch(`${formulario.dataset.calculo}?${datos}`);

        // Si ya se escribió algo más, esta respuesta quedó vieja.
        if (respuesta.ok && actual === turno) {
            formulario.querySelector('[data-resultado]').innerHTML = await respuesta.text();
        }
    } catch {
        // Sin conexión no hay vista previa; al guardar, el servidor vuelve a comprobar todo.
    }
}
