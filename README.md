# 📚 Biblioteca OOP en PHP (CLI)

Proyecto de ejemplo para **gestión de libros** aplicando **POO**:
- Encapsulación (propiedades privadas y métodos de acceso)
- Herencia (`Book` extiende `Item`)
- Abstracción (`Item` como base de materiales)
- Polimorfismo (repositorios a través de `RepositoryInterface`)

## 🚀 Funcionalidades
- **CRUD de libros** (agregar, editar, eliminar, listar)
- **Búsqueda** por **título**, **autor** o **categoría**
- **Préstamos y devoluciones** (actualiza stock disponible)
- Entidades: **Author**, **Category**, **User**, **Book**, **Loan**
- Repos in-memory para simplicidad (sin BD)

## 🧱 Estructura
Ver carpeta `src/` (Entities, Repositories, Services). La demo se ejecuta en `public/index.php`.

## ▶️ Cómo ejecutar
Requisitos: PHP 8+
```bash
php public/index.php
