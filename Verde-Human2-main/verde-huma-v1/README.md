# Módulo Categorías — Ejemplo de arquitectura MVC

Proyecto de ejemplo del instructor (App de Gestión Financiera Personal) para abrir directamente en VS Code.

## Estructura

```
proyecto-categorias/
├── index.html                              → HTML base + contenedores para la Vista
├── css/
│   └── estilos.css                         → estilos visuales (no tiene lógica)
└── js/
    ├── modelos/
    │   └── CategoriaModelo.js              → MODELO: guarda/consulta categorías en memoria
    ├── vistas/
    │   └── CategoriaVista.js               → VISTA: pinta el DOM y escucha eventos del usuario
    ├── controladores/
    │   └── CategoriaControlador.js         → CONTROLADOR: une Modelo y Vista
    └── app.js                              → punto de entrada: crea Modelo, Vista y Controlador
```

## Cómo correrlo

1. Abre la carpeta `proyecto-categorias` en VS Code.
2. Instala la extensión **Live Server** (si no la tienes).
3. Clic derecho sobre `index.html` → **Open with Live Server**.
4. Agrega y elimina categorías: los datos se conservan mientras la página permanezca abierta y se pierden al recargarla.

## Validación W3C

El HTML y el CSS de este proyecto ya siguen las reglas de los validadores del W3C:

- `<!DOCTYPE html>`, `lang="es"`, `meta charset` como primer elemento del `<head>`.
- Cada `<input>`/`<select>` tiene su `<label>` asociado con `for`/`id`.
- Cada `<section>` tiene su encabezado (`h1`/`h2`).
- Sin etiquetas obsoletas, sin IDs duplicados, sin atributos inválidos.
- `aria-label` en la navegación y `aria-live="polite"` en la lista de categorías para lectores de pantalla.
- CSS sin prefijos de navegador ni propiedades no estándar.

Al final de la página hay enlaces directos a los validadores oficiales (**Validar HTML** y **Validar CSS**). Funcionan cuando el sitio ya está publicado (GitHub Pages/Netlify) — con `file://` local o Live Server en `localhost` el validador no puede leer la URL, así que valida ya publicado o subiendo el archivo manualmente en:
- HTML: https://validator.w3.org/#validate_by_upload
- CSS: https://jigsaw.w3.org/css-validator/#validate_by_upload

## Cómo replicarlo para tu propio módulo

1. Copia la carpeta y renombra los tres archivos (`Modelo`, `Vista`, `Controlador`) con el nombre de tu módulo.
2. Cambia los campos que guarda el Modelo según los datos de tu módulo.
3. Ajusta el HTML del formulario y de la lista en `index.html`.
4. Agrega en `app.js` las líneas para instanciar tu nuevo trío Modelo–Vista–Controlador.
5. Sigue la sección 9 de la guía para publicar el sitio en GitHub Pages o Netlify.

## Aplicación Verde Human en Laravel

El sitio Verde Human y su conexión MVC a MySQL están preparados en [`laravel/`](./laravel/). Para configurar XAMPP, importar el esquema existente y ejecutar el servidor, sigue [`laravel/README.md`](./laravel/README.md). La versión original de la página en la raíz se conserva.
