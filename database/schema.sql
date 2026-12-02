SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS `roles` (
  `id_rol` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_rol`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `puntos_atencion` (
  `id_punto` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comuna` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `estado` enum('activo','inactivo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  PRIMARY KEY (`id_punto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int unsigned NOT NULL AUTO_INCREMENT,
  `id_rol` tinyint unsigned NOT NULL,
  `nombres` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usuario` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('activo','inactivo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `fecha_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `usuario` (`usuario`),
  UNIQUE KEY `correo` (`correo`),
  KEY `fk_usuarios_roles` (`id_rol`),
  CONSTRAINT `fk_usuarios_roles` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `solicitudes` (
  `id_solicitud` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_usuario` int unsigned NOT NULL,
  `id_punto` int unsigned NOT NULL,
  `nombres` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `celular` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barrio` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comuna` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `corregimiento` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitud` decimal(10,7) NOT NULL,
  `longitud` decimal(10,7) NOT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('registrada','en_revision','asignada','finalizada','cancelada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registrada',
  PRIMARY KEY (`id_solicitud`),
  KEY `fk_solicitudes_usuario` (`id_usuario`),
  KEY `fk_solicitudes_punto` (`id_punto`),
  KEY `idx_solicitudes_fecha` (`fecha_registro`),
  KEY `idx_solicitudes_barrio` (`barrio`),
  KEY `idx_solicitudes_nombre` (`apellidos`,`nombres`),
  CONSTRAINT `fk_solicitudes_punto` FOREIGN KEY (`id_punto`) REFERENCES `puntos_atencion` (`id_punto`),
  CONSTRAINT `fk_solicitudes_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `bitacora` (
  `id_bitacora` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_usuario` int unsigned NOT NULL,
  `id_solicitud` bigint unsigned DEFAULT NULL,
  `accion` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_evento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_bitacora`),
  KEY `fk_bitacora_usuario` (`id_usuario`),
  KEY `fk_bitacora_solicitud` (`id_solicitud`),
  KEY `idx_bitacora_fecha` (`fecha_evento`),
  CONSTRAINT `fk_bitacora_solicitud` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitudes` (`id_solicitud`) ON DELETE SET NULL,
  CONSTRAINT `fk_bitacora_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `roles` (`id_rol`, `nombre`, `descripcion`) VALUES
	(1, 'administrador', 'Administra usuarios y consulta los módulos'),
	(2, 'ventanilla', 'Registra y consulta solicitudes'),
	(3, 'encuestador', 'Perfil operativo previsto para la siguiente etapa'),
	(4, 'calidad', 'Consulta registros para procesos de revisión'),
	(5, 'enrutador', 'Consulta la bitácora diaria de solicitudes');
INSERT IGNORE INTO `puntos_atencion` (`id_punto`, `nombre`, `comuna`, `direccion`, `latitud`, `longitud`, `estado`) VALUES
	(1, 'Punto de atención - Comuna 1', 'Comuna 1', NULL, NULL, NULL, 'activo'),
	(2, 'Punto de atención - Comuna 6', 'Comuna 6', NULL, NULL, NULL, 'activo'),
	(3, 'Punto de atención - Comuna 7', 'Comuna 7', NULL, NULL, NULL, 'activo'),
	(4, 'Punto de atención - Comuna 13', 'Comuna 13', NULL, NULL, NULL, 'activo'),
	(5, 'Punto de atención - Comuna 14', 'Comuna 14', NULL, NULL, NULL, 'activo'),
	(6, 'Punto de atención - Comuna 20', 'Comuna 20', NULL, NULL, NULL, 'activo'),
	(7, 'Punto de atención - Comuna 21', 'Comuna 21', NULL, NULL, NULL, 'activo'),
	(8, 'Oficina principal - Comuna 17', 'Comuna 17', NULL, NULL, NULL, 'activo');
