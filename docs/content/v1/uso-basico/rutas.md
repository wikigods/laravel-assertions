---
title: Rutas
weight: 1
---

Comprueban si una ruta con nombre está registrada (`Route::has()`).

```php
$this->assertRouteRegistered('posts.index');
$this->assertRouteNotRegistered('admin.posts.destroy');
```

| Método | Argumentos |
|---|---|
| `assertRouteRegistered` | `string $name, string $message = ''` |
| `assertRouteNotRegistered` | `string $name, string $message = ''` |

Mensajes al fallar:

```
The [admin.posts.destroy] route should be registered.
The [posts.index] route should not be registered.
```

Útil para comprobar que una ruta solo existe con un feature activo:

```php
config(['features.blog' => false]);

$this->assertRouteNotRegistered('blog.index');
```
