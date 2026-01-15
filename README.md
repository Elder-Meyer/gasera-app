# Gasera App - Sistema de Gestión de Proveedores, Ingresos y Gastos

Sistema web desarrollado con **Laravel 12** + **Tailwind CSS** para la gestión de una empresa distribuidora de gas (gasera). Permite administrar proveedores, registrar ingresos y gastos, calcular utilidades por proveedor y filtrar por fechas.

**Características principales**
- CRUD de Proveedores, Ingresos y Gastos
- Vista de utilidades con resumen global, tabla por proveedor, filtros y detalles expandibles
- Autenticación de usuarios (login/register)
- Diseño responsivo

## Requisitos previos

Para ejecutar el proyecto localmente necesitas:

- **PHP** ≥ 8.2
- **Composer** (gestor de dependencias PHP)
- **Node.js** ≥ 18 + npm (para Tailwind y assets frontend)
- **MySQL** 8.0+ (puedes usar XAMPP, Laragon, MAMP, Docker, etc.)
- Git (para clonar el repositorio)

Recomendado: Usar **XAMPP** (Apache + MySQL + PHP) o **Laravel Herd** / **Valet** para un entorno local rápido.

## Instalación

Sigue estos pasos para levantar el proyecto en tu máquina:

1. **Clona el repositorio**
   ```bash
   git clone https://github.com/Elder-Meyer/gasera-app.git
   cd gasera-app  

2. **Instala dependencias PHP**
   ```bash
   composer install  

3. **Instala dependencias frontend**
   ```bash
   npm install  

4. **Copia el archivo de entorno**
   ```bash
   cp .env.example .env  

5. **Genera la clave de aplicación**
   ```bash
   php artisan key:generate  

6. **Configura la base de datos**  
   Abre .env y ajusta estas líneas según tu entorno (con XAMPP por defecto es así):
   ```bash
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gasera_db
   DB_USERNAME=root
   DB_PASSWORD=
- Crea la base de datos gasera_db en phpMyAdmin (o tu cliente MySQL)  

7. **Ejecuta migraciones + seeders (crea tablas y datos de prueba)**
   ```bash
   php artisan migrate --seed
(Si quieres borrar todo y empezar de cero ejecuta: php artisan migrate:fresh --seed)  

8. **Compila los assets frontend**
   ```bash
   npm run dev  

9. **Inicia el servidor**
   ```bash
   php artisan serve  
   
Accede en: http://127.0.0.1:8000 o http://localhost:8000
- Regístrate e inicia sesión para acceder (todas las rutas protegidas requieren autenticación)

## Uso basico
### Pantallas principales
- /utilities → Resumen de utilidades por proveedor + filtros + detalles expandibles
- /providers → CRUD de proveedores
- /incomes → CRUD de ingresos (con filtros por fecha y proveedor)
- /expenses → CRUD de gastos (con filtros por fecha y proveedor)

### Funcionalidades clave
- Filtros → En utilidades, ingresos y gastos puedes filtrar por rango de fechas y proveedor
- Detalles expandibles → En utilidades, haz clic en "Ver" para ver los movimientos individuales
- Toasts de feedback → Aparecen mensajes de éxito/error después de cada acción CRUD
- Responsive → Todo el sistema está optimizado para móvil y desktop