# Hilo al Ritmo

Aplicación web para administrar un negocio de manillas artesanales: materiales, diseños, producción, compras, ventas, gastos, ganancias y reportes.

**Tecnología:** Laravel 13, PHP 8.3, MySQL 8, Blade, Tailwind CSS 4, Vite y Lucide.

## Poner en marcha

1. Inicia MySQL en Laragon.
2. La primera vez, descarga el proyecto, crea en MySQL una base de datos vacía llamada `hilo_al_ritmo` y ejecuta:

```powershell
git clone https://github.com/cagidaro2-crypto/hilos_al_ritmo.git
cd hilos_al_ritmo
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
```

3. Enciende el servidor y abre http://127.0.0.1:8000

```powershell
php artisan serve
```

4. Crea el administrador, o cambia su contraseña. El comando la pide sin mostrarla:

```powershell
php artisan admin:crear correo@ejemplo.com
```

## Orden recomendado

1. **Materiales:** registra hilos, cuentas y broches con su foto y lo que tienes hoy.
2. **Proveedores y Compras:** al confirmar una compra, el material entra al inventario.
3. **Diseños:** la receta de una manilla, con hasta 3 fotos.
4. **Producción:** descuenta los materiales y suma manillas terminadas.
5. **Clientes y Ventas:** descuenta manillas y guarda su costo de ese momento.
6. **Gastos:** empaques, transporte y servicios. Las compras de materiales no van aquí.
7. **Ganancias y Reportes.**

## Reglas del negocio

- El hilo se guarda siempre en centímetros. 1 metro son 100 cm; cada rollo indica cuántos trae.
- El costo de un material es el promedio ponderado de sus compras.
- Costo de una manilla = (materiales + costo adicional) / cantidad producida.
- Ganancia neta = ingresos - costo de las manillas vendidas - gastos operativos.
- Ninguna existencia puede quedar negativa. Lo controlan los servicios y la base de datos.
- Compras, producciones y ventas confirmadas no se borran: se anulan y el historial se conserva.
- Vender por debajo del precio o con descuento exige el permiso de descuentos.

## Dónde está cada cosa

| Carpeta | Contenido |
| --- | --- |
| `app/Services` | Reglas del negocio y transacciones |
| `app/Http/Controllers` | Reciben la petición y eligen la vista |
| `app/Http/Requests` | Validaciones |
| `app/Models` y `app/Enums` | Datos y sus estados |
| `app/Support` | Decimales exactos, formatos, periodos y Excel |
| `resources/views` | Pantallas; las piezas comunes están en `components` |
| `resources/js` | Ventanas flotantes y renglones de los formularios |
| `database/migrations` | Tablas |
| `tests/Feature` | Pruebas automáticas |

`InventarioService::mover` y `ProductoService::mover` son las únicas entradas para cambiar existencias.

## Pruebas

Usan una base en memoria y no tocan tus datos.

```powershell
php artisan test
```

## Publicar en Wasmer

`app.yaml` pide una base MySQL y un disco permanente para las fotos. En el panel de Wasmer solo hay que agregar la variable `APP_KEY`, que se obtiene con `php artisan key:generate --show`.

Las tablas y el administrador se crean desde tu computador. Copia los datos de la base de Wasmer en un archivo `.env.production` (`DB_CONNECTION=mysql`, `DB_SSL=true`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME` y `DB_PASSWORD`) y ejecuta:

```powershell
php artisan migrate --seed --env=production
php artisan admin:crear correo@ejemplo.com --env=production
```

## Pendiente

- Recuperar la contraseña por correo: falta configurar un servicio de correo en `.env`.
