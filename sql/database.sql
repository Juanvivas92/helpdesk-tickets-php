CREATE TABLE IF NOT EXISTS `agents` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tickets` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(24) NOT NULL UNIQUE,
  `requester_name` VARCHAR(120) NOT NULL,
  `requester_email` VARCHAR(120) NOT NULL,
  `category` VARCHAR(60) NOT NULL DEFAULT 'Soporte General',
  `priority` ENUM('Baja', 'Media', 'Alta', 'Urgente') NOT NULL DEFAULT 'Media',
  `status` ENUM('Abierto', 'En proceso', 'Resuelto', 'Cerrado') NOT NULL DEFAULT 'Abierto',
  `subject` VARCHAR(160) NOT NULL,
  `description` TEXT NOT NULL,
  `agent_reply` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `canned_responses` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(100) NOT NULL,
  `body` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `agents` (`name`, `email`, `password_hash`) VALUES
('Agente Demo', 'agente@ops-portfolio.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO `canned_responses` (`title`, `body`) VALUES
('Recepción de solicitud', 'Hola, hemos recibido tu ticket y nuestro equipo remoto ya está revisando el caso. Te actualizaremos en breve.'),
('Solicitud de captura o detalle', 'Hola, para avanzar más rápido con tu incidencia, por favor compártenos una captura de pantalla o el paso exacto donde ocurre el problema.'),
('Caso resuelto', 'Hola, hemos aplicado la solución correspondiente y marcado el ticket como resuelto. Avísanos si todo funciona correctamente.');

INSERT INTO `tickets` (`code`, `requester_name`, `requester_email`, `category`, `priority`, `status`, `subject`, `description`, `agent_reply`) VALUES
('TCK-10421', 'Laura Castellanos', 'laura@comercio.example', 'Acceso / Cuenta', 'Alta', 'Abierto', 'No puedo entrar al panel de reportes', 'Al ingresar mi correo y clave aparece un aviso de sesión expirada desde esta mañana.', NULL),
('TCK-10422', 'Diego Rondón', 'diego@servicios.example', 'Facturación / Pagos', 'Media', 'En proceso', 'Ajuste de concepto en comprobante', 'Solicito corregir la descripción de un servicio en el comprobante emitido ayer.', 'Estamos verificando el registro con administración para emitir la corrección hoy.'),
('TCK-10423', 'Sofía Márquez', 'sofia@agencia.example', 'Soporte General', 'Baja', 'Resuelto', 'Configuración de firma de correo', 'Necesito ayuda para dejar uniforme la firma del equipo de soporte.', 'Se configuró la plantilla estándar y se verificó su envío.');