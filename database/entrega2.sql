-- Migración aditiva: no elimina registros existentes.
CREATE TABLE IF NOT EXISTS rutas (
 id_ruta BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_encuestador INT UNSIGNED NOT NULL,
 id_enrutador INT UNSIGNED NOT NULL,
 id_punto INT UNSIGNED NOT NULL,
 fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 fecha_entrega DATE NOT NULL,
 entregada_en DATETIME NULL,
 id_ventanilla INT UNSIGNED NULL,
 UNIQUE KEY uq_encuestador_fecha(id_encuestador,fecha_entrega),
 FOREIGN KEY(id_encuestador) REFERENCES usuarios(id_usuario),
 FOREIGN KEY(id_enrutador) REFERENCES usuarios(id_usuario),
 FOREIGN KEY(id_punto) REFERENCES puntos_atencion(id_punto),
 FOREIGN KEY(id_ventanilla) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS ruta_solicitudes (
 id_ruta BIGINT UNSIGNED NOT NULL,
 id_solicitud BIGINT UNSIGNED NOT NULL,
 orden TINYINT UNSIGNED NOT NULL CHECK (orden BETWEEN 1 AND 20),
 PRIMARY KEY(id_ruta,id_solicitud),
 UNIQUE KEY uq_solicitud(id_solicitud),
 UNIQUE KEY uq_orden(id_ruta,orden),
 FOREIGN KEY(id_ruta) REFERENCES rutas(id_ruta),
 FOREIGN KEY(id_solicitud) REFERENCES solicitudes(id_solicitud)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
