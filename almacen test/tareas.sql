-- Crear la base de datos
CREATE DATABASE almacen;
GO

USE almacen;
GO

-- Crear tabla de usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY IDENTITY,
    nombre NVARCHAR(100) NOT NULL,
    rol NVARCHAR(50) NOT NULL -- 'administrador', 'empleado', etc.
);

-- Crear tabla de tareas
CREATE TABLE tareas (
    id INT PRIMARY KEY IDENTITY,
    descripcion NVARCHAR(255) NOT NULL,
    asignada_a INT FOREIGN KEY REFERENCES usuarios(id),
    fecha_asignacion DATETIME DEFAULT GETDATE()
);

-- Crear un rol para el administrador
CREATE ROLE rol_administrador;

-- Asignar permisos: solo el administrador puede insertar tareas
GRANT INSERT ON tareas TO rol_administrador;

-- Ejemplo: agregar un usuario administrador
INSERT INTO usuarios (nombre, rol) VALUES ('Admin Almacen', 'administrador');

-- Nota: Asigna el usuario administrador al rol_administrador en SQL Server Management Studio o con:
-- EXEC sp_addrolemember 'rol_administrador', 'nombre_usuario_sql_server';