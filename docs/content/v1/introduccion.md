---
title: Introducción
weight: 1
---

`wikigods/laravel-assertions` agrega aserciones para los tests de Laravel: rutas, traits, modelos, relaciones Eloquent, broadcasting y vistas.

```php
public function test_post_model(): void
{
    $this->assertClassUsesTrait(SoftDeletes::class, Post::class);
    $this->assertRouteKeyName('slug', Post::class);
    $this->assertBelongsTo(Post::class, 'author', User::class, 'user_id');
    $this->assertBelongsToMany(Post::class, 'tags', Tag::class, 'post_tag');
}
```

Están construidas igual que las aserciones de PHPUnit. Cada comprobación es una `Constraint` y los métodos `assert*` la evalúan con `assertThat()`. Por eso:

- Todas aceptan un último argumento `$message`, como `assertSame()` o `assertCount()`.
- Las que tienen sentido en negativo traen su par: `assertRouteNotRegistered`, `assertClassNotUsesTrait`, `assertViewNotExists`.
- Las constraints se pueden usar solas con `assertThat()` y combinar con los operadores de PHPUnit. Ver [Constraints](avanzado/constraints.md).
- El orden de los argumentos es el de PHPUnit: primero lo esperado, después lo que se comprueba.

Cuando una aserción falla, el mensaje dice qué no coincide:

```
Post::author() foreign key must be [author_id], [user_id] given.
```

Los mensajes siguen el idioma de la aplicación. Vienen en inglés y español. Ver [Mensajes y traducciones](avanzado/mensajes.md).

| Grupo | Aserciones |
|---|---|
| [Rutas](uso-basico/rutas.md) | `assertRouteRegistered`, `assertRouteNotRegistered` |
| [Clases](uso-basico/clases.md) | `assertClassUsesTrait`, `assertClassNotUsesTrait` |
| [Modelos](uso-basico/modelos.md) | `assertRouteKeyName`, `assertCasts`, `assertAppends`, `assertIsUuid` |
| [Relaciones](uso-basico/relaciones.md) | `assertBelongsTo`, `assertHasOne`, `assertHasMany`, `assertBelongsToMany`, `assertHasOneThrough`, `assertHasManyThrough` |
| [Broadcasting](uso-basico/broadcasting.md) | `assertDontBroadcastToCurrentUser`, `assertEventChannelType`, `assertEventChannelName` |
| [Vistas](uso-basico/vistas.md) | `assertViewExists`, `assertViewNotExists` |
