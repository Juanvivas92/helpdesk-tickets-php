# Helpdesk y Sistema de Tickets Remoto (PHP 8 + MySQL)

Sistema web modular para gestión de incidencias y soporte remoto, con portal público para crear y consultar tickets mediante código único (`TCK-XXXXX`) y panel de agente con prioridades, estados y respuestas rápidas.

🔗 **Demo en vivo (Portal Cliente):** https://juanvivas92.rf.gd/tickets/  
🛠️ **Panel de Agente:** https://juanvivas92.rf.gd/tickets/login.php (incluye botón de **Acceso Demo con 1 Clic**)

## Funcionalidades principales
- **Portal público:** Creación de tickets con generación automática de código único y consulta de estado/respuesta sin registro previo.
- **Panel de operador:** Métricas de tickets abiertos, en proceso y resueltos, filtros por código/solicitante/asunto, estado y prioridad (*Baja, Media, Alta, Urgente*).
- **Respuestas rápidas:** Plantillas predefinidas insertables con un clic para agilizar la atención de soporte.
- **Seguridad y arquitectura:** Conexión con PDO y consultas preparadas, protección XSS y separación modular.

## Stack tecnológico
- **Backend:** PHP 8+ con PDO
- **Base de datos:** MySQL
- **Frontend:** HTML5, Bootstrap 5, JavaScript
- **Despliegue:** GitHub + InfinityFree
