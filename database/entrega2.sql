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

-- Referencias geográficas del caso académico, no oficinas reales. No reemplaza coordenadas existentes.
UPDATE puntos_atencion SET latitud=3.44996, longitud=-76.55768, direccion='Referencia académica: Terrón Colorado' WHERE id_punto=1 AND (latitud IS NULL OR longitud IS NULL);
UPDATE puntos_atencion SET latitud=3.4916, longitud=-76.49852, direccion='Referencia académica: Los Guaduales' WHERE id_punto=2 AND (latitud IS NULL OR longitud IS NULL);
UPDATE puntos_atencion SET latitud=3.46506, longitud=-76.47879, direccion='Referencia académica: Alfonso López I' WHERE id_punto=3 AND (latitud IS NULL OR longitud IS NULL);
UPDATE puntos_atencion SET latitud=3.41878, longitud=-76.49734, direccion='Referencia académica: El Poblado I' WHERE id_punto=4 AND (latitud IS NULL OR longitud IS NULL);
UPDATE puntos_atencion SET latitud=3.41958, longitud=-76.48272, direccion='Referencia académica: Alfonso Bonilla Aragón' WHERE id_punto=5 AND (latitud IS NULL OR longitud IS NULL);
UPDATE puntos_atencion SET latitud=3.41591, longitud=-76.55335, direccion='Referencia académica: Siloé' WHERE id_punto=6 AND (latitud IS NULL OR longitud IS NULL);
UPDATE puntos_atencion SET latitud=3.41445, longitud=-76.46805, direccion='Referencia académica: Calimio Desepaz' WHERE id_punto=7 AND (latitud IS NULL OR longitud IS NULL);
UPDATE puntos_atencion SET latitud=3.39972, longitud=-76.5335, direccion='Referencia académica: Bosques del Limonar' WHERE id_punto=8 AND (latitud IS NULL OR longitud IS NULL);
