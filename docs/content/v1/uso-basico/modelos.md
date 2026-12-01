---
title: Modelos
weight: 3
---

Comprueban la configuración de un modelo Eloquent. Aceptan el nombre de la clase o una instancia.

```php
$this->assertRouteKeyName('slug', Post::class);

$this->assertCasts([
    'id' => 'int',
    'published_at' => 'datetime',
    'is_featured' => 'boolean',
], Post::class);

$this->assertAppends(['excerpt'], Post::class);

$this->assertIsUuid(Document::factory()->create());
```

| Método | Argumentos |
|---|---|
| `assertRouteKeyName` | `string $expected, Model\|string $model, string $message = ''` |
| `assertCasts` | `array $expected, Model\|string $model, string $message = ''` |
| `assertAppends` | `array $expected, Model\|string $model, string $message = ''` |
| `assertIsUuid` | `Model $model, string $message = ''` |

## assertRouteKeyName

Compara `getRouteKeyName()`.

```
The Post model route key name must be [id], [slug] given.
```

## assertCasts

Compara `getCasts()` con el array esperado. El orden de las claves no importa.

`getCasts()` incluye el cast de la clave primaria en los modelos autoincrementales (`'id' => 'int'`) y el de `deleted_at` si el modelo usa `SoftDeletes`.

Al fallar, PHPUnit muestra el diff:

```
The Post model casts do not match the expected casts.
--- Expected
+++ Actual
@@ @@
 Array (
-    'published_at' => 'date'
+    'published_at' => 'datetime'
```

## assertAppends

Compara `getAppends()`. Aquí el orden sí importa, porque es una lista. También muestra el diff.

## assertIsUuid

Comprueba que **el valor** de la clave primaria (`getKey()`) es un UUID válido. Necesita una instancia con la clave asignada: creada con una factory, o guardada si usa `HasUuids`.

```
The Document model id must be a valid UUID, NULL given.
```

> [!WARNING]
> Comprobar `Str::isUuid($model->getKeyName())` no sirve: `getKeyName()` devuelve el nombre de la columna (`id`), no su valor.
