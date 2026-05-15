# CRUD Personas

Aplicación CRUD desarrollada en PHP con MySQL, Bootstrap 5 y jQuery AJAX para la gestión de personas.

## Tecnologías

- **Backend:** PHP 8+ (PDO)
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, jQuery 3.7
- **Base de datos:** MySQL 8
- **Estilo:** Bootstrap Icons, Tabla responsive con modales y toasts

## Funcionalidades

- Listado de personas con tabla responsive
- Crear nuevo registro (modal)
- Editar registro existente (modal con datos precargados vía AJAX)
- Eliminar registro con confirmación
- Validación de campos obligatorios y formato de correo
- Notificaciones toast para feedback de operaciones
- CRUD completo via API REST con jQuery AJAX

## Base de datos

Ejecutar el archivo `schema.sql` para crear la base de datos y la tabla:

```sql
CREATE TABLE IF NOT EXISTS personas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    pais VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Instalación

1. Clonar el repositorio:
   ```bash
   git clone <repo-url>
   cd crud
   ```

2. Importar la base de datos:
   ```bash
   mysql -u root -p < schema.sql
   ```

3. Configurar la conexión en `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'pruba_tecnica');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. Iniciar el servidor (PHP built-in o Laragon/XAMPP):
   ```bash
   php -S localhost:8000
   ```

5. Abrir en el navegador: `http://localhost:8000`

## Estructura del proyecto

```
crud/
├── index.php              # Vista principal con listado y modales
├── schema.sql             # Esquema de base de datos
├── config/
│   └── database.php       # Conexión PDO a MySQL
├── api/
│   ├── list.php           # GET  - Listar registros
│   ├── get.php            # GET  - Obtener un registro
│   ├── create.php         # POST - Crear registro
│   ├── update.php         # POST - Actualizar registro
│   └── delete.php         # POST - Eliminar registro
├── assets/
│   └── style.css          # Estilos personalizados
│   └── script.js          # Codigo JQuery
└── README.md              # Documentación
```

## API Endpoints

| Método | Endpoint       | Descripción                |
|--------|----------------|----------------------------|
| GET    | `api/list.php` | Lista todos los registros  |
| GET    | `api/get.php`  | Obtiene un registro por ID |
| POST   | `api/create.php` | Crea un nuevo registro    |
| PUT   | `api/update.php` | Actualiza un registro     |
| DELETE   | `api/delete.php` | Elimina un registro       |

## Autor

Desarrollado como prueba técnica.
