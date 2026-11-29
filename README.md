# EventosUSFA

Catálogo sencillo de eventos hecho con HTML semántico y diseño adaptable para PPS-320.

## Contenido

- `index.html`: catálogo con la lista de eventos.
- `evento.html`: ficha con el detalle de un evento.
- `css/eventos.css`: estilos adaptables, tipografía, espaciados y foco visible.
- `evidencia/`: capturas de pantalla en distintos anchos de vista (sin datos personales).

## Pasos reproducibles

1. Abre la carpeta `EventosUSFA/` en Visual Studio Code o en tu navegador.
2. Abre `index.html` en Firefox o Chrome y navega hasta `evento.html`.
3. Abre las herramientas de desarrollo (`F12`), ve a **Network**, recarga la página y verifica que `css/eventos.css` responda con `HTTP 200`.
4. Activa la vista adaptable y prueba **375 px**, **768 px** y **1280 px** en ambas páginas comprobando que no exista desplazamiento horizontal.
5. Navega con `Tab` y `Shift + Tab` en ambas páginas para verificar que el foco de teclado es visible y sigue el orden del documento.

Todos los datos son ficticios.