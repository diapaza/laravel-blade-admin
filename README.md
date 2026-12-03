# Laravel Blade Admin Template

Plantilla administrativa moderna construida con **Laravel 12**, **Blade clásico**, **TypeScript estricto**, **Alpine.js** y **Tailwind CSS v4**, diseñada bajo una arquitectura limpia por capas (`base` → `shared` → `dominio/demos` → `pages`) para armar módulos empresariales como piezas reutilizables.

---

## Ramas del repositorio

| Rama | Estado | Descripción |
|---|---|---|
| **`main`** | **Principal (usar esta)** | Versión en **Blade clásico + TypeScript + Alpine.js**, loader animado de marca, toasts con animaciones y PickList con drag & drop. |
| `base` | Respaldo congelado (`v1.0.0-base`) | Instantánea histórica de respaldo de la versión anterior con Livewire. **No usar para nuevos desarrollos.** |

> **Importante:** Al clonar o descargar este repositorio para iniciar un proyecto nuevo, utiliza **únicamente la rama `main`**.

---

## Descarga e instalación (solo rama `main`)

### 1. Clonar únicamente la rama `main`

```bash
git clone --branch main --single-branch https://github.com/SanGabanDevelopers/laravel-template.git mi-proyecto
cd mi-proyecto
```

*(Si descargas el archivo ZIP desde GitHub, asegúrate de tener seleccionada la rama **`main`** en el selector de ramas antes de pulsar **Code → Download ZIP**).*

### 2. Requisitos previos

- **PHP** `^8.2`
- **Composer** `^2.x`
- **Node.js** `^20.x` y **npm**

### 3. Configuración inicial

Puedes usar el script automático de Composer:

```bash
composer run setup
```

O ejecutar los pasos manualmente:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

### 4. Levantar entorno de desarrollo

```bash
composer run dev
```

O en dos terminales separadas:

```bash
php artisan serve
npm run dev
```

---

## Stack tecnológico

- **Backend:** Laravel 12, PHP 8.2+, Blade clásico, `blade-lucide-icons`
- **Frontend:** TypeScript (`strict: true`), Alpine.js (`^3`) + `@alpinejs/collapse`, Tailwind CSS v4, Vite 7
- **Widgets integrados:** ApexCharts, FullCalendar, Tiptap (Rich Editor), Konva (Mapa interactivo), SweetAlert2 (Diálogos), FormKit Drag & Drop
- **QA y Testing:** PHPUnit 11.5 (Feature & Component tests) + Playwright (E2E en Chrome)

---

## Arquitectura del proyecto

La UI sigue una dirección estricta de dependencias:

```text
pages  ──▶  dominio / demos  ──▶  shared  ──▶  base
```

| Capa | Ubicación | Responsabilidad |
|---|---|---|
| **`base`** | `resources/views/components/base` | Primitivos puros reutilizables (`button`, `input`, `select`, `switch`, `slider`, `otp-input`, `date-picker`, `color-picker`, `tag-input`, `multi-select`, `modal`, `drawer`, `table`, `tree`, `tabs`, etc.) con soporte `x-modelable`. |
| **`shared`** | `resources/views/components/shared` | Composiciones transversales (`component-card`, `stat-card`, `page-breadcrumb`, `pick-list`, `page-loader`, `san-gaban-loader`, `global-toast`, `global-command-palette`, `settings-row`, etc.). |
| **`dominio / demos`** | `resources/views/components/{ecommerce,forms,profile,settings,tables,demos}` | Módulos funcionales compuestos a partir de `base` y `shared`. |
| **`layouts`** | `resources/views/components/layouts` | Shells principales (`admin`, `auth`, `plain`) con prevención de layout shift del sidebar y modo oscuro pre-pintado. |
| **TypeScript (`stores` & `widgets`)** | `resources/ts/stores` y `resources/ts/widgets` | Estado global (`theme`, `sidebar`, `toast`, `dialog`, `command-palette`, `page-loader`) y lógica de widgets complejos (`kanban`, `configuration-panel`, `form-stepper`, `pick-list`, `calendar`, `chart`, `rich-editor`, `canvas-map`). |
| **Datos de ejemplo** | `app/Data` | Proveedores de datos desacoplados de las vistas (`MenuConfig`, `KanbanData`, `ConfigurationData`, `PermissionData`, `ProductData`, `UserData`, `TreeData`, etc.). |

Para el detalle completo de contratos y reglas de arquitectura, revisa [`ARCHITECTURE.md`](./ARCHITECTURE.md).

---

## Características destacadas

- **Loader global animado de marca:** Transición suave entre páginas con el emblema animado de San Gabán y prevención de saltos del sidebar al cargar.
- **Toasts animados:** Notificaciones globales (`window.$toast`) con animación de entrada/salida, icono semántico y barra de progreso sincronizada.
- **PickList interactivo:** Selección dual con filtros, checkboxes opcionales, reordenamiento dentro de la misma lista y arrastre entre listas en la posición exacta.
- **Paleta de comandos (`Ctrl + K`):** Navegación rápida por teclado a todas las rutas del panel.
- **Modo oscuro persistente:** Aplicado antes del primer pintado para evitar parpadeos (*FOUC*).
- **Módulos listos para extender:** Dashboard eCommerce, Kanban Board, Form Stepper con OTP, Panel de Configuración multi-pestaña con exportación JSON, Data Tables, Tree / Tree Table, Calendario y Editor enriquecido.

---

## Comandos útiles

```bash
# Verificación de tipos TypeScript (modo estricto)
npm run typecheck

# Compilación de assets para producción
npm run build

# Pruebas PHPUnit (rutas, componentes base/shared y proveedores de datos)
php artisan test

# Pruebas E2E con Playwright
npm run test:e2e

# Apuntar Playwright a otro host local
E2E_BASE_URL=http://127.0.0.1:8000 npm run test:e2e
```

---

## Convención de commits

Este repositorio utiliza [Conventional Commits](https://www.conventionalcommits.org/):

- `feat(scope): ...` — nuevas funcionalidades o componentes
- `fix(scope): ...` — correcciones de errores
- `refactor(scope): ...` — mejoras internas sin cambiar comportamiento
- `test(scope): ...` — pruebas unitarias, feature o E2E
- `docs(scope): ...` — documentación
- `chore(scope): ...` — dependencias, configuración o tareas de mantenimiento

---

## Licencia

Este proyecto se distribuye bajo licencia [MIT](https://opensource.org/licenses/MIT).
