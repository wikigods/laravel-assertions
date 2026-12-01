---
title: Instalación
weight: 3
---

Instala el paquete con Composer como dependencia de desarrollo:

```bash
composer require wikigods/laravel-assertions --dev
```

El service provider se registra automáticamente. Solo carga las traducciones de los mensajes.

Agrega el trait `LaravelAssertions` al `TestCase` de tu aplicación:

```php
namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Wikigods\LaravelAssertions\LaravelAssertions;

abstract class TestCase extends BaseTestCase
{
    use LaravelAssertions;
}
```

Si solo necesitas un grupo, usa su trait:

| Trait | |
|---|---|
| `Concerns\AssertsRoutes` | [Rutas](uso-basico/rutas.md) |
| `Concerns\AssertsClasses` | [Clases](uso-basico/clases.md) |
| `Concerns\AssertsModels` | [Modelos](uso-basico/modelos.md) |
| `Concerns\AssertsRelationships` | [Relaciones](uso-basico/relaciones.md) |
| `Concerns\AssertsBroadcasting` | [Broadcasting](uso-basico/broadcasting.md) |
| `Concerns\AssertsViews` | [Vistas](uso-basico/vistas.md) |

Todos están en el namespace `Wikigods\LaravelAssertions`.

> [!NOTE]
> Los métodos son `public static`, como los de PHPUnit. Se pueden llamar con `$this->` o con `static::`.

## Si ya tenías estas aserciones

Si tu `TestCase` ya define métodos con el mismo nombre, los tuyos tienen prioridad sobre los del trait. Bórralos para usar los del paquete y revisa el orden de los argumentos:

| Antes | Ahora |
|---|---|
| `assertRouteKeyName(Post::class, 'slug')` | `assertRouteKeyName('slug', Post::class)` |
| `assertCasts(Post::class, [...])` | `assertCasts([...], Post::class)` |
| `assertAppends(Post::class, [...])` | `assertAppends([...], Post::class)` |
| `assertViewIs('posts.index')` | `assertViewExists('posts.index')` |
