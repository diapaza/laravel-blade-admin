# Plan de paridad: `laravel-blade-admin` → `laravel-tailadmin`

> Objetivo: que la app Blade + Livewire + Tailwind + TypeScript se vea y se comporte
> como la app Vue de referencia (`http://laravel-tailadmin.test/`), conservando la
> arquitectura Blade/Livewire actual.
>
> Método: comparación de rutas, vistas Blade vs. componentes Vue y render real de ambas
> apps con Chrome headless a 1440px (claro) y 1098px. Las paridades son aproximadas.

---

## 1. Resumen ejecutivo

**No faltan páginas.** Ambas apps tienen exactamente las mismas 36 rutas y el mismo menú
(`app/Data/MenuConfig.php` ↔ `resources/js/constants/menu.ts`). La brecha es de **fidelidad
de contenido, composición de cada página y bugs de integración JS**.

- La base visual (tokens Tailwind v4, dark mode, sidebar, header, command palette, toasts,
  dialogs, imágenes en `public/images`) **ya es la misma**. Eso acelera todo.
- Hay **3 bugs sistémicos** que producen el 80% del aspecto "roto":
  1. **Todas las gráficas salen en blanco** (dashboard, line chart, bar chart).
  2. **El calendario sale en blanco**.
  3. **Modales y drawers se abren solos al cargar** (perfil y drawer inutilizables).
- Además hay **props desalineadas** entre páginas y componentes (tendencia de las stat cards,
  etiquetas de progress, contenido del rich editor).
- Muchas páginas son una **reimplementación libre** con otros datos/estructura, no un port.
  Ejemplos claros: Data Tables (1 tabla vs 3 secciones), Perfil (3 cards vs 1 card + subcards),
  Configuración (4 campos vs 5 pestañas completas), 404 (layout auth vs página full-screen).

**Conclusión:** primero arreglar los 3 bugs sistémicos (~2 h), después rehacer las 6 páginas
de mayor impacto y finalmente completar el kit de UI página por página.

---

## 2. Bloqueadores críticos (P0)

### 2.1 Gráficas vacías (dashboard, /line-chart, /bar-chart)

- `resources/ts/widgets/chart.ts:6` busca `this.$refs.chartEl`.
- Las páginas usan `x-ref="canvas"`:
  - `pages/dashboard.blade.php:59,78,130`
  - `pages/charts/line.blade.php:19`
  - `pages/charts/bar.blade.php:20`
- Resultado: `init()` retorna sin renderizar y la tarjeta queda con altura reservada pero vacía.

**Fix:** estandarizar el ref. Opción recomendada: cambiar el widget a `$refs.canvas`
(3 páginas ya lo usan) y documentar la convención. Alternativa: cambiar las 3 páginas a
`chartEl`. Añadir además `destroy()` correcto en `wire:navigate`.

### 2.2 Calendario vacío (/calendar)

- `resources/ts/widgets/calendar.ts:14` busca `$refs.calendarEl`.
- La página usa `x-ref="calendar"` (`pages/calendar.blade.php:14`).

**Fix:** renombrar en el widget a `$refs.calendar`. Luego igualar la demo de referencia:
barra con `‹ ›`, botón **Add Event +**, título del mes, selector `month / week / day`,
estilos de eventos por color y modal de alta/edición.
(La referencia usa `CalendarDemo.vue`; el CSS de FullCalendar ya está en `resources/css/app.css`.)

### 2.3 Modales y drawers abiertos al cargar / API `x-model` rota

- `components/base/modal.blade.php` y `components/base/drawer.blade.php` usan `x-show="open"`
  y `@click="open = false"`, pero **no declaran `open`**.
- Las páginas los invocan con `x-model="editOpen"`, `x-model="rightOpen"`, etc.
  (`pages/profile.blade.php`, `pages/ui/drawer.blade.php`). Alpine no puede enlazar
  `x-model` porque el componente no expone `x-modelable`, así que la expresión falla y el
  overlay queda visible (perfil muestra ambos modales y el backdrop; drawer muestra dos
  paneles abiertos).
- Además, `drawer.blade.php` lee `$position` pero las páginas pasan `side=`; y no soporta
  posición inferior (`bottom`) que sí tiene la referencia.

**Fix:**
1. En `modal` y `drawer`, envolver el root con `x-data="{ open: false }" x-modelable="open"`
   (o cambiar la API a `@props(['name'])` + `x-show="$wire..."`). Escoger una sola API.
2. En `drawer`, unificar prop a `side` y soportar `right|left|bottom`.
3. Verificar `Escape`, click en backdrop y bloqueo de scroll del body.
4. Auditar todos los usos de `x-model` sobre `x-base.*` (hoy solo modal/drawer).

### 2.4 Props desalineadas (bugs silenciosos)

| Página | Pasa | Componente espera | Síntoma |
|---|---|---|---|
| `pages/dashboard.blade.php:54` | `:trendUp="false"` | `trendPositive` (`stat-card.blade.php`) | `-9.05%` se ve **verde**; la referencia lo muestra rojo con flecha ↓ |
| `pages/ui/progress.blade.php` | `label`, `:showValue` | `showLabel` + slot | Barras sin etiqueta ni % |
| `pages/forms/elements.blade.php` | `value="..."` en rich editor | `initialContent` (`rich-editor.blade.php`) | Editor arranca vacío |
| `pages/ui/alerts.blade.php` | `:showLink` | solo `linkHref` | Funciona de rebote porque también pasan `linkHref`; conviene alinear |
| `components/base/button` | tamaños `sm/md/lg` | referencia `sm=px-4 py-2 text-sm`, `md=px-5 py-3 text-sm`, `lg=px-6 py-3.5 text-base` | Botones Blade ligeramente más pequeños |

**Fix:** alinear props y tamaños de `button` con la referencia; usar `x-base.trend-indicator`
(nuevo) en `stat-card`.

### 2.5 Otros hallazgos de la auditoría

- `resources/views/pages/tables/basic.blade.php`: falta la columna **Team** (avatares) y la
  5.ª fila respecto a `BasicTableOne.vue`.
- `pages/dashboard.blade.php`: el grid está invertido. La referencia pone:
  - izquierda (`xl:col-span-7`): métricas + **Monthly Target**
  - derecha (`xl:col-span-5`): **Monthly Sales**
- `Monthly Target` de la referencia: gauge radial 75.55%, menú de 3 puntos, badge `+10%`
  dentro del gráfico, flechas footer Target↑(rojo) / Revenue↓(verde) / Today↓(verde).
- `Statistics` de la referencia incluye date-range picker (Flatpickr, rango); Blade no.
- `Recent Orders` del dashboard: la referencia es tabla de **productos** con filtros
  (search/categoría/estado) y "See all"; Blade usa la tabla de inventario TI.
- Header: la referencia tiene 8 notificaciones, altura 480px, botón cerrar tipo icono y
  "View All Notification"; el user menu tiene 3 ítems (Edit profile, Account settings,
  Support) + Sign out. Blade tiene 2 notificaciones con textos distintos y 2 ítems.
- `pages/error-404.blade.php`: usa el layout auth partido; la referencia es página completa
  con `ERROR 404`, ilustración `404.svg`/`404-dark.svg`, fondo `CommonGridShape` y footer.
- Login/registro: la referencia usa botón **X (Twitter)** y panel derecho con
  `CommonGridShape`; Blade usa GitHub y panel liso.

---

## 3. Estado por página

Leyenda: 🟢 ≥85% (ajustes menores) · 🟡 50–84% (rehacer secciones) · 🔴 <50% (rehacer página)

| Ruta | Página Blade | Referencia | Estado | Qué falta / qué cambiar |
|---|---|---|---|---|
| `/` | `pages/dashboard` | `Ecommerce.vue` + `ecommerce/*` | 🔴 40% | Invertir columnas; arreglar charts; rehacer Monthly Target; añadir date-range; rehacer Recent Orders con datos de productos |
| `/calendar` | `pages/calendar` | `demos/calendar/CalendarDemo` | 🔴 10% | Calendario vacío (ref); toolbar mes/semana/día, Add Event, modal, estilos de eventos |
| `/profile` | `pages/profile` | `ProfileCard`, `PersonalInfoCard`, `AddressCard` | 🟡 60% | Modales rotos (P0); una card exterior con subsecciones y divisores; iconos Facebook/X/LinkedIn; edición dentro de cada subcard |
| `/configuration` | `livewire/settings/configuration-panel` | `settings/*Tab` | 🔴 45% | General: fecha fiscal, descripción, idioma, moneda, subtítulos. Appearance: densidad, sidebar, contadores, reducir animaciones, atajos. Notifications: resumen periódico + horario silencioso. Security: cambio de contraseña, allowlist IP, sesiones activas. Integrations: eventos suscritos, respaldo/zona de peligro |
| `/form-elements` | `pages/forms/elements` | `demos/forms/*` | 🟡 70% | Reagrupar en 12 cards (2 columnas) + editor a ancho completo; añadir Time input, Input group Email/Phone/URL/Website, estados success/error, Advanced inputs con umbral/cantidad/precio/tags/fecha; arreglar rich editor |
| `/form-stepper` | `pages/forms/stepper` + Livewire | `StepperDemo` | 🟡 80% | Añadir segundo stepper vertical no lineal |
| `/basic-tables` | `pages/tables/basic` | `BasicTableOne` | 🟢 85% | Columna Team con avatares, 5 filas, usos de `BaseTable` |
| `/data-tables` | `pages/tables/data` + Livewire | `DataTableBasic`, `DataTableFilter`, `RecentOrders` | 🔴 20% | Tres secciones: tabla básica (nombre/email/rol/estado/registro), tabla con buscador, Recent Orders con filtros y "See all" |
| `/line-chart` | `pages/charts/line` | `LineChartOne` | 🔴 15% | Chart vacío (ref); usar series/options de referencia (`chart-options.ts`), card "Line Chart 1" |
| `/bar-chart` | `pages/charts/bar` | `BarChartOne` | 🔴 15% | Chart vacío (ref); series de referencia, card "Bar Chart 1" |
| `/alerts` | `pages/ui/alerts` | `UiElements/Alerts.vue` | 🟢 90% | Copiar textos exactos y "Learn more" en el primer alert de cada tipo |
| `/avatars` | `pages/ui/avatars` | `UiElements/Avatars.vue` | 🟡 55% | 4 cards: default, online, offline, busy; 6 tamaños xsmall→xxlarge centrados |
| `/badge` | `pages/ui/badges` | `UiElements/Badges.vue` | 🟡 55% | 6 cards: light/solid × sin icono/izq/der; icono `+` |
| `/buttons` | `pages/ui/buttons` | `UiElements/Buttons.vue` | 🔴 50% | 6 cards: primary/outline × texto/icono izq/icono der, tamaños sm+md; alinear sizing |
| `/images` | `pages/ui/images` | `demos/images/*` | 🟢 95% | Solo copy; el lightbox extra no molesta |
| `/videos` | `pages/ui/videos` | `UiElements/Videos.vue` | 🟢 95% | Sin cambios relevantes |
| `/modal` | `pages/ui/modal` | `UiElements/Modal.vue` | 🟡 60% | Dos cards (modal básico + formulario CRUD con submit/loading); arreglar API modal |
| `/dialogs` | `pages/ui/dialogs` | `UiElements/Dialogs.vue` | 🟡 75% | Botones/orden Delete, Success, Continue, Prompt; iconos animados por tipo |
| `/toasts` | `pages/ui/toasts` | `UiElements/Toasts.vue` | 🟢 90% | Orden/colores de botones y copy |
| `/progress` | `pages/ui/progress` | `ProgressBarDemo`, `ProgressSpinnerDemo` | 🔴 35% | 4 cards de barra (tamaños/labels, colores, indeterminado+striped, interactivo) + 4 de spinner (indeterminado, determinate, composición) |
| `/meter-group` | `pages/ui/meter-group` | `MeterGroupDemo` | 🔴 45% | 5 cards: basic, iconos+label start, vertical, custom range, Cloud Storage breakdown |
| `/tabs` | `pages/ui/tabs` | `TabsDemo` | 🔴 50% | 5 cards: Basic, Dynamic (add/remove), Pills+iconos+badges+disabled, Vertical, Workspace Settings |
| `/accordion` | `pages/ui/accordion` | `AccordionDemo` | 🟡 60% | 2 cards: simple (una abierta) y múltiple |
| `/drawer` | `pages/ui/drawer` | `DrawerDemo` | 🔴 30% | Drawer roto (P0); 3 posiciones (derecha/izquierda/inferior) con contenido de detalle |
| `/tooltips-popovers` | `pages/ui/overlays` | `TooltipPopoverDemo` | 🟡 60% | 4 posiciones con contenido; popover interactivo con resumen y acciones |
| `/context-menu` | `pages/ui/context-menu` | `ContextMenuDemo` | 🔴 40% | 4 secciones: basic, submenús, lista de archivos con menú compartido, `BaseContextMenu` |
| `/navigation-utilities` | `pages/ui/navigation` | `NavigationUtilitiesDemo` | 🔴 40% | Breadcrumbs multinivel; atajos/palette/split; paginación con vista tarjetas/lista y skeleton; avatar groups; copy; lightbox |
| `/timeline` | `pages/ui/timeline` | `TimelineDemo` | 🔴 50% | 4 secciones: basic, contenido opuesto, roadmap horizontal, eventos ricos |
| `/tree` | `pages/ui/tree` | `TreeDemo` | 🔴 40% | 4 secciones: basic, iconos+guías, selección múltiple+filtro, selección simple+deshabilitados |
| `/tree-table` | `pages/ui/tree-table` | `TreeTableDemo` | 🔴 40% | 2 secciones tipo explorador de archivos (basic + iconos/celdas custom); hoy muestra organigrama |
| `/pick-list` | `pages/ui/picklist` | `PickListDemo` | 🔴 50% | 3 secciones: productos básicos, checkbox+DnD, filtro por nombre/categoría |
| `/kanban` | Livewire `Demos/kanban-board` | `KanbanDemo` | 🟢 90% | Chip "2 críticas", botón `+` por columna, contador de resultados, checklist/comentarios/adjuntos en tarjetas |
| `/interactive-map` | `pages/ui/map` | `InteractiveMapDemo` | 🟢 85% | Stat cards con labels de referencia; toolbar con undo/redo; inspector "Ficha del Activo" |
| `/pdf-viewer` | `pages/ui/pdf` | `DocumentPdfCard` | 🟢 80% | Input para abrir PDF local + chip "Sample.pdf" |
| `/blank` | `pages/blank` | `BlankPage.vue` | 🟢 90% | Card min-height y copy exactos |
| `/error-404` | `pages/error-404` | `FourZeroFour.vue` | 🔴 15% | Página completa: título ERROR, ilustración 404, mensaje, botón "Back to Home Page", footer, grid shape |
| `/signin` | `pages/auth/signin` | `Auth/Signin.vue` | 🟢 85% | Botón X en vez de GitHub; grid shape en panel derecho; logo/descripción exactos |
| `/signup` | `pages/auth/signup` | `Auth/Signup.vue` | 🟢 85% | Ídem |
| Header/notificaciones/user menu | `layouts/partials/header` | `NotificationMenu`, `UserMenu` | 🟡 70% | 8 notificaciones, 480px, close icon, "View All Notification"; menú usuario con Support |
| Sidebar | `layouts/partials/sidebar` | `AppSidebar.vue` | 🟢 90% | Scroll hasta el ítem activo; badges `new/pro` (si se usan); altura del logo |

---

## 4. Diferencias transversales

1. **Idioma:** ambas apps mezclan inglés (menú/títulos) y español (descripciones).
   Recomendación: **copiar el texto de la referencia tal cual** en las páginas que se
   rehagan; no traducir, para evitar divergencias. Donde la referencia es español, mantenerlo.
2. **Botones:** la referencia es un poco más grande. Ajustar `button.blade.php` a
   `sm: px-4 py-2 text-sm`, `md: px-5 py-3 text-sm`, `lg: px-6 py-3.5 text-base`.
3. **Card:** la referencia añade `border-t` al contenido y `shadow-theme-sm`. Ya coincide casi.
4. **Badge:** añadir `capitalize` (la referencia lo tiene) y soporte de iconos start/end
   (hoy se resuelve con slots; estandarizar).
5. **StatCard:** añadir flecha ↑/↓ + color semántico como `TrendIndicator.vue`.
6. **Dropdown de 3 puntos** (`DropdownMenu.vue`): usado en Monthly Sales/Target de la
   referencia; no existe en Blade. Crear `x-shared.dropdown-menu`.
7. **Marcas de tiempo/tablas:** la referencia usa TanStack Table (sort, paginación, filtro
   global). En Blade conviene un componente Livewire reutilizable con esas capacidades
   (`app/Livewire/Tables/*` + vista).
8. **Date range picker:** la referencia usa Flatpickr. Blade ya carga date-picker nativo;
   evaluar Flatpickr (ya está el CSS en `app.css`) para el rango del dashboard.
9. **Estructura de componentes:** la referencia separa demos (`components/demos/*`). Blade
   los tiene inline en las páginas. No es obligatorio, pero extraer componentes Blade
   (`components/demos/*`) reduce el tamaño de las páginas y facilita el mantenimiento.

---

## 5. Plan de ejecución

### Fase 0 — Desbloquear (≈2–3 h)

- [ ] `resources/ts/widgets/chart.ts`: usar `$refs.canvas`; destruir instancia en `destroy()`.
- [ ] `resources/ts/widgets/calendar.ts`: usar `$refs.calendar`; revisar plugin/toolbar.
- [ ] `components/base/modal.blade.php`: implementar `x-modelable="open"` (o API única).
- [ ] `components/base/drawer.blade.php`: ídem + `side` (right/left/bottom).
- [ ] `pages/profile.blade.php`: corregir estado de modales.
- [ ] `pages/ui/drawer.blade.php`: posición y estado inicial.
- [ ] `shared/stat-card.blade.php`: `trendPositive` + flecha/color.
- [ ] `base/progress-bar.blade.php`: aceptar `label` + `showValue` (o cambiar las llamadas).
- [ ] `base/rich-editor.blade.php`: aceptar `value` como alias de `initialContent`.
- [ ] Verificar que no queden errores en consola en `/`, `/calendar`, `/profile`, `/drawer`.

**Criterio:** dashboard/line/bar muestran gráficas, calendario renderiza, perfil y drawer
abren cerrados, tendencias y barras con color/etiqueta correctos.

### Fase 1 — Shell: header, sidebar, auth, 404 (≈4–6 h)

- [ ] `layouts/partials/header.blade.php`: notificaciones (8 ítems, 480px, close icon,
      "View All Notification"), user menu (Support), estilos de dropdown.
- [ ] `layouts/partials/sidebar.blade.php`: scroll al ítem activo; altura de logo.
- [ ] `components/shared/common-grid-shape.blade.php`: crear (patrón de puntos) y usarlo en
      auth y 404.
- [ ] `pages/error-404.blade.php`: rehacer full-screen con `404.svg`/`404-dark.svg` y footer.
- [ ] `components/layouts/auth.blade.php` + signin/signup: botón X, logo `auth-logo.svg`,
      panel derecho con grid shape, textos de referencia.
- [ ] Auditar `title` de cada página contra el router de referencia.

### Fase 2 — Dashboard (≈4–6 h)

- [ ] Invertir columnas: izquierda métricas + Monthly Target; derecha Monthly Sales.
- [ ] `Monthly Sales`: card con `DropdownMenu` (3 puntos) y chart `chartOne` (bar, 180px).
- [ ] `Monthly Target`: rehacer con gauge radial, badge dentro, footer con flechas semánticas.
- [ ] `Statistics`: añadir date-range picker + segmented control; chart `chartThree` (310px).
- [ ] `Recent Orders`: nuevo componente Livewire con datos de productos (imagen, variantes,
      categoría, precio, estado), filtros y "See all"; reutilizarlo en `/data-tables`.
- [ ] Verificar dark mode de charts.

### Fase 3 — Datos, formularios y gráficas (≈1.5–2 días)

- [ ] `/basic-tables`: columna Team + 5 filas + estilos `BaseTable`.
- [ ] `/data-tables`: tres secciones (tabla básica, tabla con filtro, Recent Orders).
- [ ] `/line-chart` y `/bar-chart`: copiar series/options de `chart-options.ts`,
      títulos y card "Line Chart 1"/"Bar Chart 1".
- [ ] `/form-elements`: reagrupar en 12 cards; añadir Time input, Input group rico,
      estados, advanced inputs y editor full-width.
- [ ] `/form-stepper`: añadir stepper vertical no lineal.
- [ ] `/calendar`: toolbar completa + modal alta/edición + estilos de eventos.

### Fase 4 — Perfil y configuración (≈1–1.5 días)

- [ ] `/profile`: card exterior única; Profile header (avatar, rol/ciudad, Facebook/X/LinkedIn,
      Edit), Personal Information y Address con divisor; modales funcionando.
- [ ] `/configuration`:
  - General: fecha fiscal, descripción, idioma, moneda + subtítulos.
  - Appearance: densidad, sidebar expandido, contadores, reducir animaciones, atajos.
  - Notifications: resumen periódico + horario silencioso.
  - Security: contraseña actual/nueva, allowlist IP, sesiones activas.
  - Integrations: eventos suscritos + respaldo/zona de peligro.
  - Top bar: chip "Sincronizado" y split-button de guardar.

### Fase 5 — Kit de UI (≈2–3 días)

Rehacer contenido para igualar el número y tipo de demos de la referencia:

- [ ] Avatars (4 cards, 6 tamaños, 3 estados).
- [ ] Badges (6 cards).
- [ ] Buttons (6 cards).
- [ ] Modal (2 cards + form modal).
- [ ] Progress (4 + 4 cards).
- [ ] MeterGroup (5 cards).
- [ ] Tabs (5 cards).
- [ ] Accordion (2 cards).
- [ ] Drawer (3 posiciones).
- [ ] Tooltips & Popovers.
- [ ] Context Menu (4 secciones).
- [ ] Navigation & Utilities (5 secciones).
- [ ] Timeline (4 secciones).
- [ ] Tree (4 secciones).
- [ ] TreeTable (2 secciones).
- [ ] PickList (3 secciones).
- [ ] PDF Viewer (input local).
- [ ] Kanban (detalles de tarjeta, botones `+`, contadores).
- [ ] Interactive Map (stat cards, undo/redo, inspector).
- [ ] Alerts/Toasts/Images/Videos/Blank: solo copiar textos y ajustes finos.

### Fase 6 — QA visual (≈0.5–1 día)

- [ ] Capturas 1440px y 1098px, claro/oscuro, de las 36 rutas.
- [ ] Comparación lado a lado con la referencia.
- [ ] Consola sin errores en todas las páginas.
- [ ] Probar interacciones: charts, calendar, modales, drawers, dnd, editor, map, picklist,
      paginación, filtros.
- [ ] Revisar `wire:navigate` (estado del sidebar, tema, charts se re-renderizan).

---

## 6. Criterios de aceptación globales

1. Cada ruta muestra **el mismo número de tarjetas/secciones** que la referencia.
2. Los charts/calendarios renderizan con datos y estilos equivalentes.
3. Ningún overlay (modal/drawer/dialog) aparece al cargar.
4. Tendencias, badges de estado, progress y botones usan el mismo color/tamaño.
5. Header, sidebar y breadcrumbs visualmente equivalentes.
6. Dark mode idéntico en todas las páginas.
7. Sin errores de consola ni peticiones 404 de assets.
8. Responsive: 375 / 768 / 1098 / 1440 sin desbordes ni textos cortados.

---

## 7. Estimación y riesgos

| Fase | Estimación |
|---|---|
| 0. Bugs P0 | 2–3 h |
| 1. Shell/auth/404 | 4–6 h |
| 2. Dashboard | 4–6 h |
| 3. Datos/formularios/charts/calendar | 1.5–2 d |
| 4. Perfil/configuración | 1–1.5 d |
| 5. Kit UI | 2–3 d |
| 6. QA | 0.5–1 d |
| **Total** | **≈8–11 días** |

Riesgos:

- **FullCalendar**: estilos y toolbar requieren ajustes finos; ya existe CSS base.
- **Tablas**: TanStack aporta sort/filtro/paginación; en Livewire hay que replicarlo
  (el `DataTableDemo` actual sirve de base, pero cambia el modelo de datos).
- **Flatpickr/range**: la referencia usa Flatpickr; el CSS ya está, falta el JS o una
  alternativa nativa bien estilizada.
- **Livewire + charts**: al navegar con `wire:navigate` hay que destruir/recrear widgets.
- **Paridad pixel-perfect**: sin el design source, se logra copiando markup/clases de la
  referencia; no inventar variantes.

---

## 8. Anexo: componentes de referencia sin equivalente directo en Blade

No todos son obligatorios (varios son internos de la demo), pero conviene crear los que se
repiten o aportan paridad:

`BaseChart`, `BaseDataTable`, `BaseTable`, `BaseTabs`, `BaseTimeline`, `BaseTree`,
`BaseTreeNode`, `BaseTreeTable`, `BaseStepper`, `BasePickList`, `BasePickListPanel`,
`BaseKanban`, `BaseKanbanColumn`, `BaseFormField`, `BaseCloseButton`, `BaseIcon`,
`BaseErrorBoundary`, `DropdownMenu`, `TrendIndicator`, `SocialButton`, `CommonGridShape`,
`FilterBar`, `FormModal`, `DetailDrawer`, `StorageMeterCard`, `ProcessStatusBanner`,
`ThemeToggler` (hoy inline en header).
