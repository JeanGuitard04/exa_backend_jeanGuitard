-- Crear la base de datos
CREATE DATABASE todocamisetas;
USE todocamisetas;

-- Tabla de camisetas
CREATE TABLE IF NOT EXISTS camisetas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    club VARCHAR(255) NOT NULL,
    pais VARCHAR(100),
    tipo VARCHAR(100),
    color VARCHAR(100),
    precio INT NOT NULL, -- Precio en pesos chilenos (sin decimales)
    tallas JSON,
    detalle TEXT,
    codigo_producto VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_comercial VARCHAR(255) NOT NULL,
    rut VARCHAR(20) NOT NULL,
    direccion TEXT NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    contacto JSON,
    porcentaje_oferta INT DEFAULT 0, -- Porcentaje de oferta como entero (sin decimales)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Datos de ejemplo para camisetas (precios en pesos chilenos)
INSERT INTO camisetas (titulo, club, pais, tipo, color, precio, tallas, detalle, codigo_producto) VALUES
('Camiseta FC Barcelona 2023', 'FC Barcelona', 'España', 'Primera equipación', 'Azulgrana', 80990, '["S", "M", "L", "XL"]', 'Camiseta oficial temporada 2023/2024', 'FCB-2023-001'),
('Camiseta Real Madrid 2023', 'Real Madrid', 'España', 'Primera equipación', 'Blanco', 80990, '["S", "M", "L", "XL"]', 'Camiseta oficial temporada 2023/2024', 'RMA-2023-001'),
('Camiseta Colo-Colo 2023', 'Colo-Colo', 'Chile', 'Primera equipación', 'Blanco', 53990, '["S", "M", "L", "XL"]', 'Camiseta oficial temporada 2023', 'CC-2023-001'),
('Camiseta Universidad de Chile 2023', 'Universidad de Chile', 'Chile', 'Primera equipación', 'Azul', 53990, '["S", "M", "L", "XL"]', 'Camiseta oficial temporada 2023', 'UCH-2023-001'),
('Camiseta Manchester City 2023', 'Manchester City', 'Inglaterra', 'Primera equipación', 'Celeste', 80990, '["S", "M", "L", "XL"]', 'Camiseta oficial temporada 2023/2024', 'MCI-2023-001');

-- Datos de ejemplo para clientes (porcentajes como valores enteros)
INSERT INTO clientes (nombre_comercial, rut, direccion, categoria, contacto, porcentaje_oferta) VALUES
('Deportes Alonso', '76.123.456-7', 'Av. Principal 123, Santiago', 'Distribuidor', '{"nombre": "Juan Alonso", "email": "contacto@deportesalonso.cl", "telefono": "+56912345678"}', 15),
('Tienda Sporting', '77.987.654-3', 'Calle Comercio 456, Viña del Mar', 'Minorista', '{"nombre": "Ana Gómez", "email": "ventas@tiendaspoting.cl", "telefono": "+56998765432"}', 5),
('Cliente Particular', '12.345.678-9', 'Pasaje Los Robles 789, Concepción', 'Cliente Final', '{"nombre": "Pedro Soto", "email": "pedro.soto@email.com", "telefono": "+56945678912"}', 0);