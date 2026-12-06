# Laravel Boilerplate

> An opinionated boilerplate for Laravel and Inertia, using Vue 3. Includes authentication, authorization
> and passkey support. PWA support is lightly integrated into the codebase as a starting point for a
> Laravel powered PWA.
>
> This boilerplate also houses a built-in user manager, role and permission manager, application settings
> manager, passkeys support, and custom `artisan` commands. It uses `element-plus` for the interface
> and `auto-imports` for most aspects of frontend development.
>
> Also included is a litany of different Laravel helpers, enums and traits, and frontend composables and
> components and custom error handling. All this (and much more) is included in an effort to make developing
> a Laravel and Inertia application much smoother.

## Setup

#### `php artisan app:install`

```bash
$ php artisan app:install
```

### Manual installation

```bash
$ cp .env.example .env
```

```bash
$ php artisan key:generate
```

```bash
$ php artisan storage:link
```

```bash
$ php artisan migrate:fresh --seed
```

### Default Admin Account

- email: `dummy@localhost`
- password: `password`

## Custom Commands

#### `php artisan app:build`
> Runs the application build process - with optional production asset bundling

```bash
$ php artisan app:build
```

#### `php artisan clear:inertia`
> Clears `storage/inertia-devtools`

```bash
$ php artisan clear:inertia

```

#### `php artisan clear:debugbar`
> Clears `storage/debugbar`

```bash
$ php artisan clear:debugbar
```

#### `php artisan clear:views`
> Clears `storage/framework/views`

```bash
$ php artisan clear:views
```

#### `php artisan optimize:all`
> Runs all the commands above, alongside `php artisan optimize:clear`

```bash
$ php artisan optimize:all
```
