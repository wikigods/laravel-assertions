# Laravel-Assertions

[![Latest Version on Packagist](https://img.shields.io/packagist/v/wikigods/laravel-assertions.svg?style=flat-square)](https://packagist.org/packages/wikigods/laravel-assertions)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)
[![Tests](https://img.shields.io/github/actions/workflow/status/wikigods/laravel-assertions/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/wikigods/laravel-assertions/actions/workflows/tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/wikigods/laravel-assertions.svg?style=flat-square)](https://packagist.org/packages/wikigods/laravel-assertions)

| **Laravel** | **PHPUnit** | **laravel-assertions** |
|---|---|---|
| 13.x | 12.x | ^1.0 |

`wikigods/laravel-assertions` agrega aserciones para los tests de Laravel: rutas, traits, modelos, relaciones Eloquent, broadcasting y vistas.

Están construidas como las de PHPUnit: cada aserción es una `Constraint` y se llama con `assertThat()`. Aceptan un `$message` propio, tienen su versión negativa y se pueden combinar con los operadores de PHPUnit. Los mensajes de fallo se traducen según el idioma de la aplicación (inglés y español incluidos).

## Install

Instala el paquete con Composer como dependencia de desarrollo:

``` bash
composer require wikigods/laravel-assertions --dev
```

Agrega el trait a tu `TestCase`:

``` php
namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Wikigods\LaravelAssertions\LaravelAssertions;

abstract class TestCase extends BaseTestCase
{
    use LaravelAssertions;
}
```

Si solo necesitas una parte, usa el trait de ese grupo: `AssertsRoutes`, `AssertsClasses`, `AssertsModels`, `AssertsRelationships`, `AssertsBroadcasting` o `AssertsViews` (namespace `Wikigods\LaravelAssertions\Concerns`).

## Usage

``` php
public function test_post_model(): void
{
    $this->assertClassUsesTrait(SoftDeletes::class, Post::class);
    $this->assertRouteKeyName('slug', Post::class);
    $this->assertCasts(['id' => 'int', 'published_at' => 'datetime'], Post::class);

    $this->assertBelongsTo(Post::class, 'author', User::class, 'user_id');
    $this->assertHasMany(Post::class, 'comments', Comment::class);
    $this->assertBelongsToMany(Post::class, 'tags', Tag::class, 'post_tag');
}
```

Cuando una aserción falla, el mensaje dice exactamente qué no coincide:

```
Post::author() foreign key must be [author_id], [user_id] given.
```

| Grupo | Aserciones |
|---|---|
| Rutas | `assertRouteRegistered`, `assertRouteNotRegistered` |
| Clases | `assertClassUsesTrait`, `assertClassNotUsesTrait` |
| Modelos | `assertRouteKeyName`, `assertCasts`, `assertAppends`, `assertIsUuid` |
| Relaciones | `assertBelongsTo`, `assertHasOne`, `assertHasMany`, `assertBelongsToMany`, `assertHasOneThrough`, `assertHasManyThrough` |
| Broadcasting | `assertDontBroadcastToCurrentUser`, `assertEventChannelType`, `assertEventChannelName` |
| Vistas | `assertViewExists`, `assertViewNotExists` |

**Tip: el orden de los argumentos es el de PHPUnit: primero lo esperado y después el valor que se comprueba.**

## Documentation

La documentación completa está en [https://wikigods.github.io/laravel-assertions/](https://wikigods.github.io/laravel-assertions/).

## Testing

``` bash
composer test
```

## Changelog

Revisa el [CHANGELOG](CHANGELOG.md) para ver los cambios de cada versión.

## Credits

- [wikigods](https://github.com/wikigods)
- [All Contributors](../../contributors)

La documentación usa el tema [PrettyDocs](https://github.com/xriley/PrettyDocs-Theme) de Xiaoying Riley.

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
