# Auditoría de usabilidad, UX y UI — 2026-11-27

Hecha sobre producción (escritorio y móvil 375 px) siguiendo el recorrido de un cliente nuevo: **portada → categoría → ficha → contacto/compra**, más lectura del código de cada plantilla. Estado de la tienda en línea: apagada (el flujo de compra se redirige a `/kits/`).

Complementa [design-todo.md](design-todo.md) (CSS, tokens y accesibilidad técnica). Lo que ya está ahí no se repite; se referencia como *(ver design-todo #N)*.

Estado: `[ ]` pendiente · `[x]` resuelto. Esfuerzo: S ≤ 30 min · M ≤ 2 h · L > 2 h.

**Qué funciona bien:** jerarquía clara en la portada con CTA visible sin hacer scroll en móvil, enlaces internos sin rotos (24 revisados), un solo `h1` por página, títulos y meta descripciones en todas, formulario de contacto con etiquetas, foco por teclado y contraste ya corregidos, imágenes de categoría editables desde wp-admin.

---

## P0 — le hacen perder una venta o confianza al cliente

### [x] 1. Un kit agotado se vende como si hubiera stock — S/M
`Kit iniciación serigrafía` ($195.000) está **sin stock** en WooCommerce, pero `/kits/` y su ficha muestran precio, "Ver detalles" y "WhatsApp" sin ningún aviso. El cliente escribe, y le dicen que no hay. Con la tienda en línea encendida sería peor: "Comprar ahora" fallaría en el checkout (`tinta_brava_buy_button` no revisa `is_in_stock()`).
**Fix:** etiqueta "Agotado" en tarjeta y ficha, botón "Avisarme cuando haya" (WhatsApp con mensaje de lista de espera), `is_in_stock()` en `tinta_brava_buy_button`, y los agotados al final del catálogo. Hoy solo existe el estado "Próximamente" (`_tinta_brava_coming_soon`).

### [x] 2. Los bloques de categoría no llevan a ninguna parte útil — S/M
Los bloques del home (y los enlaces del footer) apuntan a `/kits/#linograbado`, pero esa página **no tiene ese ancla** (los ids son los slugs de los productos) ni botones de filtro: el cliente pulsa "Serigrafía" y ve los 4 kits mezclados. En `main.js` hay código de filtros (`.kit-filter`) que no se usa porque la plantilla no los dibuja.
**Fix:** botones de filtro en `/kits/` (Todos · Linograbado · Serigrafía) que lean `#categoria` al cargar, para que el enlace del home ya llegue filtrado. Reutiliza el JS y el CSS `.kit-filter` existentes.

### [x] 3. Las miniaturas de la ficha no hacen nada, y hay texto fantasma sobre la foto — S
Las miniaturas tienen cursor de enlace y borde de selección, pero **no cambian la imagen principal** (el JS solo alterna `aria-current`). Además `.gallery-main::after` imprime "Kit Linograbado" encima de la foto de *todos* los productos *(ver design-todo #1)*. Los botones de miniatura tampoco tienen nombre accesible.
**Fix:** intercambiar `src`/`srcset` de la imagen principal al pulsar, `aria-label="Ver imagen 2"`, y borrar el `::after`.

### [x] 4. En la ficha, precio y botón quedan a 3 pantallas en móvil, y el texto se repite 3 veces — M
En móvil, para llegar a "Pedir por WhatsApp" hay que pasar foto, párrafo largo y 3 cajas de datos. El mismo contenido (qué incluye el kit) aparece **tres veces**: resumen, "Descripción completa" y "Qué incluye el kit". El precio y el botón principal van después.
**Fix:** orden título → precio → botón → 3 datos → resumen de 2 líneas; "Qué incluye" una sola vez; en móvil, barra fija inferior con precio + botón. Quitar de la descripción de WooCommerce los textos de envío (ya los dice la ficha).

### [x] 5. El formulario de contacto puede perder mensajes sin avisar — M
En `tinta_brava_handle_contact_form()`:
- el resultado de `wp_mail()` se ignora: si el correo falla, el cliente ve igualmente "¡Gracias! Tu mensaje ha sido enviado";
- campos vacíos → `wp_die()` (pantalla blanca sin diseño ni forma de volver con sus datos);
- si falla el nonce (página en caché mucho tiempo) la función sale en silencio;
- sin protección anti-spam (ni honeypot ni límite);
- los campos no tienen `autocomplete` (`name`, `email`).
**Fix:** redirigir con `?contacto=error` y mensaje en la propia página conservando lo escrito, comprobar `wp_mail()`, honeypot oculto, `autocomplete`. Alternativa más barata: dejar el correo solo como respaldo y poner WhatsApp como canal principal.

### [x] 6. 404 que dice "Tutoriales — Aún no hay tutoriales" — S *(ver design-todo #3)*
Una URL equivocada muestra el encabezado y el texto del blog. Falta `404.php` con mensaje, enlaces a Kits/Tutoriales y WhatsApp.

### [x] 7. Mapa falso en `/ferias/` — S
Un recuadro gris con el texto "Mapa de ferias en Bogotá" parece un mapa roto. **Fix:** quitarlo, o poner el listado/ubicación real cuando haya una feria.

### [x] 8. Páginas sobrantes públicas — S
Siguen publicadas y en Google: `/sobre-el-taller-english/` y `/privacy-policy/` (restos del intento bilingüe), `/shop/` (duplica `/kits/`) y `/mi-cuenta/`, que abre un login con la tienda en línea apagada porque el bloqueo del tema (`is_page(['cart','checkout','my-account'])`) usa slugs en inglés y estas páginas son `carrito`/`mi-cuenta`.
**Fix:** despublicar las dos de inglés, redirigir `/shop/` → `/kits/`, bloquear con `is_account_page()` mientras `tinta_brava_online_checkout_enabled()` sea falso.

---

## P1 — fricción y falta de claridad

### [x] 9. El botón flotante de WhatsApp tapa contenido — S
Se superpone al enlace "Devoluciones" del footer y al botón "Enviar mensaje" del formulario de contacto. **Fix:** `padding-bottom` extra en el footer y en la página de contacto, o ocultarlo cuando el footer entra en pantalla.

### [x] 10. Precios que se rompen en las tarjetas — S
En `/kits/` el precio usa 32 px dentro de tarjetas angostas y "$ 195.000 COP" se parte en **3 líneas**. Además, 4 productos en cuadrícula de 3 dejan uno huérfano en la segunda fila, y los botones quedan a alturas distintas según el texto.
**Fix:** `COP` en tamaño pequeño, precio con `white-space: nowrap`, `card-body` en columna con los botones pegados abajo, y cuadrícula de 2 columnas (o auto-fit con mínimo de 260 px).

### [x] 11. El sitio promete más de lo que vende — S (contenido, tuyo + código)
Hero: "Kits de linograbado, serigrafía **y litografía**"; catálogo: "**Tres técnicas**, una sola idea"; home: "Tres técnicas…"; footer: enlace a **Litografía**. Hoy solo hay productos de linograbado y serigrafía (agotado). Además "+50 estudiantes", "3 técnicas" y el sello "Disponibilidad limitada" son afirmaciones fijas en el código que nadie puede verificar ni actualizar.
**Fix:** ajustar los textos a lo real, ocultar enlaces a categorías vacías en el footer y pasar las cifras del hero a campos del Personalizador (o quitarlas si no son ciertas).

### [x] 12. Información de pago y envío contradictoria — S/M
La ficha dice "Pago por transferencia Bancolombia, Nequi o Daviplata · Contra entrega solo en Bogotá" y la descripción "Envíos a toda Colombia (Aprox $15.000)". Con Wompi y la zona sin costo de Bogotá, eso quedará falso. **Fix:** un solo bloque en la ficha generado según `tinta_brava_online_checkout_enabled()` (tarjeta/PSE por Wompi vs. transferencia por WhatsApp) y la regla de envío real; borrar esas frases de las descripciones de los productos.

### [x] 13. "El taller" y "Insumos" no están en el menú principal — S
El menú tiene Kits · Tutoriales · Ferias · Contacto. La página "El taller" (donde se genera confianza) solo se enlaza desde el footer. **Fix:** añadirla al menú (Apariencia → Menús) y "Insumos" cuando se publique.

### [ ] 14. Confianza al decidir la compra — M
Faltan: preguntas de envío y devoluciones en la ficha (ya existe CSS de FAQ sin usar), tiempos de entrega por zona, fotos reales del kit armado, testimonios o ejemplos de lo que se estampa, y en el footer los datos del vendedor (razón social, NIT, dirección). Para venta en línea en Colombia esos datos suelen ser exigibles: confírmalo con tu contador.

### [x] 15. Estado del menú y cabecera en scroll — S *(ver design-todo #5)*
En la ficha móvil la cabecera pasa a ~24 % de opacidad y la foto se ve a través del logo.

### [x] 16. Textos de interfaz inconsistentes — S
"Recomendadme un kit" (español de España) junto a "Escríbenos" (tuteo); 5 etiquetas distintas para lo mismo (Pedir por WhatsApp / WhatsApp / Hablar por WhatsApp / Pedir este kit por WhatsApp / Avísame cuando llegue); "Kit basico" sin tilde en el nombre del producto (se edita en WooCommerce). **Fix:** unificar a tuteo y a 2 etiquetas (primaria "Pedir por WhatsApp", secundaria "Preguntar").

---

## P2 — pulido, legal y mantenimiento

### [ ] 17. Cookies y seguimiento sin aviso — M
La portada carga Google Analytics (Site Kit) y el píxel de Facebook sin banner de consentimiento visible. En Colombia el tratamiento de datos personales requiere autorización informada (Ley 1581 de 2012); conviene un banner de consentimiento y enlazar la política de privacidad. Valídalo con quien lleve lo legal.

### [x] 18. Objetivos táctiles y lectura en móvil — S *(ver design-todo #14, #15)*
Enlaces del footer de ~17 px de alto, botón de tema de 36 × 20 px.

### [x] 19. Buscador y navegación del blog — M
No hay búsqueda ni categorías en Tutoriales; con 6 entradas no urge, pero conviene antes de pasar de ~15. Añadir también "Volver a tutoriales" y artículos relacionados al final de cada entrada (ya existe `tinta_brava_related_posts()`).

### [ ] 20. Estados vacíos y de error en general — S
Insumos sin productos, categoría vacía en el home, errores de checkout: comprobar cada uno cuando se publique.

### [x] 21. Datos estructurados de producto — S
Las fichas no emiten JSON-LD `Product` (precio, disponibilidad), necesario para resultados enriquecidos en Google.

---

## Orden recomendado

1. **Antes de encender la tienda en línea** (bloquea el flujo de pago): 1, 3, 12, 8, 5.
2. **Navegación y confianza** (mayor impacto en conversión): 2, 4, 10, 11, 13.
3. **Rápidos de limpieza**: 6, 7, 9, 15, 16, 21.
4. **Legal y contenido a tu cargo**: 14, 17, y subir imagen a "El taller".

Estimado total: ~12–14 h repartidas; los P0 sueltos son 4–5 h.

## Hecho (2026-11-27) y decisiones

Corregido y verificado en producción: 1–13, 15, 16, 18, 19, 21 (el 20 se cubrió con los estados de agotado, error de contacto y búsqueda sin resultados).
Decisiones tomadas con el cliente: filtros por técnica sí; cifras inventadas fuera; kit agotado visible pero con botones deshabilitados (conserva el SEO); sin NIT ni dirección en el footer (no hay tienda física); recogida local desactivada en el envío.

**Pendiente (no es código):**
- **14 — confianza:** faltan fotos reales del kit armado y testimonios (contenido tuyo). Las preguntas frecuentes ya están en la ficha.
- **17 — cookies:** requiere elegir un plugin de consentimiento (Google Analytics y el píxel de Facebook cargan sin aviso). No se hizo para no romper el seguimiento sin tu decisión.
- Subir imagen destacada a "El taller" y reescribir el texto que aún dice "Tinta Brava".

## Qué necesito de ti (respondido)

- ¿Quieres filtros de categoría en `/kits/` o prefieres una sola lista? (ítem 2)
- ¿Las cifras "+50 estudiantes" y "Disponibilidad limitada" son ciertas? (ítem 11)
- ¿Cuándo vuelve el kit de serigrafía a tener stock, o lo ocultamos? (ítem 1)
- Razón social, NIT y dirección para el footer. (ítem 14)
