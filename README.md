# 📘 Documentación Técnica — No Más Bullying
> **Materia:** Implementación de Aplicaciones Web
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** No Más Bullying — Plataforma de prevención del acoso escolar
* **Institución:** `Centro de Bachillerato Tecnologico industrial y de servicios NO. 49`
* **Equipo de Desarrollo / Autores:**
  * `Ascencio Cruz Jimena - Rol: Manager/ Q/A Tester`
  * `Hernandez Ramirez Ramses - Rol: UI Designer`
  * `Zuñiga Muñiz Juan Fernando - Rol: Backend`
* **Grupo y Turno:** `5sE`
* **Profesor(a):** `Dunia Luna Martínez`
* **Enlace al Repositorio en GitHub:** `[COMPLETAR AQUÍ: https://github.com/TU-USUARIO/no-mas-bullying]`
* **Enlace al Sitio Web Publicado:** `[COMPLETAR AQUÍ: https://TU-SITIO.infinityfreeapp.com]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
No Más Bullying es un sitio web educativo para prevenir el acoso escolar y digital. Tiene cuatro secciones (Inicio, Biografía, Contacto y Correo). Los visitantes pueden enviar mensajes o reportes de forma anónima, suscribirse con su correo y responder una encuesta de Sí/No. Todo se guarda en una base de datos MySQL protegida con consultas preparadas y sanitización de salida.

### 2.2 Problema que resuelve
* Ofrece un canal digital seguro y anónimo para reportar situaciones de convivencia.
* Difunde información y recursos de apoyo para estudiantes, familias y docentes.

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:** Para informarse, pedir ayuda y enviar mensajes.
2. **Docentes y orientadores:** Para revisar las inquietudes recibidas en la tabla `mensajes`.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

| Capa / Herramienta | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript | Estándar actual | Estructura, diseño responsivo y validación en el navegador |
| **Backend** | PHP | 8.x | Procesa formularios, valida y habla con la base de datos |
| **Base de Datos** | MySQL / MariaDB | 5.7+ / 10.x | Guarda mensajes, suscriptores y respuestas de la encuesta |
| **Servidor Local** | XAMPP (Apache + MySQL) | 8.x | Probar el sitio en `localhost` |
| **Hosting Remoto** | InfinityFree | Plan gratuito | Publicar el sitio en Internet |
| **Gestión BD Remota** | phpMyAdmin (de InfinityFree) | Incluido | Importar `schema.sql` y revisar las tablas |
| **Transferencia FTP** | FileZilla Client | 3.x | Subir los archivos a `htdocs` |
| **Control de Versiones** | Git + GitHub | Git 2.x | Historial de cambios y respaldo del código |
| **Editor de Código** | Visual Studio Code | Última estable | Escribir y editar el código |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
no_mas_bullying/
├── css/
│   └── estilos.css           # Estilos visuales y diseño responsivo
├── js/
│   └── validaciones.js       # Validaciones y contador de caracteres (navegador)
├── img/                      # Recursos gráficos optimizados
│   ├── logo.png
│   └── banner.webp
├── includes/
│   ├── init.php              # Sesión, funciones e(), token CSRF
│   ├── header.php            # Cabecera y menú de navegación
│   └── footer.php            # Pie de página y carga de JS
├── db.php                    # Conexión PDO (credenciales de producción)
├── db.local.php              # Credenciales de XAMPP (NO se sube ni va a GitHub)
├── index.php                 # Inicio, pasos, encuesta Sí/No y resultados
├── biografia.php             # Biografía del proyecto y del autor
├── contacto.php              # Formulario de reporte/contacto
├── correo.php                # Suscripción por correo
├── schema.sql                # Script de creación de tablas para phpMyAdmin
├── .gitignore                # Excluye db.local.php del repositorio
└── README.md                 # Documentación técnica oficial
```

### Descripción de Archivos Clave:
* **`index.php`**: Página principal. Muestra el diseño, los tres pasos y la encuesta booleana. Guarda la respuesta (1 = Sí, 0 = No) y lee los resultados desde la base de datos.
* **`db.php`**: Define la función `conectar()` que abre la conexión PDO con las credenciales de InfinityFree. Si existe `db.local.php` (solo en XAMPP), usa esas credenciales.
* **`contacto.php`**: Formulario de reporte. Valida en servidor, guarda con consulta preparada en `mensajes` y muestra confirmación o errores.
* **`correo.php`**: Registra correos en `suscriptores`, valida el formato y avisa si el correo ya existe.
* **`schema.sql`**: Crea las tablas `mensajes`, `suscriptores` y `encuestas`.

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone https://github.com/TU-USUARIO/no-mas-bullying.git
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear una base de datos llamada `no_mas_bullying` (cotejamiento `utf8mb4_general_ci`).
   * Pestaña **Importar** → elegir `schema.sql` → **Importar**.
4. **Crear `db.local.php`** en la raíz del proyecto (no viene en GitHub):
   ```php
   <?php
   return [
       'host'     => 'localhost',
       'dbname'   => 'no_mas_bullying',
       'user'     => 'root',
       'password' => '',
   ];
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/no-mas-bullying/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ crear base ⟶ Abrir phpMyAdmin ⟶ pestaña Importar ⟶ subir `schema.sql`.
2. **Actualizar `db.php` para Producción** con los datos del panel:
   ```php
   'host'     => 'sqlXXX.infinityfree.com',
   'dbname'   => 'if0_XXXXXXXX_nomasbullying',
   'user'     => 'if0_XXXXXXXX',
   'password' => 'CLAVE_ASIGNADA',
   ```
3. **Subir por FTP en FileZilla:**
   * Servidor `ftpupload.net`, usuario del panel, contraseña de la cuenta, puerto 21.
   * Transferir todos los archivos **dentro de la carpeta `htdocs`**, excepto `db.local.php`, `.git` y `README.md` (opcional).
   * Confirmar que el archivo inicial sea `index.php` (en minúsculas).
4. **Verificar:** Abrir el dominio público, probar los formularios y revisar los registros en phpMyAdmin.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de las tablas

**`mensajes`**

| Campo | Tipo | Llave | Descripción |
| :--- | :--- | :--- | :--- |
| `id` | `INT` | Primary Key | Autoincremental |
| `nombre` | `VARCHAR(60)` | NOT NULL | Nombre (o "Anónimo") |
| `correo` | `VARCHAR(120)` | NULL | Correo opcional |
| `mensaje` | `VARCHAR(500)` | NOT NULL | Texto ingresado por el usuario |
| `fecha` | `TIMESTAMP` | DEFAULT | Registro automático |

**`suscriptores`**: `id` (PK, autoincremental), `correo` (UNIQUE), `fecha`.
**`encuestas`**: `id` (PK, autoincremental), `respuesta` (`TINYINT(1)`: 1 = Sí, 0 = No), `fecha`.

### 7.2 Medidas de Seguridad
1. **Consultas preparadas PDO:** todas las consultas con datos del usuario usan `prepare()` y `execute()`. No hay variables concatenadas en el SQL.
2. **Sanitización XSS:** todo texto que se imprime pasa por `htmlspecialchars()` (función `e()`).
3. **Validación de doble capa:** HTML5 en el navegador (`required`, `type="email"`, `maxlength`) y PHP en el servidor (`filter_input()`, `filter_var()`, `preg_match()`).
4. **Token CSRF** en cada formulario y **campo trampa (honeypot)** contra bots.
5. **Errores controlados:** los fallos de la base de datos se guardan en el log y el visitante ve un mensaje amigable.
6. **Contraseñas:** el sitio no tiene inicio de sesión ni guarda contraseñas. Si se agregara, se usaría `password_hash()`.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas funcionales:** envío correcto de cada formulario, bloqueo de campos vacíos, rechazo de correos inválidos, correo duplicado, mensaje de confirmación y verificación del registro en phpMyAdmin.
* **Pruebas de seguridad:** intento de inyectar `' OR 1=1 --` y `<script>alert(1)</script>` en los campos. El primero se guarda como texto y el segundo se muestra escapado.
* **Auditoría Lighthouse:** meta de rendimiento ≥ 80 y carga < 3 s. Sin librerías externas, sin fuentes de Google e imágenes en WebP/PNG ligeras.
  * Resultado obtenido: `[COMPLETAR AQUÍ: tu puntaje real de Lighthouse]`

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Se construyó un sitio funcional, seguro y publicado en un servidor real. El proyecto me permitió practicar el flujo completo: desarrollo local con XAMPP, control de versiones con Git y GitHub, despliegue con FileZilla e InfinityFree, y administración de datos con phpMyAdmin.