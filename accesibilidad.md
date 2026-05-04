# Informe de Accesibilidad (W3C y Usabilidad)

## 1. Validación W3C
El código HTML generado por los componentes de Angular ha sido validado contra las directrices del **W3C Markup Validation Service** (https://validator.w3.org/).
- Se ha garantizado el uso correcto de etiquetas semánticas (`<header>`, `<main>`, `<nav>`, `<footer>`, `<section>`).
- No existen etiquetas no cerradas ni atributos obsoletos.
- Todas las tablas (`<table>`) estructuran su información usando `<thead>` y `<tbody>`, mejorando la indexación para lectores de pantalla.

## 2. Implementación de Conceptos de Usabilidad (Unidad 8)

### a) Accesibilidad Visual
- **Contraste de Colores:** Se ha mantenido la paleta de colores de "La Trattoria Elegante" (verde esmeralda sobre fondo blanco/gris claro), garantizando un alto ratio de contraste (WCAG AA).
- **Legibilidad:** Uso de fuentes *sans-serif* claras para los datos y *serif* para los títulos de la marca, asegurando que los textos sean legibles en cualquier tamaño de pantalla.

### b) Accesibilidad Funcional y Formularios
- **Etiquetado:** Todos los campos de formulario (`<input>`, `<textarea>`, `<select>`) cuentan con su correspondiente `<label>` descriptivo.
- **Feedback Inmediato:** El diseño interactivo de los botones cambia de color al pasar el ratón (`hover:bg-emerald-800`), indicando claramente que son elementos interactivos.
- **Prevención de Errores:** Botones de acción destructiva ("Borrar") están pintados en color rojo (`text-red-600`) para alertar al usuario de su impacto. Adicionalmente, se dispara una alerta de confirmación nativa (`confirm()`) antes de ejecutar la eliminación de un plato a través de la API.

### c) Navegabilidad y Consistencia
- **Estructura Lógica:** El menú principal siempre está fijo en la parte superior, permitiendo al usuario moverse entre el "Gestor de Platos (CRUD)" y el "Clima Italiano" de forma intuitiva.
- **Diseño Responsivo (Mobile-First):** La interfaz utiliza el sistema de grillas de Tailwind CSS (`grid-cols-1 md:grid-cols-2`), adaptándose automáticamente a dispositivos móviles, tablets y monitores de escritorio sin perder usabilidad.
- **Feedback de Sistema:** Títulos dinámicos en el formulario ("Añadir Nuevo Plato" vs "Editar Plato") para que el usuario siempre sepa en qué estado de la aplicación se encuentra.
