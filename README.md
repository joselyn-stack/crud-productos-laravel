# Sistema de Gestión de Productos con Autenticación

Aplicación web desarrollada con Laravel 12 y PHP 8.2 que implementa un módulo completo de gestión de productos (CRUD) con autenticación de usuarios mediante Laravel Breeze.

## Características del Sistema

- **Autenticación:** Registro, inicio de sesión y cierre de sesión con Laravel Breeze.
- **CRUD de Productos:** Crear, listar, editar y eliminar productos.
- **Seguridad:** Rutas protegidas con middleware `auth`.
- **Validación:** Validación de formularios en el servidor.
- **Mensajes:** Mensajes de éxito y error en cada operación.

## Tecnologías

- PHP 8.2.31
- Laravel 12
- SQLite
- Laravel Breeze
- Node.js v24.18.0
- npm 11.16.0
- Composer 2.10.1

## Requisitos previos

- PHP 8.2 o superior
- Composer 2.10 o superior
- Node.js v24 o superior

## Instalación

1. Instalar dependencias PHP

    composer install

2. Instalar dependencias JavaScript

    npm install

3. Copiar archivo de configuración

    cp .env.example .env

4. Generar clave de la aplicación

    php artisan key:generate

5. Ejecutar migraciones

    php artisan migrate

## Ejecución

Iniciar el servidor:

    php artisan serve

Compilar assets:

    npm run dev

Abrir en el navegador: http://127.0.0.1:8000

## Funcionalidades

- Registro e inicio de sesión de usuarios
- Listar productos
- Crear productos con validación
- Editar productos
- Eliminar productos
- Mensajes de éxito y error