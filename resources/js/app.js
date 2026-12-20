import {
    ArrowLeftRight,
    ArrowUp,
    Boxes,
    ChartColumn,
    CircleAlert,
    CircleCheck,
    ClipboardList,
    Copy,
    Download,
    Gem,
    Hammer,
    Info,
    LayoutDashboard,
    LogOut,
    Menu,
    MoonStar,
    Package,
    Palette,
    Pencil,
    Plus,
    Printer,
    Receipt,
    Search,
    Shapes,
    ShoppingBag,
    ShoppingCart,
    Sunrise,
    Tags,
    Trash2,
    TrendingUp,
    TriangleAlert,
    Truck,
    UserCog,
    Users,
    X,
    createIcons,
} from 'lucide';
import { activarFilas, actualizar } from './filas';
import { activarFormulariosFlotantes } from './formularios';
import { activarTema } from './tema';

// Solo se incluyen los iconos usados, para que el archivo final sea liviano.
// Para usar uno nuevo: impórtalo arriba y agrégalo a esta lista.
const dibujarIconos = () => createIcons({
    icons: {
        ArrowLeftRight,
        ArrowUp,
        Boxes,
        ChartColumn,
        CircleAlert,
        CircleCheck,
        ClipboardList,
        Copy,
        Download,
        Gem,
        Hammer,
        Info,
        LayoutDashboard,
        LogOut,
        Menu,
        MoonStar,
        Package,
        Palette,
        Pencil,
        Plus,
        Printer,
        Receipt,
        Search,
        Shapes,
        ShoppingBag,
        ShoppingCart,
        Sunrise,
        Tags,
        Trash2,
        TrendingUp,
        TriangleAlert,
        Truck,
        UserCog,
        Users,
        X,
    },
    attrs: { 'stroke-width': 1.75, 'aria-hidden': 'true' },
});

dibujarIconos();
activarTema();
activarFormulariosFlotantes(dibujarIconos);
activarFilas(dibujarIconos);
document.querySelectorAll('form').forEach(actualizar);

// Modales: data-abrir-modal="id" abre un <dialog>; data-cerrar-modal lo cierra.
// En celular el menú lateral también es un <dialog>, así hereda Escape y el control del foco.
document.addEventListener('click', (evento) => {
    const abrir = evento.target.closest('[data-abrir-modal]');

    if (abrir) {
        document.getElementById(abrir.dataset.abrirModal)?.showModal();
        return;
    }

    // Un clic fuera cierra la ventana, salvo si tiene un formulario: así no se pierde lo escrito.
    const clicFuera = evento.target.matches('dialog[open]') && (evento.target.hasAttribute('data-detalle') || !evento.target.querySelector('form'));

    if (evento.target.closest('[data-cerrar-modal]') || clicFuera) {
        evento.target.closest('dialog')?.close();
        return;
    }

    evento.target.closest('[data-cerrar-alerta]')?.closest('[data-alerta]')?.remove();
});

// Los formularios con data-confirmar piden confirmación antes de enviarse.
document.addEventListener('submit', (evento) => {
    const formulario = evento.target;
    const dialogo = document.getElementById('confirmar');

    if (!formulario.dataset.confirmar || !dialogo) {
        return;
    }

    if (formulario.dataset.confirmado) {
        delete formulario.dataset.confirmado;
        return;
    }

    evento.preventDefault();
    dialogo.querySelector('[data-mensaje]').textContent = formulario.dataset.confirmar;
    dialogo.querySelector('[data-aceptar]').onclick = () => {
        dialogo.close();
        formulario.dataset.confirmado = '1';
        formulario.requestSubmit();
    };
    dialogo.showModal();
});

// La página de impresión abre el diálogo del navegador, donde se elige "Guardar como PDF".
document.querySelector('[data-imprimir-boton]')?.addEventListener('click', () => window.print());

// Un modal cuyo formulario volvió con errores se abre de nuevo.
document.querySelector('dialog[data-abierto]')?.showModal();
