# 🛒 CRUD Básico de Productos con PHP y Control de Versiones Git

[cite_start]Este proyecto es una práctica de laboratorio para comprender el uso de la herramienta **Git** en el control de versiones de un proyecto software[cite: 8]. Implementa un CRUD (Create, Read, Update, Delete) sencillo para la gestión de productos, utilizando PHP puro (PDO) y Bootstrap para el diseño de la interfaz con Modales (popups).

## 🎯 Objetivo de la Práctica
* [cite_start]Lograr una mejor comprensión de la dinámica de la herramienta Git para su utilización en el control de versiones[cite: 8].
* [cite_start]Practicar los comandos básicos de Git [cite: 10][cite_start], el trabajo con **ramas (branches)** [cite: 11] [cite_start]y la interacción con **repositorios remotos (GitHub)**[cite: 12].

## ⚙️ Requisitos
* Servidor Web local (XAMPP, WAMP o Laragon)
* PHP 7.4+
* MySQL/MariaDB
* [cite_start]Git instalado [cite: 9]

## 🛠️ Instalación y Configuración
1.  **Clonar el Repositorio:**
    ```bash
    git clone [URL_DEL_REPOSITORIO]
    cd nombre-del-proyecto
    ```
2.  **Configuración de la Base de Datos:**
    * Crea una base de datos llamada `mi_crud_db`.
    * Ejecuta el siguiente script SQL para crear la tabla `productos`:

        ```sql
        CREATE TABLE productos (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            precio DECIMAL(10, 2) NOT NULL,
            stock INT(11) NOT NULL
        );
        ```
3.  **Verificación de Conexión:**
    * Asegúrate de que los datos en `db.php` coincidan con tu configuración local.
    * Accede a `index.php` desde tu navegador.

## 🚀 Uso de Comandos de Git (Procedimiento)
1.  [cite_start]**Instalar Git**[cite: 9].
2.  **Inicializar Git** en el directorio del proyecto: `git init`.
3.  **Primer Commit:** `git add .` y luego `git commit -m "Commit inicial: Estructura de archivos y BD"`.
4.  [cite_start]**Trabajo con Ramas**[cite: 11]:
    * `git checkout -b feature/implementar-crud-update`
    * Realizar cambios y commits en esta rama.
    * Fusionar de nuevo a `main` al finalizar.
5.  [cite_start]**Trabajo con Repositorios Remotos**[cite: 12]:
    * Crear un repositorio en GitHub.
    * `git remote add origin [URL_DE_GITHUB]`
    * `git push -u origin main`