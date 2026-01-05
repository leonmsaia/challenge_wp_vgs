---

## **Leonardo Saia**  

Software Engineer - Full-Stack / WordPress / Docker  

E-mail: leonmsaia@gmail.com  
Website: https://leonmsaia.com  
Telefono: +54 11 2374 7372  

Proyecto desarrollado como parte de un challenge técnico, con foco en buenas prácticas, claridad de código, separación de responsabilidades y reproducibilidad del entorno.

---

# WordPress Challenge – VGS
Este repositorio contiene la resolución de un challenge técnico en WordPress, desarrollado sobre un entorno dockerizado, con plugins personalizados y un tema custom construido con Tailwind CSS.

La idea principal del proyecto fue trabajar con una instalación limpia de WordPress, extenderla mediante plugins propios y desarrollar un theme moderno, manteniendo una estructura clara, reproducible y fácil de levantar localmente.

## Stack utilizado
* WordPress
* Docker + Docker Compose
* PHP
* MySQL
* Node.js + npm
* Tailwind CSS
* Plugins y Theme desarrollados a medida

---

## Instalación del entorno
### Requisitos previos
Antes de comenzar, asegurate de tener instalado:
* Docker
* Docker Compose
* Node.js y npm (solo necesarios para el desarrollo del theme)

---

## Pasos de instalación

1. Clonar el repositorio y posicionarse en el proyecto
```
cd challenge_wordpress
```

2. Configurar las variables de entorno

Copiá el archivo de ejemplo:
```
cp env.example .env
```

Si lo necesitás, podés modificar el archivo .env para cambiar credenciales o puertos.
Para un entorno local, los valores por defecto son suficientes.


3. Levantar los contenedores Docker
```
docker-compose up -d
```

4. Acceder a WordPress

Abrí el navegador en:
http://localhost:8080

Seguí el asistente de instalación de WordPress para completar la configuración inicial (idioma, usuario administrador, etc.).

--- 

## Plugins personalizados

El proyecto incluye tres plugins propios, desarrollados específicamente para el challenge.
Todos deben estar activados desde el panel de WordPress.

### VGS Hero Slider

#### Descripción
Slider tipo hero basado en un Custom Post Type para la gestión de slides.

#### Uso
Crear slides desde el menú Hero Slider

Insertar el slider en cualquier página usando el shortcode:
```
[vgs_hero_slider]
```

#### Ubicacion:
```
wp-content/plugins/vgs-hero-slider/
```

### VGS Products CHG

#### Descripción
Sistema de productos personalizado, con campos adicionales orientados a inventario.

#### Uso

Crear productos desde el menú Products

Mostrar el listado mediante el shortcode:
```
[vgs_products]
```
Campos requeridos para cada producto
* Título (obligatorio)
* SKU (código único del producto)
* Precio
* Stock
* Imagen destacada (recomendado)
* Descripción / contenido (opcional)

#### Ubicación
```
wp-content/plugins/vgs-products-chg/
```

### VGS Reviews Carousel
#### Descripción
Carrusel de reseñas que consume datos desde un archivo JSON.

#### Uso
Mostrar el carrusel con el shortcode:
```
[vgs_reviews]
```

#### Ubicación
```
wp-content/plugins/vgs-reviews-carousel/
```

#### Tema personalizado
VGS Challenge Theme

El theme custom del proyecto se encuentra en:
```
wp-content/themes/vgs_challenge/
```

Está desarrollado utilizando Tailwind CSS para los estilos y templates PHP personalizados para WordPress.

#### Build de Tailwind CSS

Para trabajar sobre los estilos del theme, es necesario compilar Tailwind desde la carpeta del tema.

1. Instalar dependencias (solo la primera vez)
```
cd wp-content/themes/vgs_challenge
npm install
```

2. Compilar en modo desarrollo
```
npm run dev
```

3. Compilar en modo watch (recompilación automática)
```
npm run watch
```

4. Compilar para producción
```
npm run prod
```

Estructura del theme
```
vgs_challenge/
├── tailwind/      # Archivos fuente de Tailwind CSS
├── javascript/    # Archivos JavaScript fuente
├── theme/         # Archivos compilados (generados automáticamente)
├── *.php          # Templates de WordPress
```

Los archivos finales utilizados por WordPress se generan automáticamente dentro de la carpeta theme/ al ejecutar los comandos de build.

