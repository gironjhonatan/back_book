# 📚 Books API — Backend Symfony

API REST desarrollada con **Symfony 7**, **PHP 8.3**, y **MySQL 8.0**, que permite gestionar libros y reseñas.  
Incluye endpoints para listar libros, crear y administrar reseñas, validación de datos y manejo de errores.

---

## 🧩 1. Requisitos

- **PHP:** 8.3.14  
- **Composer**  
- **MySQL:** 8.0 o superior  
- **Symfony CLI** (recomendado)  
- **Node.js / npm** (si se integra con frontend)  

---

## ⚙️ 2. Instrucciones de instalación

### 1️⃣ Clonar el repositorio
```bash
git clone git remote add origin https://github.com/gironjhonatan/back_book.git
cd back_book
composer install

#### Creación y migración de la base de datos
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

#### Cargar datos de ejemplo
php bin/console doctrine:fixtures:load

### 2️⃣ Configurar variables de entorno
cp .env.example .env

### 3️⃣ Iniciar el servidor de desarrollo
symfony serve
