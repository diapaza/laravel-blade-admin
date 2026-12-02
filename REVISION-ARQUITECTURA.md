# Revisión de estado y arquitectura - 2026-12-02

> **Estado:** implementado. Este documento conserva el análisis original que dio
> origen a la refactorización; la arquitectura resultante se describe en
> `ARCHITECTURE.md`.

> Alcance: revisión del proyecto Blade/Livewire comparado con la referencia Vue
> (`laravel-tailadmin`), con foco en arquitectura limpia (base / shared / demos),
> paridad visual y comportamiento real bajo `wire:navigate`.
>
> Este documento complementa `PLAN-PARIDAD.md` (plan original). No modifica código.

---

## 1. Resumen ejecutivo

La paridad visual está en un nivel alto (~90%). Los problemas que quedan ya no son
"páginas vacías", sino:

1. **Un bug de navegación real**: al navegar con `wire:navigate`, el sidebar conserva
   el ítem activo anterior y no hace scroll al nuevo. Confirmado en vivo:
   estando en `/calendar`, "Dashboard" sigue resaltado.
2. **Deuda de arquitectura**: las páginas siguen teniendo mucho markup y datos
   inline. No existe la capa `components/demos` que sí tiene la referencia, y
   varios primitivos mezclan dominio con presentación.
3. **Variantes de demos faltantes**: formularios (SelectSearch/OTP), tablas
   (ordenación), Kanban (detalle/edición), mapa (undo/redo), menú contextual
   (submenús), árbol (filtro profundo), diálogos (prompt), PDF, etc.
4. **Detalles visuales globales**: tamaño de botones, `capitalize` en badges,
   separador de card, sufijo del `<title>`.

La prioridad recomendada es: **primero corregir navegación/shell**, luego
**consolidar la arquitectura sin cambiar visualmente**, y al final **cerrar las
variantes de paridad**.

---

## 2. Hallazgos de comportamiento

### 2.1 Sidebar: ítem activo, negrita y scroll (P0) — confirmado

**Síntoma reportado:** al seleccionar una opción, el texto/icono no se pone en
negrita y el sidebar no se desplaza a la opción seleccionada.

**Causa raíz:**

- `layouts/admin.blade.php` envuelve el sidebar en `@persist('sidebar')`.
- El estado activo se calcula **en servidor** con `$currentPath` y se renderiza en
  las clases (`menu-item-active`, `menu-dropdown-item-active`).
- Con `wire:navigate`, Livewire conserva el DOM persistido y **no vuelve a
  renderizar** el sidebar. Por eso las clases activas quedan congeladas en la
  página inicial.
- No existe lógica de scroll al ítem activo (la referencia tiene
  `scrollActiveItemIntoView()` en `onMounted` y `watch(route.path)`).
- El estado `isExpanded` vive solo en memoria: al recargar/navegar se pierde.

**Evidencia en vivo:** navegando de `/` a `/calendar` con el link del sidebar, la
URL y el contenido cambian a Calendar, pero el sidebar mantiene "Dashboard"
resaltado.

**Plan de corrección (sin reescribir el sidebar):**

1. **Quitar `@persist('sidebar')`** o mover el estado activo a cliente.
   - Opción recomendada: quitar el persist. El sidebar se re-renderiza por página
     y el servidor calcula el activo correcto.
   - Persistir `isExpanded`, `openSubmenu` y scroll en `localStorage` desde el
     store de Alpine para no perder la preferencia del usuario.
2. Añadir `font-semibold` a `.menu-item-active` y `.menu-dropdown-item-active`
   (texto e icono), y `aria-current="page"` al ítem activo.
3. Añadir `x-ref="navScroll"` al contenedor scrollable y una función
   `scrollActiveIntoView()`:
   - en `x-init` (carga inicial),
   - en `livewire:navigated` (navegación SPA),
   - con `block: 'center'` y `behavior: 'smooth'` solo si el ítem no está visible.
4. Inicializar `$store.sidebar.openSubmenu` con la clave del submenú activo para
   que el toggle funcione coherentemente.
5. Cerrar el sidebar móvil al navegar (ya existe) y restaurar el scroll guardado.
6. Revisar el `@persist`: también puede explicar la truncación de etiquetas que
   se ve en el preview (DOM persistido con medidas de un viewport anterior).

### 2.2 Command Palette (P1)

La referencia (`BaseCommandPalette.vue`) tiene:

- agrupación por sección (`Menu`, `Forms`, `Tables`, ...),
- `shortcut` por ítem,
- foco automático en el input al abrir,
- reset de `activeIndex` al cambiar la búsqueda,
- `Escape` global y click fuera.

La nuestra es funcional pero plana: sin encabezados de grupo, sin foco automático,
sin reset de índice, sin atajos visibles. Además el markup está inline en
`shared/global-command-palette.blade.php`; debería ser `base/command-palette` +
`shared/global-command-palette` (como la referencia).

### 2.3 Dialogs (P1)

- Nuestro store solo soporta `confirm` y `alert`; la referencia soporta
  `confirm`, `alert` y **`prompt`** (input + valor inicial + retorno `string|null`).
- La página `/dialogs` no coincide: referencia muestra **Delete, Success, Continue,
  Prompt** con iconos animados; la nuestra muestra Confirm/Danger/Alert.
- Falta `animated-dialog-icon` y el input del prompt.

### 2.4 Data Tables (P1)

- La referencia ordena por columna (click en `th`, indicador ▲/▼) y tiene selector
  de tamaño de página.
- La nuestra pagina y busca, pero **no ordena**.
- `shared/data-table.blade.php` tiene columnas de usuarios hardcodeadas; no es
  reutilizable para productos, dispositivos, etc.

### 2.5 Formularios (P1)

Faltan variantes que la referencia sí muestra:

- **SelectSearch:** creatable, error, disabled, loading y event log (la nuestra
  solo tiene dos búsquedas).
- **OTP:** separador central, PIN enmascarado, alfanumérico y disabled (la nuestra
  solo 6 y 4 dígitos).
- **File input / Dropzone:** copy y estados equivalentes.
- El resto (DefaultInputs, SelectInput, TextArea, InputState, ToggleSwitch, Rating,
  InputGroup, AdvancedInputs, Checkbox) está prácticamente cubierto.

### 2.6 Kanban (P1)

- La referencia abre un **detalle/edición** de tarjeta (drawer o modal) al hacer
  click, con título, descripción, prioridad, categoría, responsable y eliminar.
- La nuestra solo permite crear, mover y borrar desde la tarjeta. Falta el detalle
  editable.

### 2.7 Mapa 2D (P2)

- Referencia: undo/redo reales con historial (`canUndo`, `canRedo`).
- Nuestra: botones deshabilitados (`:disabled="true"`), sin historial.
- También difieren ligeramente los toggles de Grilla/Snap (checkbox vs botones).

### 2.8 Menú contextual (P2)

- Referencia: menú con **submenús anidados** (`Share > Email`, `Export > Spreadsheet > CSV`).
- Nuestra: items planos; el demo de "Submenus" no anida realmente.

### 2.9 Árbol (P2)

- Referencia: filtro que conserva ancestros y expande coincidencias
  (`filteredNodes` + `matchNode`), selección múltiple con propagación.
- Nuestra: el filtro solo oculta el nodo de primer nivel; si el hijo coincide pero
  el padre no, el padre desaparece.

### 2.10 PDF (P2)

- La referencia usa un `BasePdfViewer` con archivo local + PDF.js y un PDF de
  ejemplo.
- Nuestra página monta un `<iframe>` directo y no usa `x-base.pdf-viewer`
  (componente hoy huérfano). No hay PDF de ejemplo (`/docs/sample.pdf` no existe).

### 2.11 Detalles visuales globales (P1)

| Elemento | Referencia | Actual |
|---|---|---|
| Botones | `sm: px-4 py-2 text-sm`, `md: px-5 py-3 text-sm`, `lg: px-6 py-3.5 text-base` | `sm: px-3.5 py-2 text-xs`, `md: px-4 py-2.5 text-sm`, `lg: px-5 py-3 text-base` (más pequeños) |
| Badge | `capitalize` | sin `capitalize` |
| Card | contenido con `border-t` | solo header con `border-b` |
| `<title>` | `... | TailAdmin` | `... | TailAdmin Blade` |
| Sidebar activo | color blanco (sin negrita) | igual, pero el usuario pide negrita |
| Toasts | vue-sonner (rich colors, close, action) | store propio, estilo similar pero no idéntico |

---

## 3. Auditoría de arquitectura

### 3.1 Inventario actual

- **Rutas:** 38, todas con 200.
- **Componentes base:** 56.
- **Componentes shared:** 14.
- **Capa demos:** **no existe**.
- **Livewire:** 5 componentes (`KanbanBoard`, `PickListDemo`, `FormStepperDemo`,
  `ConfigurationPanel`, `DataTableDemo`).
- **Tests:** solo `tests/Feature/PagesTest.php` (smoke de rutas).

### 3.2 Tamaño de páginas vs referencia

| Página | Líneas actuales | Vista de referencia | Comentario |
|---|---:|---:|---|
| `forms/elements` | 285 | 82 + 12 demos | mucho markup y opciones inline |
| `ui/tabs` | 240 | 12 + `TabsDemo` | 5 tarjetas inline |
| `ui/navigation` | 238 | 12 + `NavigationUtilitiesDemo` | paginación/avatares/skeleton inline |
| `profile` | 235 | 24 + 4 componentes | tarjetas y modales inline |
| `dashboard` | 215 | 30 + 5 componentes | gráficas/tarjetas inline |
| `ui/progress` | 189 | 37 + 2 demos | barras/spinners inline |
| `ui/map` | 158 | 15 + demo | canvas/toolbar/inspector inline |
| `ui/context-menu` | 140 | 15 + demo | menú compartido inline |
| `ui/tree` | 128 | 15 + demo | 4 árboles inline |
| `ui/meter-group` | 124 | 15 + demo | 5 tarjetas inline |
| `ui/tree-table` | 114 | 15 + demo | 3 tablas inline |
| `ui/timeline` | 106 | 15 + demo | 4 secciones inline |
| `configuration-panel` | 466 | 173 + 5 tabs | 5 pestañas en un solo archivo |
| `header` | 204 | 4 componentes | notificaciones/user menu inline |
| `sidebar` | 191 | 340 + store | aceptable, pero sin scroll/activo reactivo |

La referencia mantiene las vistas pequeñas porque **compone componentes de demo y
de dominio**. Nuestro patrón actual es "página = toda la implementación".

### 3.3 Componentes huérfanos o mal ubicados

**Sin uso (0 referencias):**

- `base/avatar-group` (la página de navigation arma los grupos inline)
- `base/divider`
- `base/loader`
- `base/pagination` (data-table y navigation tienen su propia paginación)
- `base/pdf-viewer` (la página usa un iframe propio)
- `shared/table-skeleton` (progress usa skeletons inline)
- `resources/js/app.js` y `resources/js/bootstrap.js` (Vite usa `resources/ts/app.ts`)
- `resources/views/welcome.blade.php` (sobrante de Laravel)

**Con dominio dentro de un primitivo:**

- `base/pick-list`: hardcodea campos de producto (`image`, `price`, `category`) y
  textos en español. Debería recibir un slot de opción como la referencia.
- `shared/data-table`: columnas de usuarios y mapeo de estados hardcodeado.
- `base/tree-table-node`: mapa de colores por estado (`Synced`, `Active`, etc.)
  dentro de un primitivo.
- `shared/recent-orders`: datos de productos dentro del componente (deberían venir
  de `app/Data` o por props).

**Primitivos faltantes que hoy están inline:**

- `base/tabs` (tabs de UI y Workspace Settings)
- `base/timeline` (4 secciones)
- `base/stepper` (stepper vertical; el horizontal es Livewire)
- `base/table` (tabla semántica genérica)
- `base/chart` (wrapper de ApexCharts; hoy se repite `x-data="apexChart(...)"`)
- `base/close-button` (repetido en modal/drawer/header)
- `base/status-badge` (mapeo de colores duplicado en 4 lugares)
- `base/context-menu-list` (para submenús anidados)

**Shared faltantes (vs referencia):**

`faq-accordion`, `settings-tabs-card`, `process-status-banner`,
`storage-meter-card`, `key-value-display`, `profile-section-card`, `form-modal`,
`detail-drawer`, `filter-bar`, `social-button`, `theme-toggler`,
`command-palette-trigger`, `notification-menu`, `user-menu`, `document-pdf-card`,
`file-context-area`, `file-explorer-tree`, `organization-tree-table`,
`role-permissions-picklist`, `registration-stepper-form`, `animated-dialog-icon`,
`canvas-map-inspector`, `canvas-map-toolbar`.

### 3.4 Otras deudas

- **Datos inline** en páginas/componentes: productos, usuarios, dispositivos,
  archivos, árboles, assets del mapa, opciones de formularios. La referencia los
  centraliza en `resources/js/data/*`.
- **Lógica de estado duplicada**: mapeos de color de estado, paginación, tabs,
  overlays, skeletons.
- **Livewire views grandes**: `configuration-panel` (466), `kanban-board` (159).
  Se benefician de parciales por pestaña/columna.
- **Sin lint/format**: la referencia tiene ESLint/Prettier; aquí solo `tsc`.
- **Sin pruebas de componentes ni visuales**: solo smoke de rutas.
- **Chunk de ApexCharts ~991 KB** (aunque se carga dinámicamente); se puede
  dividir por tipo de gráfico.

---

## 4. Arquitectura objetivo

### 4.1 Capas

```
resources/views/components/
  base/        # primitivos puros: button, input, card, modal, tabs, table, chart...
  shared/      # composiciones genéricas: component-card, stat-card, trend-indicator...
  ecommerce/   # dominio dashboard: metrics, monthly-target, monthly-sale, statistics, recent-orders
  profile/     # dominio perfil: profile-card, personal-info, address, edit-modal
  settings/    # dominio configuración: general-tab, appearance-tab, ...
  tables/      # dominio tablas: basic-table, users-table, recent-orders
  charts/      # dominio charts: line-chart, bar-chart
  demos/       # demos de páginas UI: accordion, forms, progress, tabs, tree, ...
  layout/      # header/sidebar subcomponentes: theme-toggler, notification-menu, user-menu...
```

Reglas:

1. **base** no conoce dominio, rutas ni datos de demo. Solo props/slots y estado
   de UI (Alpine) cuando es imprescindible.
2. **shared** compone base. Patrones reutilizables de la app, sin datos de una
   página concreta.
3. **dominio/demos** compone base+shared y puede contener datos de ejemplo o
   recibirlos. Es la capa que hoy falta.
4. **pages** solo compone layout + breadcrumb + componentes de dominio/demos.
   Objetivo: ≤ 60 líneas por página.
5. **Datos** en `app/Data/*` (clases estáticas tipadas) o props; nunca arrays
   grandes dentro de una vista.
6. **Alpine** para estado de UI; **Livewire** para estado de servidor. No mezclar
   reglas de negocio en la vista.
7. Un componente = una responsabilidad. Si una página necesita 5 tarjetas, son 5
   componentes de demo, no 5 bloques inline.

### 4.2 Estructura de datos propuesta

```
app/Data/
  MenuConfig.php        (existe)
  ProductData.php
  UserData.php
  DeviceData.php
  FileData.php
  TreeData.php
  MapData.php
  NotificationData.php
  SettingsData.php
```

### 4.3 Contratos a documentar

- `x-base.modal state="variable"` y `x-base.drawer state="variable"`: el padre debe
  declarar esa variable en su `x-data`. Documentarlo en `AGENTS.md`/README.
- `x-base.tree` / `x-base.tree-table`: forma del nodo (`key`, `label`, `icon`,
  `children`, `badge`, `disabled`).
- `x-base.pick-list`: pasar a un slot de opción para no acoplar producto.
- `x-base.data-table`: columnas declarativas (`key`, `label`, `type`, `align`).

---

## 5. Plan de ejecución

### Fase 0 — Navegación y shell (P0) — 0.5–1 día

- [ ] Sidebar: quitar `@persist` (o mover activo a cliente), negrita en activo,
      `aria-current`, scroll al ítem activo en carga y `livewire:navigated`.
- [ ] Persistir `isExpanded`, `openSubmenu` y scroll en `localStorage`.
- [ ] Inicializar el submenú activo en el store.
- [ ] Command palette: foco automático, agrupación por secciones, atajos,
      reset de `activeIndex`, click fuera.
- [ ] Dialogs: agregar `prompt` al store y al UI; iconos por tipo; alinear
      `/dialogs` con Delete/Success/Continue/Prompt.
- [ ] Extraer `theme-toggler`, `command-palette-trigger`, `notification-menu`,
      `user-menu` del header.

**Criterio:** navegar con el sidebar actualiza el activo, lo pone en negrita, hace
scroll y mantiene el estado colapsado; `Ctrl+K` enfoca el input; el prompt devuelve
el texto.

### Fase 1 — Tokens visuales y primitivos (P1) — 1–2 días

- [ ] Igualar tamaños de `button`, `capitalize` en badge, `border-t` en card y
      sufijo del `<title>`.
- [ ] Crear `base/tabs`, `base/timeline`, `base/stepper`, `base/table`,
      `base/chart`, `base/close-button`, `base/status-badge`.
- [ ] Refactorizar `pick-list` con slot de opción y `data-table` con columnas
      declarativas.
- [ ] Mover el mapeo de colores de estado a `status-badge`.
- [ ] Integrar o eliminar huérfanos (`avatar-group`, `pagination`, `pdf-viewer`,
      `table-skeleton`, `divider`, `loader`).

**Criterio:** no quedan componentes huérfanos; las páginas usan los nuevos
primitivos; los tamaños coinciden con la referencia.

### Fase 2 — Capa demos + datos + páginas delgadas (P1) — 3–4 días

- [ ] Crear `components/demos/*` espejo de la referencia:
      accordion, avatars, badges, buttons, calendar, context-menu, drawer, forms,
      images, kanban, map, meter-group, modal, navigation, overlays, picklist,
      progress, tabs, timeline, tree, tree-table, videos.
- [ ] Crear `components/ecommerce`, `profile`, `settings`, `tables`, `charts`.
- [ ] Mover datos a `app/Data/*`.
- [ ] Reducir páginas a layout + breadcrumb + componentes (≤ 60 líneas).
- [ ] Dividir `configuration-panel` en 5 parciales y `kanban-board` en
      column-card/column.
- [ ] Eliminar `resources/js/app.js`, `bootstrap.js`, `welcome.blade.php`.

**Criterio:** ninguna página contiene arrays de datos ni bloques de más de ~3
tarjetas; la estructura coincide con la referencia.

### Fase 3 — Variantes de paridad restantes (P1/P2) — 2–3 días

- [ ] SelectSearch: creatable, error, disabled, loading, event log.
- [ ] OTP: separador, mask, alfanumérico, disabled.
- [ ] Data table: ordenación por columna e indicadores.
- [ ] Kanban: detalle/edición de tarjeta.
- [ ] Mapa: undo/redo con historial.
- [ ] Context menu: submenús anidados.
- [ ] Tree: filtro con ancestros y expansión de coincidencias.
- [ ] PDF: `base/pdf-viewer` con archivo local y PDF de ejemplo.
- [ ] Toasts: paridad de estilos/acciones.
- [ ] Date range: comportamiento tipo Flatpickr (rango + presets).
- [ ] Chart options centralizadas en TS.

**Criterio:** cada demo de la referencia tiene su equivalente funcional.

### Fase 4 — Calidad y herramientas (P2) — 1–2 días

- [ ] Playwright para capturas por ruta (light/dark, 375/768/1440).
- [ ] Tests de componentes Blade (render + props).
- [ ] ESLint/Prettier y `npm run lint`.
- [ ] Auditoría a11y (focus trap, aria, contraste).
- [ ] Revisar chunk de ApexCharts y carga diferida.

**Criterio:** CI con tests de rutas + componentes + capturas; sin errores de
consola; build estable.

---

## 6. Prioridad recomendada (primer día)

1. **Sidebar** (activo, negrita, scroll, `aria-current`, persistencia).
2. **Command palette** (foco, grupos, atajos).
3. **Dialogs** (prompt + página).
4. **Data table** (ordenación).
5. **Botones/badges/card/título** (tokens visuales).
6. **Kanban detalle** y **mapa undo/redo**.
7. **Limpiar huérfanos** y archivos muertos.

---

## 7. Riesgos

- **Refactor de páginas**: riesgo de regresión visual; mitigar con capturas
  antes/después por ruta.
- **Quitar `@persist`**: el sidebar se re-renderiza en cada navegación; hay que
  persistir el estado de UI para no perder la preferencia.
- **`wire:navigate` + Alpine**: los widgets (charts/calendar) deben inicializarse
  y destruirse correctamente; ya se maneja, pero hay que probarlo tras cada
  extracción.
- **Alcance**: la capa demos toca casi todas las páginas; hacerlo por dominios
  (primero UI, luego dashboard/profile/settings) para poder revisar por partes.

---

## 8. Conclusión

El proyecto ya se ve muy cerca de la referencia. Lo que falta para que "sea igual"
no es tanto visual como **comportamiento de navegación y consistencia de
componentes**. La deuda principal es arquitectónica: páginas que implementan en
lugar de componer. El plan propone primero arreglar el shell, luego introducir la
capa demos/dominio y finalmente cerrar las variantes que aún faltan.
