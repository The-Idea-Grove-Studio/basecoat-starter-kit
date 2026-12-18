<h1 align="center">Basecoat Starter Kit</h1>

<p align="center">
  <a href="https://basecoatui.com" title="Basecoat UI">
    <img src="https://basecoatui.com/assets/favicon.svg" alt="Basecoat UI" height="48">
  </a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://laravel.com/docs" title="Laravel">
    <img src="https://cdn.simpleicons.org/laravel" alt="Laravel" height="48">
  </a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://livewire.laravel.com/docs" title="Livewire">
    <img src="https://cdn.simpleicons.org/livewire" alt="Livewire" height="48">
  </a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://inertiajs.com" title="Inertia.js">
    <img src="https://cdn.simpleicons.org/inertia" alt="Inertia.js" height="48">
  </a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://vuejs.org" title="Vue.js">
    <img src="https://cdn.simpleicons.org/vuedotjs" alt="Vue.js" height="48">
  </a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://react.dev" title="React">
    <img src="https://cdn.simpleicons.org/react" alt="React" height="48">
  </a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://tailwindcss.com/docs" title="Tailwind CSS">
    <img src="https://cdn.simpleicons.org/tailwindcss" alt="Tailwind CSS" height="48">
  </a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://vite.dev" title="Vite">
    <img src="https://cdn.simpleicons.org/vite" alt="Vite" height="48">
  </a>
</p>

A Composer installer package that scaffolds a complete **Laravel 13 starter kit** built with **[Basecoat UI](https://basecoatui.com)** into an existing Laravel application.

It provides an interactive `php artisan basecoat:install` flow with four frontend stacks, full authentication, an application shell, a dashboard, and a component showcase — all using native Basecoat markup and the eight official Basecoat styles.

## Features

- **Four stacks:** Blade, Livewire 4, Inertia + Vue 3, and Inertia + React 19.
- **Complete authentication:** registration, login, logout, email verification, forgot password, and password reset.
- **Settings pages:** update profile and change password.
- **Application shell:** responsive Basecoat sidebar, top bar, user menu, and theme switcher.
- **Dashboard and component showcase:** ready-to-explore Basecoat examples at `/components`.
- **Eight Basecoat styles:** `vega`, `nova`, `maia`, `lyra`, `mira`, `luma`, `sera`, and `rhea`.
- **Style switching:** change the imported Basecoat style at any time with `php artisan basecoat:style <style>`.
- **No UI wrapper layer:** uses Basecoat native classes and markup, inline Lucide SVGs, and no icon or font packages.

## Requirements

- PHP **8.3+**
- Laravel **13**
- Composer
- Node.js and npm (for installing frontend dependencies and building Vite assets)

The installer expects a standard Laravel 13 application with `package.json`, `resources/css/app.css`, `resources/js/app.js` (or `.jsx`), `routes/web.php`, and `app/Models/User.php`.

## Installation

Install the package as a development dependency:

```bash
composer require --dev ideagrovestudio/basecoat-starter
```

Run the interactive installer:

```bash
php artisan basecoat:install
```

The installer validates your Laravel 13 prerequisites, asks for a stack and Basecoat style, prints the exact dependency commands, and asks for confirmation before installing them. After dependencies are installed, it writes the starter files and prints the remaining setup steps.

For a non-interactive installation:

```bash
php artisan basecoat:install --stack=blade --style=vega --no-interaction
```

Then finish the setup:

```bash
php artisan migrate
npm run build
php artisan serve
```

## Stacks

| Stack | Option | Frontend |
| --- | --- | --- |
| Blade | `blade` | Laravel Blade |
| Livewire | `livewire` | Livewire 4 full-page components |
| Inertia + Vue 3 | `inertia-vue` | Inertia 3 + Vue 3 |
| Inertia + React | `inertia-react` | Inertia 3 + React 19 |

## Styles

Available Basecoat styles:

`vega`, `nova`, `maia`, `lyra`, `mira`, `luma`, `sera`, `rhea`

Switch style after installation:

```bash
php artisan basecoat:style vega
```

Or run `php artisan basecoat:style` without an argument to choose interactively. Rebuild your assets afterward:

```bash
npm run build
```

## Commands

### `php artisan basecoat:install`

Scaffolds the starter kit into the current Laravel 13 application.

| Option | Description |
| --- | --- |
| `--stack=` | Stack to install: `blade`, `livewire`, `inertia-vue`, or `inertia-react` |
| `--style=` | Basecoat style: `vega`, `nova`, `maia`, `lyra`, `mira`, `luma`, `sera`, or `rhea` |
| `--force` | Overwrite conflicting starter files and replace conflicting routes |
| `--composer=global` | Composer binary path when not using the global `composer` command |

### `php artisan basecoat:style {style?}`

Updates the Basecoat style imported in `resources/css/app.css`. Prompts for a style when omitted interactively.

## Included Routes

| Route | Purpose |
| --- | --- |
| `/` | Redirects to `dashboard` or `login` based on authentication |
| `/login`, `/register`, `/forgot-password`, `/reset-password/{token}` | Guest authentication pages |
| `/verify-email` | Email verification notice |
| `/dashboard` | Authenticated dashboard |
| `/components` | Basecoat component showcase |
| `/settings/profile` | Update profile |
| `/settings/password` | Change password |

Inertia stacks use the page component paths `auth/Login`, `auth/Register`, `auth/ForgotPassword`, `auth/ResetPassword`, `auth/VerifyEmail`, `settings/Profile`, `settings/Password`, `dashboard`, and `showcase`.

## Important

- **This is an installer, not a Laravel application skeleton.** Run it inside an existing Laravel 13 application. A fresh Laravel 13 app is the recommended starting point.
- **It modifies existing application files.** The installer patches `resources/css/app.css`, the JavaScript entry file, `routes/web.php`, `app/Models/User.php`, and — for Inertia stacks — `bootstrap/app.php` and `vite.config.ts`. For Inertia stacks it also creates `routes/auth.php`.
- **Conflicts abort before any writes.** Existing starter-owned files, conflicting routes, or missing patch anchors stop the plan before dependency installation or file writing. Use `--force` to overwrite conflicting starter files and replace `routes/web.php` / `routes/auth.php` when appropriate.
- **`--force` is still targeted.** It replaces starter-owned files and route files only; it never deletes unrelated application files.
- **Declining the dependency prompt writes nothing.** If you answer “No” to *Install these dependencies now?*, the installer exits without installing packages or writing starter files.
- **Dependency failures stop the scaffold.** If an npm or Composer dependency command fails, the installer stops before writing starter files, but the dependency manifests (`composer.json`, `package.json`, lock files) may already have changed.
- **Network access is required.** The installer runs `npm install` and, for Livewire/Inertia stacks, `composer require`, so the machine needs access to npm and Packagist.
- **No uninstall command is included.** Use version control or a backup before installing so you can review and revert changes.
- **Inertia Vue and Inertia React cannot coexist.** The installer checks installed Inertia packages and requires the matching stack option.
- **Theme preference is stored in the browser.** The light/dark theme toggle persists via `localStorage` (`themeMode`).
- **Rebuild assets after switching styles.** `basecoat:style` only updates the CSS import in `resources/css/app.css`; run `npm run build` or your Vite dev server.
- **Not affiliated with Basecoat UI or Laravel.** This is a community starter installer. See the credits and links below for the upstream projects.

## Links

- [Basecoat UI documentation](https://basecoatui.com)
- [Basecoat UI GitHub repository](https://github.com/hunvreus/basecoat)
- [Ronan Berder (Basecoat UI creator) on GitHub](https://github.com/hunvreus)
- [Laravel documentation](https://laravel.com/docs)
- [Livewire documentation](https://livewire.laravel.com/docs)
- [Inertia.js documentation](https://inertiajs.com)
- [Vue.js documentation](https://vuejs.org)
- [React documentation](https://react.dev)
- [Tailwind CSS documentation](https://tailwindcss.com/docs)
- [Vite documentation](https://vite.dev)

## Credits

- **Basecoat UI** was created by **[Ronan Berder](https://github.com/hunvreus)** ([@hunvreus](https://github.com/hunvreus)) and is maintained at [basecoatui.com](https://basecoatui.com) and [github.com/hunvreus/basecoat](https://github.com/hunvreus/basecoat). Basecoat’s CSS and component styles are what this starter kit is built on.
- **Laravel**, **Livewire**, **Inertia.js**, **Vue.js**, **React**, **Tailwind CSS**, and **Vite** are the work of their respective creators and contributors.

## License

This package is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
