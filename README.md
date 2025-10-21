🛍️ Sistema de Ventas para Tienda de Ropa Femenina

Este proyecto es un sistema web de ventas diseñado para tiendas de ropa femenina, enfocado en la gestión de productos, control de ventas y administración de usuarios.
Ha sido desarrollado con PHP, MySQL y HTML/CSS, y está optimizado para funcionar en entornos locales como XAMPP.

🎯 Características principales

✅ Gestión de productos (registro, edición y eliminación)

✅ Registro y control de ventas

✅ Administración de usuarios con diferentes roles

✅ Reportes básicos de ventas

✅ Interfaz moderna, intuitiva y responsive

✅ Moneda oficial: Bolivianos (Bs.)


👤 Usuario administrador

Usuario: admin

Contraseña: (almacenada de forma segura en la base de datos)


> Puedes modificar estos datos directamente desde la tabla usuarios tras instalar el sistema.



📁 Estructura recomendada del proyecto

/config → Configuración general y conexión a la base de datos

/public → Archivos públicos (login, panel principal, productos, ventas, usuarios)

/src → Lógica del sistema (controladores, clases y validaciones)

/assets → Archivos estáticos (imágenes, hojas de estilo CSS, scripts JS)


🛠️ Requisitos del sistema

XAMPP o similar con PHP 7.4+

MySQL / MariaDB

Navegador moderno (recomendado: Chrome o Firefox)


📦 Instalación paso a paso

1. Clona o descarga este repositorio dentro de la carpeta htdocs de XAMPP.


2. Inicia Apache y MySQL desde el panel de XAMPP.


3. Importa el archivo database.sql en phpMyAdmin o mediante línea de comandos.


4. Configura el archivo /config/db.php con tus datos locales (por defecto, usuario root sin contraseña en localhost).


5. Accede desde tu navegador a:

http://localhost/sistemakioskoventas/public/login.php


6. Inicia sesión con el usuario administrador.



🖥️ Tecnologías usadas

PHP → Lógica del servidor (backend)

MySQL → Base de datos

HTML5 / CSS3 → Estructura y diseño

Bootstrap → Estilo responsive

JavaScript → Interactividad básica


📝 Notas adicionales

Este proyecto puede ampliarse con nuevas funciones como control de stock, reportes avanzados o integración con redes sociales.

Ideal para tiendas pequeñas y medianas que deseen digitalizar sus ventas y simplificar su gestión.



---

🔧 Desarrollado por: Lua Katiuska Taboada Rojas y Cleidy Fabiana Aguirre Guardia