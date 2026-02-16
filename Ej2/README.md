# 🐳 CRUD PHP + MySQL con Docker

Proyecto CRUD desarrollado en **PHP 8.2** y **MySQL 8**, completamente contenedorizado mediante **Docker** y orquestado con **Docker Compose**.

---

## 📌 Descripción

Esta aplicación permite realizar operaciones básicas sobre una base de datos de usuarios:

- ➕ **CREATE** → Crear nuevos usuarios  
- 📖 **READ** → Listar usuarios  
- ✏ **UPDATE** → Editar usuarios  
- ❌ **DELETE** → Eliminar usuarios  

El entorno está compuesto por:

- 🌐 Servidor web **Apache + PHP**
- 🗄 Base de datos **MySQL**
- 🛠 **phpMyAdmin** para gestión visual
- 🐳 Docker y Docker Compose

---

## 🏗 Arquitectura del Proyecto

El sistema se divide en **tres contenedores independientes**:

1. Servidor PHP (Apache + PHP 8.2)
2. Base de datos MySQL 8
3. phpMyAdmin

Todos los servicios se comunican mediante la red interna creada por Docker Compose.

---

## ⚙️ Requisitos

- Docker  
- Docker Compose  

✅ No es necesario instalar PHP ni MySQL en el equipo local.

---

## 🚀 Instalación y Ejecución

1️⃣ Clonar o descargar el proyecto.  

2️⃣ Desde la carpeta raíz ejecutar:

```
docker compose up -d
```

3️⃣ Acceder desde el navegador:

Aplicación CRUD:  
http://localhost:8080  

phpMyAdmin:  
http://localhost:8081  

### 🔐 Credenciales phpMyAdmin

- Usuario: `user`  
- Password: `password`  

---

## 🗄 Base de Datos

- Base de datos: `crud_db`  
- Tabla: `usuarios`  

### Estructura de la tabla

- `id` → INT, PRIMARY KEY, AUTO_INCREMENT  
- `nombre` → VARCHAR(100)  
- `email` → VARCHAR(100)  
- `edad` → INT  

La tabla se crea automáticamente mediante el archivo `init.sql` al iniciar el contenedor de MySQL por primera vez.

---

## 🔄 Funcionamiento del CRUD

- ➕ Crear usuario → `crear.php`  
- 📖 Listar usuarios → `index.php`  
- ✏ Editar usuario → `editar.php`  
- ❌ Eliminar usuario → `eliminar.php`  

Todas las operaciones utilizan el archivo `conexion.php` para conectarse a la base de datos mediante el nombre del servicio `db`.

---

## 💾 Persistencia de Datos

Se utiliza un volumen Docker llamado `db_data` para garantizar que los datos no se pierdan al detener los contenedores.

---

## 🛑 Detener el Proyecto

Para detener los contenedores:

```
docker compose down
```

Para eliminar también los volúmenes:

```
docker compose down -v
```

---

## 📚 Objetivo

Este proyecto demuestra:

- Uso de Docker para crear entornos reproducibles.
- Separación de servicios en contenedores independientes.
- Comunicación interna entre contenedores mediante red Docker.
- Implementación de un CRUD completo con base de datos.

---

## 👤 Autor

**Antía Loureiro Ferrío**  
Módulo: Despliegue de Aplicaciones Web  
Tarea: CRUD con Docker