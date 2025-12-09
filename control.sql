CREATE TABLE IF NOT EXISTS usuarios (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
    );


INSERT INTO usuarios (email, password)
VALUES ('admin@control.es', '$2y$10$p9ka.rvzgkV4OPtP7RbGk.5RFpe0OeMM/gZ/zaRcPGvZb9h4eF2TO');





CREATE TABLE empleados (
                           id INT AUTO_INCREMENT PRIMARY KEY,
                           nombre_completo VARCHAR(150) NOT NULL,
                           pin CHAR(4) NOT NULL,
                           dni VARCHAR(20) NOT NULL UNIQUE,
                           activo BOOLEAN NOT NULL DEFAULT 1
);

INSERT INTO empleados (nombre_completo, pin, dni, activo)
VALUES
    ('Juan Pérez López', '1234', '12345678A', 1),
    ('María Gómez Ruiz', '4321', '87654321B', 0);




CREATE TABLE IF NOT EXISTS fichajes (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        empleado_id INT NOT NULL,
                                        nombre_completo VARCHAR(150) NOT NULL,
    dni VARCHAR(20) NOT NULL,
    fecha DATE NOT NULL,
    entrada DATETIME NOT NULL,
    salida DATETIME NULL,
    total_horas DECIMAL(5,2) NULL,
    estado ENUM('en curso','cerrado') NOT NULL DEFAULT 'en curso',
    INDEX (empleado_id),
    CONSTRAINT fk_fichajes_empleado
    FOREIGN KEY (empleado_id) REFERENCES empleados(id)
    ON DELETE CASCADE
    );


ALTER TABLE usuarios ADD COLUMN rol ENUM('admin', 'user') NOT NULL DEFAULT 'user';
UPDATE usuarios SET rol = 'admin' WHERE email = 'admin@control.es';




ALTER TABLE fichajes
    ADD COLUMN observacion ENUM(
    'IT (baja médica)',
    'Vacaciones',
    'Olvido de fichaje',
    'Error en fichaje',
    'Anulado / no computable'
  ) NOT NULL DEFAULT 'Error en fichaje';

ALTER TABLE fichajes
    MODIFY COLUMN observacion ENUM(
    'IT (baja médica)',
    'Vacaciones',
    'Olvido de fichaje',
    'Error en fichaje',
    'Anulado / no computable'
    ) NULL DEFAULT NULL;



ALTER TABLE fichajes
    MODIFY COLUMN observacion ENUM(
    'IT (baja médica)',
    'Vacaciones',
    'Olvido de fichaje',
    'Error en fichaje',
    'Anulado / no computable',
    'Festivo'
    ) NULL DEFAULT NULL;

ALTER TABLE fichajes
    MODIFY COLUMN entrada DATETIME NULL DEFAULT NULL,
    MODIFY COLUMN salida  DATETIME NULL DEFAULT NULL;





