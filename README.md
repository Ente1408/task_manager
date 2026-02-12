# Task Manager – Proyecto Inicial

Este es un proyecto en desarrollo para la **gestión de tareas**, pensado para ofrecer una herramienta moderna y flexible construida con **Laravel** y **Vue.js**.

Actualmente, el proyecto se encuentra en una **fase inicial** y aún no está listo para uso en producción. El objetivo de este repositorio es sentar las bases de la arquitectura, dependencias y estructura iniciales sobre las que se implementarán los módulos principales.

Repositorio: https://github.com/Ente1408/task_manager

---

## 🚧 Estado del Proyecto

> **Fase actual:** Configuración inicial del proyecto  
> **Avance:** Instalación de Laravel, setup de dependencias y estructura base  
> **Pendiente:** Desarrollo de funcionalidades (crear tareas, asignaciones, estados, paneles, etc.)

Este repositorio se irá actualizando progresivamente con:
- Módulo de autenticación  
- Gestión de tareas  
- Gestión de proyectos  
- Tableros tipo Kanban  
- API REST  
- Integración con Vue.js  
- Sistema de roles y permisos  

---

## 📦 Tecnologías principales

- **PHP 8.2+**
- **Laravel 12**
- **Composer**
- **Node.js 18+**
- **NPM / PNPM / Yarn**
- **Vue 3 + Vite**
- **MySQL / PostgreSQL** (a elección)

---

## 🛠️ Instalación

Sigue los pasos para clonar e iniciar el proyecto en tu entorno local:

### 1️⃣ Clonar el repositorio
```bash
git clone https://github.com/Ente1408/task_manager.git
2️⃣ Entrar al directorio
cd task_manager
3️⃣ Instalar dependencias de PHP
composer install
4️⃣ Instalar dependencias de JavaScript
npm install
5️⃣ Configurar variables de entorno
Copia el archivo .env.example:

cp .env.example .env
Genera la key del proyecto:

php artisan key:generate
6️⃣ Configurar la base de datos
En el archivo .env, configura:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
Luego ejecuta las migraciones:

php artisan migrate
▶️ Ejecutar el proyecto
Backend (Laravel)
php artisan serve
Frontend (Vite + Vue)
npm run dev
La aplicación estará disponible en:

API Backend: http://localhost:8000

Frontend: http://localhost:5173

🗂️ Estructura prevista del proyecto
A medida que se avance, el proyecto incluirá:

/app
    /Models
    /Http/Controllers/Api
/resources
    /js
        /components
        /pages
/routes
    api.php
    web.php
✨ Objetivos del proyecto
El Task Manager busca incluir:

Crear, editar y eliminar tareas

Asignar responsables

Estados personalizados

Prioridades

Tablero Kanban

Comentarios y adjuntos

Notificaciones

API REST para integraciones

🤝 Contribuciones
Por ahora el proyecto está en desarrollo personal, pero en el futuro se abrirán issues y PRs para colaboración.

📌 Nota final
Este proyecto está en construcción y aún no es funcional.
Iré actualizando el repositorio conforme avance en los módulos principales.

Si deseas sugerir ideas o mejoras, ¡es bienvenido!