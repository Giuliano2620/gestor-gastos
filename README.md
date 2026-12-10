# Gestor de gastos

Aplicación web para registrar ingresos y gastos personales. Cada persona crea su cuenta y ve únicamente sus propios movimientos, con búsqueda y filtros en tiempo real y un resumen de totales que se actualiza al filtrar.

Proyecto personal de aprendizaje: backend en **Laravel**, interfaz interactiva en **React** y estilos con **Tailwind CSS**, armado paso a paso y sin kits de autenticación (el registro, el login y la protección de rutas están escritos a mano).

<!--
Cuando tengas capturas, guardalas en docs/screenshots/ y descomentá estas líneas:

[Listado de movimientos](docs/screenshots/listado.png)
[Formulario de nuevo movimiento](docs/screenshots/formulario.png)
[Formulario de nuevo movimiento ERROR](docs/screenshots/formularioErr.png)
-->

## Funcionalidades

- Registro, inicio y cierre de sesión de usuarios.
- Alta, edición y borrado de movimientos (ingresos y gastos) con validación y mensajes de error en español.
- Cada usuario accede solo a sus propios movimientos.
- Listado con búsqueda por descripción y filtros por tipo y por categoría, sin recargar la página.
- Tarjetas de ingresos, gastos y balance que se recalculan según los filtros aplicados.
- Categorías compartidas (Comida, Transporte, Servicios, Ocio, Sueldo).

## Tecnologías

| Capa | Herramientas |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Base de datos | MySQL |
| Frontend | React, JavaScript (JSX), Blade |
| Estilos | Tailwind CSS 4 |
| Herramientas | Vite, Composer, npm, Git y GitHub |

## Requisitos

- PHP 8.2 o superior (con las extensiones `zip` y `pdo_mysql` activas)
- Composer
- Node.js 20 o superior y npm
- MySQL (por ejemplo, el que trae XAMPP)

## Instalación

1. Clonar el repositorio e instalar las dependencias:

   ```bash
   git clone https://github.com/Giuliano2620/gestor-gastos.git
   cd gestor-gastos
   composer install
   npm install
   ```

2. Crear el archivo de configuración y generar la clave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Crear una base de datos vacía llamada `gestor_gastos` (con cotejamiento `utf8mb4_unicode_ci`) y configurar estas variables en el archivo `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gestor_gastos
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Crear las tablas y cargar las categorías iniciales:

   ```bash
   php artisan migrate
   php artisan db:seed --class=CategorySeeder
   ```

5. Levantar el proyecto con dos terminales abiertas a la vez:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

6. Abrir [http://127.0.0.1:8000](http://127.0.0.1:8000), crear una cuenta y empezar a cargar movimientos.

## Estructura principal

```
app/
  Http/Controllers/
    Auth/                  Registro, login y logout
    TransactionController  CRUD de movimientos
  Models/                  User, Category y Transaction
database/migrations/       Tablas de usuarios, categorías y movimientos
lang/es/validation.php     Mensajes de validación en español
resources/
  js/components/           Componentes React (listado y tarjetas de resumen)
  views/                   Vistas Blade (layout, auth y movimientos)
routes/web.php             Rutas públicas y rutas protegidas
```

## Decisiones de diseño

- **React dentro de Blade.** Laravel genera las páginas y React se monta solo donde hace falta interactividad (el listado). Los datos viajan desde el servidor en un atributo `data-*` en formato JSON.
- **Propiedad de los datos.** Los movimientos se consultan siempre a través de la relación con el usuario logueado, y las acciones de editar y borrar verifican que el movimiento le pertenezca. Si no es así, la respuesta es 404, para no revelar que ese registro existe.
- **Dinero como `decimal`.** Los montos se guardan en columnas `decimal(10, 2)` para evitar los errores de redondeo de los números de coma flotante.
- **Contraseñas con hash.** Nunca se guardan en texto plano: Laravel las convierte con bcrypt antes de guardarlas.

## Próximos pasos

- Tests automáticos (por ejemplo, que un usuario no pueda editar movimientos ajenos).
- Paginación y resumen por mes.
- Categorías propias de cada usuario.

## Autor

Desarrollado por **Giuliano** — [@Giuliano2620](https://github.com/Giuliano2620).
