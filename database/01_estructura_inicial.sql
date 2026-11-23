
USE poligestion;

-- =========================================
-- TABLA: ROL
-- Almacena los roles de los usuarios
-- =========================================

CREATE TABLE rol (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo'
);

-- Insertar los roles iniciales del sistema

INSERT INTO rol (nombre, descripcion) VALUES
('Administrador', 'Gestiona y administra todo el sistema'),
('Cuidador', 'Gestiona reservas, pagos y novedades'),
('Presidente Club de Vóley', 'Registra recibos de alquiler de canchas de vóley'),
('Cliente', 'Consulta información y solicita reservas');


-- =========================================
-- TABLA: USUARIO
-- Almacena las cuentas de acceso al sistema
-- =========================================

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre_completo VARCHAR(150) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    estado ENUM('Activo', 'Inactivo', 'Bloqueado') DEFAULT 'Activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_usuario_rol
        FOREIGN KEY (id_rol)
        REFERENCES rol(id_rol)
);


-- =========================================
-- TABLA: CLIENTE
-- Almacena los datos de los clientes
-- =========================================

CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNIQUE,
    cedula VARCHAR(10) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(15),
    correo VARCHAR(120),
    direccion VARCHAR(200),
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_cliente_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE SET NULL
);


-- =========================================
-- TABLA: INSTALACION
-- Registra las instalaciones del polideportivo
-- =========================================

CREATE TABLE instalacion (
    id_instalacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL UNIQUE,
    tipo VARCHAR(60) NOT NULL,
    descripcion VARCHAR(255),
    largo DECIMAL(6,2),
    ancho DECIMAL(6,2),
    estado ENUM(
        'Disponible',
        'Fuera de servicio',
        'En mantenimiento'
    ) DEFAULT 'Disponible',
    es_reservable BOOLEAN DEFAULT TRUE,
    observaciones TEXT
);

-- Registrar las diez instalaciones

INSERT INTO instalacion
(nombre, tipo, descripcion, largo, ancho, es_reservable)
VALUES
('Cancha sintética de fútbol', 'Deportiva',
    'Cancha para fútbol', 40.44, 22.67, TRUE),

('Cancha de básquetbol 1', 'Deportiva',
    'Primera cancha de básquetbol', 42.00, 25.00, TRUE),

('Cancha de básquetbol 2', 'Deportiva',
    'Segunda cancha de básquetbol', 42.00, 25.00, TRUE),

('Cancha de vóley 1', 'Deportiva',
    'Primera cancha de vóley', 15.50, 8.50, TRUE),

('Cancha de vóley 2', 'Deportiva',
    'Segunda cancha de vóley', 15.50, 8.50, TRUE),

('Cancha multiuso', 'Deportiva',
    'Espacio para diferentes actividades deportivas', 21.60, 10.70, TRUE),

('Área infantil 1', 'Recreativa',
    'Primera área de juegos infantiles', 17.00, 9.00, FALSE),

('Área infantil 2', 'Recreativa',
    'Segunda área de juegos infantiles', NULL, NULL, FALSE),

('Áreas verdes', 'Recreativa',
    'Espacios verdes del polideportivo', NULL, NULL, FALSE),

('Batería sanitaria', 'Servicio',
    'Instalaciones sanitarias', NULL, NULL, FALSE);


-- =========================================
-- TABLA: TARIFA
-- Almacena los precios de las instalaciones
-- =========================================

CREATE TABLE tarifa (
    id_tarifa INT AUTO_INCREMENT PRIMARY KEY,
    id_instalacion INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    unidad_cobro VARCHAR(30) NOT NULL,
    descuento_porcentaje DECIMAL(5,2) DEFAULT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE DEFAULT NULL,
    estado ENUM('Activa', 'Inactiva') DEFAULT 'Activa',

    CONSTRAINT fk_tarifa_instalacion
        FOREIGN KEY (id_instalacion)
        REFERENCES instalacion(id_instalacion)
);


-- =========================================
-- TABLA: RESERVA
-- Gestiona las solicitudes de reservacion
-- =========================================

CREATE TABLE reserva (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_instalacion INT NOT NULL,
    id_tarifa INT NOT NULL,
    fecha_reserva DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    estado ENUM(
        'Pendiente',
        'Confirmada',
        'Rechazada',
        'Cancelada',
        'Finalizada'
    ) DEFAULT 'Pendiente',
    observaciones TEXT,
    fecha_solicitud DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_reserva_cliente
        FOREIGN KEY (id_cliente)
        REFERENCES cliente(id_cliente),

    CONSTRAINT fk_reserva_instalacion
        FOREIGN KEY (id_instalacion)
        REFERENCES instalacion(id_instalacion),

    CONSTRAINT fk_reserva_tarifa
        FOREIGN KEY (id_tarifa)
        REFERENCES tarifa(id_tarifa)
);


-- =========================================
-- TABLA: PAGO
-- Registra los pagos de las reservas
-- =========================================

CREATE TABLE pago (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL UNIQUE,
    monto DECIMAL(10,2) NOT NULL,
    metodo_pago ENUM('Efectivo') DEFAULT 'Efectivo',
    estado ENUM('Pendiente', 'Pagado') DEFAULT 'Pendiente',
    fecha_pago DATETIME DEFAULT NULL,
    registrado_por INT NOT NULL,

    CONSTRAINT fk_pago_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id_reserva),

    CONSTRAINT fk_pago_usuario
        FOREIGN KEY (registrado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: RECIBO
-- Almacena los recibos de pago generados
-- =========================================

CREATE TABLE recibo (
    id_recibo INT AUTO_INCREMENT PRIMARY KEY,
    id_pago INT NOT NULL UNIQUE,
    numero_recibo VARCHAR(30) NOT NULL UNIQUE,
    fecha_emision DATETIME DEFAULT CURRENT_TIMESTAMP,
    concepto VARCHAR(255) NOT NULL,
    monto DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_recibo_pago
        FOREIGN KEY (id_pago)
        REFERENCES pago(id_pago)
);


-- =========================================
-- TABLA: MOVIMIENTO_FINANCIERO
-- Registra ingresos y egresos del polideportivo
-- =========================================

CREATE TABLE movimiento_financiero (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_pago INT DEFAULT NULL,
    registrado_por INT NOT NULL,
    aprobado_por INT DEFAULT NULL,
    tipo ENUM('Ingreso', 'Egreso') NOT NULL,
    categoria VARCHAR(80) NOT NULL,
    concepto VARCHAR(255) NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_movimiento DATE NOT NULL,
    estado ENUM('Pendiente', 'Aprobado', 'Rechazado')
        DEFAULT 'Pendiente',
    observaciones TEXT,

    CONSTRAINT fk_movimiento_pago
        FOREIGN KEY (id_pago)
        REFERENCES pago(id_pago),

    CONSTRAINT fk_movimiento_registrador
        FOREIGN KEY (registrado_por)
        REFERENCES usuario(id_usuario),

    CONSTRAINT fk_movimiento_aprobador
        FOREIGN KEY (aprobado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: EVENTO_DEPORTIVO
-- Registra los eventos deportivos
-- =========================================

CREATE TABLE evento_deportivo (
    id_evento INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NOT NULL,
    lugar VARCHAR(120),
    responsable VARCHAR(120),
    estado ENUM('Programado', 'En curso', 'Finalizado', 'Cancelado')
        DEFAULT 'Programado',
    creado_por INT NOT NULL,

    CONSTRAINT fk_evento_usuario
        FOREIGN KEY (creado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: NOVEDAD
-- Registra novedades de las instalaciones
-- =========================================

CREATE TABLE novedad (
    id_novedad INT AUTO_INCREMENT PRIMARY KEY,
    id_instalacion INT NOT NULL,
    registrado_por INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_novedad DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Registrada', 'En seguimiento', 'Resuelta')
        DEFAULT 'Registrada',
    observaciones TEXT,

    CONSTRAINT fk_novedad_instalacion
        FOREIGN KEY (id_instalacion)
        REFERENCES instalacion(id_instalacion),

    CONSTRAINT fk_novedad_usuario
        FOREIGN KEY (registrado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: DOCUMENTO_RESPALDO
-- Registra documentos adjuntos al sistema
-- =========================================

CREATE TABLE documento_respaldo (
    id_documento INT AUTO_INCREMENT PRIMARY KEY,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo VARCHAR(500) NOT NULL,
    tipo_archivo VARCHAR(80),
    descripcion TEXT,
    fecha_carga DATETIME DEFAULT CURRENT_TIMESTAMP,
    cargado_por INT NOT NULL,

    CONSTRAINT fk_documento_usuario
        FOREIGN KEY (cargado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: DOCUMENTO_RELACION
-- Vincula documentos con diferentes registros
-- =========================================

CREATE TABLE documento_relacion (
    id_relacion INT AUTO_INCREMENT PRIMARY KEY,
    id_documento INT NOT NULL,
    tipo_entidad VARCHAR(50) NOT NULL,
    id_registro INT NOT NULL,

    CONSTRAINT fk_relacion_documento
        FOREIGN KEY (id_documento)
        REFERENCES documento_respaldo(id_documento)
);


-- =========================================
-- TABLA: INFORME_MENSUAL
-- Almacena los informes mensuales de gestión
-- =========================================

CREATE TABLE informe_mensual (
    id_informe INT AUTO_INCREMENT PRIMARY KEY,
    mes INT NOT NULL,
    anio INT NOT NULL,
    fecha_generacion DATETIME DEFAULT CURRENT_TIMESTAMP,

    resumen_ejecutivo TEXT,
    marco_general TEXT,
    avances_gestion TEXT,
    mantenimiento_infraestructura TEXT,
    impacto_social TEXT,
    dificultades_acciones TEXT,
    conclusiones TEXT,
    recomendaciones TEXT,

    total_ingresos DECIMAL(10,2) DEFAULT 0,
    total_egresos DECIMAL(10,2) DEFAULT 0,
    resultado_periodo DECIMAL(10,2) DEFAULT 0,

    estado ENUM('Borrador', 'Aprobado')
        DEFAULT 'Borrador',

    creado_por INT NOT NULL,

    CONSTRAINT uq_informe_periodo
        UNIQUE (mes, anio),

    CONSTRAINT fk_informe_usuario
        FOREIGN KEY (creado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: AVANCE_GESTION
-- Registra avances de la administración
-- =========================================

CREATE TABLE avance_gestion (
    id_avance INT AUTO_INCREMENT PRIMARY KEY,
    id_informe INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    area ENUM('Administrativa', 'Operativa', 'Deportiva')
        NOT NULL,
    fecha_avance DATE NOT NULL,
    registrado_por INT NOT NULL,

    CONSTRAINT fk_avance_informe
        FOREIGN KEY (id_informe)
        REFERENCES informe_mensual(id_informe),

    CONSTRAINT fk_avance_usuario
        FOREIGN KEY (registrado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: DIFICULTAD
-- Registra dificultades y acciones correctivas
-- =========================================

CREATE TABLE dificultad (
    id_dificultad INT AUTO_INCREMENT PRIMARY KEY,
    id_informe INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    accion_correctiva TEXT,
    estado ENUM('Pendiente', 'En proceso', 'Resuelta')
        DEFAULT 'Pendiente',
    fecha_registro DATE NOT NULL,
    registrado_por INT NOT NULL,

    CONSTRAINT fk_dificultad_informe
        FOREIGN KEY (id_informe)
        REFERENCES informe_mensual(id_informe),

    CONSTRAINT fk_dificultad_usuario
        FOREIGN KEY (registrado_por)
        REFERENCES usuario(id_usuario)
);


-- =========================================
-- TABLA: REGISTRO_ACTIVIDAD
-- Guarda el historial de acciones del sistema
-- =========================================

CREATE TABLE registro_actividad (
    id_actividad INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    accion VARCHAR(100) NOT NULL,
    modulo VARCHAR(80) NOT NULL,
    descripcion TEXT,
    tipo_entidad VARCHAR(50),
    id_registro INT,
    fecha_actividad DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_actividad_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
);
