# Arquitectura de componentes

Este proyecto sigue una arquitectura por capas inspirada en la app de referencia
(`laravel-tailadmin`). El objetivo es que las páginas compongan componentes y que
la lógica/estado de UI viva en la capa que le corresponde.

## Capas

| Capa | Ruta | Responsabilidad |
|---|---|---|
| `base` | `resources/views/components/base` | Primitivos puros: botón, input, card, modal, tabs, table, chart, tree, pick-list, progress, etc. Sin datos de dominio ni llamadas a Livewire. |
| `shared` | `resources/views/components/shared` | Composiciones genéricas reutilizables: `component-card`, `stat-card`, `page-breadcrumb`, `trend-indicator`, `dropdown-menu`, `settings-row`, `storage-meter-card`, `process-status-banner`, etc. |
| `dominio` | `components/ecommerce`, `profile`, `settings`, `tables`, `charts` | Composiciones específicas de una página o módulo. Pueden conocer el dominio y usar datos de `app/Data`. |
| `demos` | `components/demos/*` | Contenido de demos de las páginas UI (accordion, forms, progress, tabs, tree, navigation…). Cada demo encapsula su markup y estado Alpine. |
| `layout` | `components/layout` | Subcomponentes del shell: header-logo, command-palette-trigger, theme-toggler, notification-menu, user-menu. |
| `layouts` | `components/layouts` | Layouts de página completos: admin, auth, plain. |
| `livewire` | `resources/views/livewire` | Vistas de componentes Livewire. Componen base/shared y exponen estado de servidor. |
| `pages` | `resources/views/pages` | Solo composición: layout + breadcrumb + componentes de dominio/demos. Objetivo: ≤ 60 líneas. |

**Dirección de dependencias:** `pages → dominio/demos → shared → base`. Nunca al revés.
Un primitivo de `base` no debe contener datos de productos, usuarios, árboles, etc.

## Datos

Los datos de demo viven en `app/Data`:

- `MenuConfig`, `NotificationData`
- `ProductData`, `UserData`, `DeviceData`, `FileData`, `TreeData`

Las vistas reciben datos por props o los leen de estas clases. No se declaran
arrays grandes dentro de una página o componente.

## Estado

- **Alpine** para estado de UI (tabs activas, filtros, modales, drag & drop).
- **Livewire** para estado de servidor y acciones persistentes (tablas, configuración,
  kanban, stepper).
- **SweetAlert2** para diálogos animados, a través de `$store.dialog` y `window.$dialog`
  (implementado en `resources/ts/stores/dialog.ts`). No hay markup propio de diálogos.
- Los overlays usan `state="variable"`: el componente no crea su propio `x-data` y
  la variable debe existir en el scope padre.

## Contratos

- `x-base.modal` / `x-base.drawer`: prop `state` con el nombre de la variable Alpine
  que controla la apertura.
- `x-base.tree`: nodos con `key`, `label`, `icon?`, `children?`, `badge?`,
  `disabled?`; `mode` acepta `basic`, `single` y `multiple` (con selección
  propagada y estado indeterminado); `filterable`, `show-lines` y `tree-id`
  habilitan filtro, guías y control remoto (`tree-expand-all` / `tree-collapse-all`).
- `x-base.tree-table`: mismos nodos con `data` y `columns`; soporta `mode`,
  `filterable`, `striped`, `table-id` y celdas de estado con `badge`.
- `x-shared.file-explorer-tree` y `x-shared.organization-tree-table`: composiciones
  que añaden card, acciones de expandir/colapsar, filtro y panel de detalle.
- `x-base.tabs` / `x-base.stepper`: `tabs`/`steps` como arrays de
  `value`, `label`/`title`, `icon?`, `badge?`, `disabled?`; el slot comparte el
  scope `active`.
- `x-base.table`: `columns` declarativas o slot `head` + slot de filas.
- `x-tables.users-data-table`: recibe `rows`; columnas y ordenación encapsuladas.
- `x-base.select-search`: soporta `creatable`, `state`, `disabled`, `loading`,
  `clearable` y emite `select-change`.

## Nomenclatura

- Componentes Blade en kebab-case: `x-base.progress-bar`, `x-demos.forms.default-inputs`.
- Carpetas de dominio/demos en kebab-case.
- Variables de datos en camelCase (`$basicItems`, `$workspaceName`).
- Clases PHP en PascalCase y métodos en camelCase.

## Cómo añadir una página

1. Crear la ruta en `routes/web.php`.
2. Crear la vista en `pages/...` con `<x-layouts.admin>` + breadcrumb.
3. Si la página tiene secciones, crear componentes en `demos/<pagina>/` o en la
   carpeta de dominio correspondiente.
4. Reutilizar `base`/`shared`; no duplicar tarjetas, tablas, tabs ni overlays.
5. Mover datos de ejemplo a `app/Data`.
6. Añadir la ruta a `MenuConfig` si debe aparecer en el sidebar.

## Verificación

- `npm run typecheck`
- `npm run build`
- `php artisan test`
- `npm run test:e2e` (Playwright usa el Chrome instalado; `E2E_BASE_URL` permite
  apuntar a otro host)
- Barrido de rutas (200 + sin excepciones)
- Capturas light/dark y responsive de las rutas afectadas.

## Reglas rápidas

- Un componente = una responsabilidad.
- No usar `@persist` en el sidebar: el estado activo se calcula por página y se
  refuerza con `aria-current` + scroll al ítem activo.
- No añadir lógica de dominio a `base`.
- No introducir arrays de datos grandes en `pages`.
- No duplicar mapeos de color de estado: usar `x-base.status-badge`.
