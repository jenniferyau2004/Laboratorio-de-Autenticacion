# 🔐 Parcial Práctico 3 | Autenticación de Dos Factores (2FA)


### 🎓 Universidad Tecnológica de Panamá

**Facultad:** Ingeniería de Sistemas Computacionales  
**Asignatura:** Desarrollo Web  
**Grupo:** 1S3122  
**Profesora:** Ing. Irina Fong

**Integrantes:**
- Alcibiades Chanis
- Jennifer Yau

---

## 📖 Descripción 

Este proyecto consiste en desarrollar un sistema de inicio de sesión utilizando **PHP y MySQL**, incorporando autenticación de dos factores (2FA) mediante Google Authenticator.

El usuario primero debe ingresar sus credenciales y, posteriormente, verificar su identidad con un código temporal de seis dígitos generado desde su celular.

También se implementan medidas de seguridad como el cifrado de contraseñas mediante hash, protección contra solicitudes CSRF, consultas preparadas y usuarios de base de datos con permisos limitados.

## 🎯 Objetivo

Implementar un sistema de autenticación web que permita proteger el acceso de los usuarios mediante una contraseña y un segundo factor de verificación, aplicando buenas prácticas de seguridad durante el desarrollo.

---


## 🛠️ Tecnología Usada

![PHP](https://img.shields.io/badge/PHP-8.2.12-D9A5BD?style=for-the-badge&labelColor=EBC9D9&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-10.4.32-A9C9DF?style=for-the-badge&labelColor=D8EAF5&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-C7A4D8?style=for-the-badge&labelColor=E7D5F1&logo=bootstrap&logoColor=white)
![Git](https://img.shields.io/badge/Git-Control_de_versiones-F1BC91?style=for-the-badge&labelColor=F9E4D0&logo=git&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-Servidor_local-FFB477?style=for-the-badge&labelColor=FFE0B2&logo=xampp&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependencias-C9B9A7?style=for-the-badge&labelColor=EAE0D5&logo=composer&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-Estructura-F5B2A3?style=for-the-badge&labelColor=FADBD3&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Diseño-A9D8DA?style=for-the-badge&labelColor=D5F0EF&logo=css3&logoColor=white)


---

## ⚙️ Requisitos

Para ejecutar el proyecto se necesita:

- XAMPP o WampServer con Apache, PHP 8+ y MySQL.
- Navegador web.
- Google Authenticator instalado en un celular.
- Conexión a internet para generar las imágenes QR.
- Librería `sonata-project/google-authenticator`, incluida en la carpeta `vendor/`.

---

## 🚀 Instalación y configuración

### 📂 1. Preparar el proyecto

Copiar la carpeta `Parcial2FA` en el directorio del servidor local.

**XAMPP:**
```text
C:\xampp\htdocs\Parcial2FA
```

**WampServer:**
```text
C:\wamp64\www\Parcial2FA
```

La ubicación puede variar según la configuración del servidor.

### 🗄️ 2. Configurar MySQL

1. Iniciar Apache y MySQL.
2. Abrir `http://localhost/phpmyadmin`.
3. Verificar que se utiliza MySQL en el puerto `3306`.
4. Importar el archivo `bd/parcial_2fa.sql`.
5. Comprobar que se crearon la base de datos `parcial_2fa` y las tablas correspondientes.

### 🔐 3. Abrir el sistema

Ingresar desde el navegador:

```text
http://localhost/Parcial2FA/login.php
```

**Cuenta de demostración:**

| Campo | Valor |
|---|---|
| Usuario | `alcibiades.chanis@utp.ac.pa` |
| Contraseña | `Alci1234` |

---

## 🔄 Funcionamiento del sistema

### 📝 Paso 1. Registro de usuarios

El sistema permite registrar nuevos usuarios mediante un formulario que solicita:

- Nombre y apellido.
- Nombre de usuario.
- Correo electrónico.
- Contraseña.
- Sexo.

Durante el registro se realizan validaciones para evitar datos incorrectos y registros duplicados.

### 🔑 Paso 2. Inicio de sesión

El usuario introduce su nombre de usuario o correo electrónico y contraseña.

El sistema verifica las credenciales y crea una sesión provisional, sin permitir todavía el acceso al panel de control.

### 📱 Paso 3. Configuración de Google Authenticator

La primera vez que se configura el segundo factor, el sistema muestra un código QR.

El usuario debe escanearlo con Google Authenticator para vincular su cuenta.

### 🔢 Paso 4. Verificación del código

Google Authenticator genera un código temporal de seis dígitos.

El usuario introduce el código en el formulario y el sistema comprueba su validez mediante `checkCode()`.

### ✅ Paso 5. Acceso al panel

Si la verificación es correcta, se activa la sesión correspondiente y se permite el acceso al panel de control.

**Flujo general:**

```text
Registro de usuario
        ↓
Inicio de sesión
        ↓
Validación de contraseña
        ↓
Configuración del QR (primera vez)
        ↓
Google Authenticator
        ↓
Código temporal de 6 dígitos
        ↓
Verificación 2FA
        ↓
Panel de control
```


## 🗄️ Base de datos

La base de datos utilizada es **`parcial_2fa`**.

| Tabla | Descripción |
|---|---|
| `usuarios_1` | Guarda los datos de los usuarios y sus secretos de autenticación |
| `intentos_login` | Registra los intentos de inicio de sesión |

### 👥 Usuarios de MySQL

Se utilizan cuentas con privilegios limitados para evitar que la aplicación tenga acceso administrativo completo a la base de datos.

| Usuario | Privilegios | Función |
|---|---|---|
| `usuario_2fa` | SELECT, INSERT, UPDATE | Operaciones del sistema |
| `consulta_2fa` | SELECT | Consultas y reportes |

**Ejemplo de configuración:**

```sql
CREATE USER 'usuario_2fa'@'localhost'
IDENTIFIED BY 'CONTRASEÑA_SEGURA';

GRANT SELECT, INSERT, UPDATE
ON parcial_2fa.*
TO 'usuario_2fa'@'localhost';

SHOW GRANTS FOR 'usuario_2fa'@'localhost';
```

---

## 🛡️ Medidas de seguridad

| Medida | Implementación |
|---|---|
| 🔐 Hash de contraseñas | `password_hash()` y bcrypt |
| 📱 Autenticación 2FA | Google Authenticator |
| 🛡️ Protección CSRF | Tokens para validar solicitudes |
| 🗄️ Consultas preparadas | PDO |
| 👤 Privilegios mínimos | Usuarios MySQL con permisos específicos |
| 🔄 Protección de sesiones | `session_regenerate_id()` |
| ⏱️ Control de intentos | Bloqueo temporal de cinco minutos después de cinco códigos incorrectos |
| 📋 Registro de actividad | Almacenamiento de intentos de inicio de sesión |

---

## 📋 Cumplimiento de la rúbrica

| Requisito | Archivo |
|---|---|
| Privilegios mínimos y consulta de permisos | `bd/parcial_2fa.sql`, `formularios/privilegios.php` |
| Registro de usuarios | `registro.php` |
| Validación de usuario y correo duplicados | `verificar_disponibilidad.php` |
| Clase para registro | `clases/RegistroUsuario.php` |
| Sanitización de datos | `clases/SanitizarEntrada.php` |
| Generación de QR | `QR.php` |
| Autenticación de dos factores | `Verificacion_de_codigo.php` |
| Sesión de verificación 2FA | `2fa_verificado` |
| Interfaz para manejo del hash | `IHash.php`, `HashPassword.php` |
| Protección CSRF | `CSRFProtection.php` |
| Registro de datos | `usuarios_1`, `intentos_login` |
| Diseño de interfaces | `auth.css`, `panel.css` |

---


## 💜 Conclusión

Este proyecto permite comprender cómo funciona la autenticación de dos factores en una aplicación web. Además de verificar la contraseña, se utiliza un código temporal generado por Google Authenticator para reforzar la seguridad del inicio de sesión.

También se aplican conocimientos de PHP, MySQL y protección de datos, integrando diferentes medidas de seguridad en un mismo sistema.

---
