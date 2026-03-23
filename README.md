# API de Libros 📚

API REST desarrollada en PHP puro que permite realizar operaciones CRUD sobre una base de datos de libros.

## 🚀 Tecnologías utilizadas
- PHP
- MySQL (XAMPP)
- Thunder Client (VS Code)

## 📂 Estructura del proyecto
- db.php → conexión a la base de datos
- index.php → lógica de la API

## ⚙️ Configuración

1. Clonar el repositorio
2. Crear la base de datos:

```sql
CREATE DATABASE api_libros;

USE api_libros;

CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    autor VARCHAR(255),
    anio INT
);
