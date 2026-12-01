---
title: Clases
weight: 2
---

Comprueban si una clase usa un trait. Aceptan el nombre de la clase o una instancia.

```php
$this->assertClassUsesTrait(SoftDeletes::class, Post::class);
$this->assertClassUsesTrait(HasApiTokens::class, $user);
$this->assertClassNotUsesTrait(HasUuids::class, Post::class);
```

| Método | Argumentos |
|---|---|
| `assertClassUsesTrait` | `string $trait, object\|string $class, string $message = ''` |
| `assertClassNotUsesTrait` | `string $trait, object\|string $class, string $message = ''` |

Se usa `class_uses_recursive()`, así que también cuentan:

- los traits de las clases padre (`FeaturedPost extends Post` usa `SoftDeletes`);
- los traits que usa otro trait (`HasSlug` usa `GeneratesSlugs`).

> [!NOTE]
> `class_uses()` de PHP solo devuelve los traits declarados en la propia clase. Por eso una versión hecha con `assertArrayHasKey($trait, class_uses($class))` falla con los traits heredados.

Mensaje al fallar:

```
App\Models\Post must use the Illuminate\Database\Eloquent\Concerns\HasUuids trait.
```
