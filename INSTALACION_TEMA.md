# Instalación del Tema _tw

Guía para instalar y desarrollar el tema `_tw` en el entorno dockerizado.

## Requisitos Previos

- Node.js y npm instalados en tu máquina local (no en el contenedor)
- Docker y Docker Compose funcionando

## Pasos de Instalación

### 1. Verificar que el entorno Docker esté corriendo

```bash
docker-compose ps
```

Si no está corriendo, inícialo:

```bash
docker-compose up -d
```

### 2. Instalar dependencias del tema (si no están instaladas)

Navega a la carpeta del tema:

```bash
cd wp-content/themes/_tw
```

Instala las dependencias:

```bash
npm install
```

### 3. Compilar los assets del tema

Ejecuta el build de desarrollo:

```bash
npm run dev
```

Esto generará:
- `theme/style.css` - Estilos del frontend
- `theme/style-editor.css` - Estilos del editor
- `theme/js/script.min.js` - JavaScript del frontend
- `theme/js/block-editor.min.js` - JavaScript del editor

### 4. Activar el tema en WordPress

1. Accede a WordPress: http://localhost:8080
2. Inicia sesión con las credenciales del administrador
3. Ve a **Apariencia > Temas**
4. Busca el tema `_tw` y haz clic en **Activar**

## Desarrollo

### Modo Watch (Recompilación automática)

Para desarrollo continuo, ejecuta en modo watch:

```bash
cd wp-content/themes/_tw
npm run watch
```

Esto recompilará automáticamente los archivos cuando hagas cambios en:
- Archivos en `tailwind/`
- Archivos en `javascript/`
- Archivos PHP del tema

### Estructura del Tema

```
_tw/
├── theme/              # Archivos PHP del tema (lo que WordPress lee)
│   ├── style.css       # CSS compilado (generado)
│   ├── style-editor.css # CSS del editor (generado)
│   ├── js/             # JavaScript compilado (generado)
│   └── *.php           # Templates de WordPress
├── tailwind/           # Archivos fuente de Tailwind CSS
├── javascript/         # Archivos fuente de JavaScript
└── package.json        # Dependencias y scripts npm
```

## Comandos Útiles

### Desarrollo
```bash
npm run dev      # Compilar una vez
npm run watch    # Compilar y observar cambios
```

### Producción
```bash
npm run prod     # Compilar para producción (minificado)
npm run bundle   # Crear archivo ZIP para distribución
```

### Linting
```bash
npm run lint           # Verificar código
npm run lint-fix       # Corregir automáticamente
```

## Solución de Problemas

### El tema no aparece en WordPress

1. Verifica que los archivos estén en `wp-content/themes/_tw/`
2. Asegúrate de que `theme/style.css` existe y tiene el header de WordPress
3. Verifica los permisos de los archivos

### Los estilos no se aplican

1. Ejecuta `npm run dev` para recompilar los CSS
2. Limpia la caché del navegador
3. Verifica que el tema esté activo

### Errores de compilación

1. Asegúrate de tener Node.js 18+ instalado
2. Elimina `node_modules` y `package-lock.json`
3. Ejecuta `npm install` nuevamente

### El modo watch no funciona

- Asegúrate de estar en la carpeta correcta: `wp-content/themes/_tw`
- Verifica que no haya otros procesos usando los archivos
- En Windows, puede ser necesario ejecutar PowerShell como administrador

## Recursos

- [Documentación oficial de _tw](https://underscoretw.com/docs/)
- [Repositorio en GitHub](https://github.com/gregsullivan/_tw)
- [Documentación de Tailwind CSS](https://tailwindcss.com/docs)

