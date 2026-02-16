# 🐳 Prácticas Docker – Despliegue de Aplicaciones Web

Repositorio que contiene los ejercicios prácticos realizados para el módulo de **Despliegue de Aplicaciones Web**, utilizando contenedores Docker y Docker Compose.

---

## 📚 Contenido del Repositorio

Este repositorio incluye dos ejercicios independientes:

### 🔹 Ejercicio 1 – Aplicaciones Multilenguaje con Docker

Despliegue de diferentes tecnologías en contenedores independientes:

- Node.js + MongoDB
- Tomcat + MariaDB
- Go
- (Otros servicios según práctica)

Cada tecnología se ejecuta en su propio contenedor, demostrando:

- Construcción de imágenes personalizadas
- Uso de `Dockerfile`
- Comunicación entre contenedores
- Uso de redes Docker
- Mapeo de puertos
- Persistencia mediante volúmenes

---

### 🔹 Ejercicio 2 – CRUD PHP + MySQL con Docker

Desarrollo de una aplicación web CRUD utilizando:

- PHP 8.2 + Apache
- MySQL 8
- phpMyAdmin
- Docker Compose

Operaciones implementadas:

- ➕ CREATE  
- 📖 READ  
- ✏ UPDATE  
- ❌ DELETE  

El sistema está completamente contenedorizado y preparado para ejecutarse con un único comando.

---

## 🏗 Arquitectura

Todos los ejercicios siguen el mismo principio:

- Cada servicio se ejecuta en un contenedor independiente.
- Los servicios se comunican mediante redes internas Docker.
- Se utilizan volúmenes para garantizar persistencia de datos.
- Se evita la instalación local de dependencias (entorno reproducible).

---

## ⚙️ Requisitos

- Docker
- Docker Compose

No es necesario instalar Node, PHP, MySQL, Java o Go en el sistema local.

---

## 🚀 Ejecución

Cada ejercicio contiene su propio archivo `docker-compose.yml`.

Para ejecutar cualquiera de ellos:

```
docker compose up -d
```

Para detener los contenedores:

```
docker compose down
```

Para eliminar también los volúmenes:

```
docker compose down -v
```

---

## 🎯 Objetivos de la Práctica

- Comprender el funcionamiento de Docker.
- Crear imágenes personalizadas mediante Dockerfile.
- Orquestar múltiples servicios con Docker Compose.
- Implementar comunicación entre contenedores.
- Garantizar persistencia de datos mediante volúmenes.
- Desplegar aplicaciones reales en entornos aislados.

---

## 📂 Organización del Repositorio

```
/
├── ejercicio1/
│   └── (servicios multilenguaje)
│
├── ejercicio2/
│   └── (CRUD PHP + MySQL)
│
└── README.md
```

---

## 👤 Autor

**Antía Loureiro Ferrío**  