# 🎫 HelpDesk System - Gestión de Tickets IT

Sistema web de mesa de ayuda (Help Desk) diseñado para la gestión de incidencias técnicas en entornos empresariales. Este proyecto demuestra el manejo de **roles de usuario**, **seguridad de datos** y **flujos de trabajo (workflow)** aplicados a soporte técnico.

---

## 🚀 Características Principales

* **Sistema Multi-rol:** Diferenciación clara entre **Administradores** (Soporte) y **Usuarios** (Empleados).
* **Panel de Control (Dashboard):** * Los usuarios visualizan y gestionan solo sus propios tickets.
    * Los administradores tienen una vista global de todas las incidencias de la empresa.
* **Gestión de Estados:** Seguimiento del ciclo de vida de un ticket: `Abierto` -> `En Proceso` -> `Resuelto` -> `Cerrado`.
* **Sistema de Hilos (Chat):** Comunicación bidireccional entre el técnico y el usuario dentro de cada ticket.
* **Seguridad:** Implementación de `password_hash` para credenciales y protección de rutas mediante sesiones de PHP.

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP 8.x (Arquitectura modular con PDO).
* **Base de Datos:** MySQL (Relacional).
* **Frontend:** HTML5, CSS3 (Custom Styles) y Bootstrap 5 para un diseño responsive.
* **Iconografía:** FontAwesome 6.
* **Servidor Local:** XAMPP / Laragon.

---

## 📂 Estructura del Proyecto

```text
helpdesk-system/
├── dashboard/      # Paneles de control según rol
├── tickets/        # CRUD y lógica de incidencias
├── includes/       # Conexión DB, Autenticación y Header
├── css/            # Estilos personalizados
└── index.php       # Punto de entrada (Login)