# Porttico – Tema WordPress corporativo

Tema hijo de WordPress (basado en **Astra**) que desarrollé para **Porttico**, empresa del sector constructor.

🌐 **Sitio:** [porttico.com](https://porttico.com)

## Qué hice

- Construí el sitio corporativo desde cero en **WordPress**, con un tema hijo propio sobre Astra.
- Personalicé el diseño con **CSS y JavaScript** (encabezado, inicio, blog, proyectos, página de gracias y pie de página).
- Creé plantillas propias para **entradas del blog** y **proyectos** (`single-post.php`, `single-proyecto.php`) y plantillas de página (`templates/`).
- Implementé soporte **multilenguaje (español e inglés)** y diseño **responsive**.
- Organicé la carga de estilos por página desde `functions.php` para no cargar CSS innecesario.

## Tecnologías

WordPress · PHP · CSS3 · JavaScript · Astra · Responsive Design · Multilenguaje

## Estructura

| Ruta | Contenido |
|---|---|
| `style.css` | Declaración del tema hijo |
| `functions.php` | Carga de estilos y scripts por página, soportes del tema |
| `header.php`, `footer.php`, `index.php` | Estructura general |
| `single-post.php`, `single-proyecto.php`, `single.php` | Plantillas de entradas y proyectos |
| `templates/` | Plantillas de página (inicio, gracias) |
| `assets/css`, `assets/js`, `assets/img` | Estilos, scripts e imágenes |

## Instalación

1. Instala el tema padre **Astra** en WordPress.
2. Copia esta carpeta en `wp-content/themes/porttico`.
3. Activa el tema **Porttico** desde *Apariencia → Temas*.

---

Desarrollado por **Felipe Galindo** · [LinkedIn](https://www.linkedin.com/in/pipe-galindo)
