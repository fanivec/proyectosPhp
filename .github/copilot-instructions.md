# Copilot instructions for sis_asistencia

Quick orientation (big picture)
- This is a small PHP web app (no framework) for tracking attendance. Root entrypoints:
  - `index.php` — public landing page.
  - `vista/login/login.php` — login UI used by controllers.
  - Views live under `vista/` (subfolders like `layout/`) and are plain PHP+HTML files.
  - Controllers are procedural PHP under `controlador/` (e.g. `login.php`, `controlador_cerrar_sesion.php`).
  - Database connection is `modelo/conexion.php` (mysqli, hard-coded credentials, DB: `sis_asistencia`).
  - Static assets are under `public/` (CSS, JS, fonts, images). Many view templates reference assets with relative paths like `../public/...`.

Important patterns and conventions
- No composer, no autoloading: files are included/required manually and controllers expect `$conexion` from `modelo/conexion.php` to exist.
- Session usage: controllers use `session_start()` and set `$_SESSION["nombre"]` and `$_SESSION["apellido"]`. Topbar layout reads these directly.
- Authentication pattern: `controlador/login.php` runs a simple SQL query against `usuario` and compares MD5(password). Example: `$sql=$conexion->query(" select * from usuario where usuario='$usuario' and password='$password' ");` — note direct interpolation (SQL injection risk) and MD5 hashing are project realities you must work with when modifying authentication flows.
- Logout: `controlador/controlador_cerrar_sesion.php` calls `session_destroy()` and redirects to `/sis_asistencia/vista/login/login.php`.
- UI composition: `vista/layout/topbar.php`, `vista/layout/sidebar.php`, `vista/layout/footer.php` are included in pages to build the shell. Sidebar contains navigation links that are static and use relative URLs (update them when adding pages).

Local dev / run steps (explicit)
- This project runs on a LAMP/XAMPP-style PHP server. On the developer machine (Windows):
  1. Ensure XAMPP Apache+MySQL running.
  2. Place the repo at `C:\xampp\htdocs\sis_asistencia` (this is already the current path).
  3. Visit the app in a browser: `http://localhost/sis_asistencia/index.php` or `http://localhost/sis_asistencia/vista/login/login.php`.
 4. Database: import or use a local MySQL database named `sis_asistencia`; connection parameters are in `modelo/conexion.php`.

Debugging & quick checks
- Turn on PHP errors temporarily if needed: add `ini_set('display_errors',1); error_reporting(E_ALL);` at top of the entrypoint you are testing.
- Check session variables by inspecting `$_SESSION` in a controller or the topbar template.
- Asset problems: verify relative paths from the current view (many templates use `../public/...`). If CSS/JS 404, adjust path depth.

Integration points & external deps
- Relies on client-side libs included in `public/`: Bootstrap (v4 and v5 folders exist), DataTables, FontAwesome, PNotify, SweetAlert, and Google Charts.
- Database: MySQL accessed via mysqli in `modelo/conexion.php`.

When you add a new page
1. Create view under `vista/` (or a new subfolder), follow existing layout by including header/topbar/sidebar/footer.
2. If server-side logic is needed, add a file under `controlador/` and keep it procedural: `session_start()` if you need session data and expect `$conexion` to be available (include `modelo/conexion.php` early if not already included by the caller).
3. Update `vista/layout/sidebar.php` to add navigation links.
4. Put CSS/JS in `public/` and reference them with relative paths consistent with the calling view's folder depth.

Security notes (what exists now)
- Passwords are hashed with MD5 in the current codebase; SQL queries are built via string interpolation. These are discoverable implementation details (not a directive to change them silently).

Files to reference when coding or debugging
- `index.php` — landing page and asset path examples
- `controlador/login.php` — login flow, SQL usage, session variables
- `controlador/controlador_cerrar_sesion.php` — logout redirect pattern
- `modelo/conexion.php` — DB connection host/user/pass/database and charset
- `vista/layout/{topbar.php,sidebar.php,footer.php}` — layout composition and common UI patterns

If something is unclear
- Ask for the specific page or controller to inspect; include the path and a small description of the desired behavior (e.g., "add attendance recording endpoint that writes to `asistencia` table").

End of instructions — please review and tell me which parts you want more detail on (DB schema, common SQL tables, or where forms submit to).
