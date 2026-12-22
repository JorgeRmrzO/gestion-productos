IF DB_ID(N'InventarioExamen') IS NULL
    CREATE DATABASE InventarioExamen;
GO

USE InventarioExamen;
GO

IF OBJECT_ID(N'dbo.Productos', N'U') IS NULL
CREATE TABLE dbo.Productos (
    Id INT IDENTITY(1,1) PRIMARY KEY,
    Nombre NVARCHAR(100) NOT NULL,
    Descripcion NVARCHAR(255) NULL,
    Precio DECIMAL(10,2) NOT NULL CHECK (Precio >= 0),
    Stock INT NOT NULL DEFAULT 0 CHECK (Stock >= 0),
    FechaRegistro DATETIME DEFAULT GETDATE()
);
GO

IF NOT EXISTS (SELECT 1 FROM dbo.Productos)
INSERT INTO dbo.Productos (Nombre, Descripcion, Precio, Stock) VALUES
(N'Balón de fútbol', N'Talla 5', 399.90, 25),
(N'Tenis para correr', N'Para running', 1499.00, 12),
(N'Raqueta de tenis', N'Marco de grafito', 1899.50, 8),
(N'Mochila deportiva', N'Capacidad de 30 litros', 649.00, 20),
(N'Botella térmica', NULL, 249.00, 40);
GO
