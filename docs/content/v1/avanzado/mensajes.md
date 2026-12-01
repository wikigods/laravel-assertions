---
title: Mensajes y traducciones
weight: 2
---

## Mensaje propio

Como en PHPUnit, el último argumento de cada aserción es un mensaje que se muestra antes del mensaje del paquete:

```php
$this->assertRouteRegistered('admin.dashboard', 'El panel necesita el feature admin');
```

```
El panel necesita el feature admin
The [admin.dashboard] route should be registered.
```

## Idioma

Los mensajes se traducen con el idioma de la aplicación (`app.locale`). El paquete incluye inglés y español:

```php
app()->setLocale('es');

$this->assertBelongsTo(Post::class, 'author', User::class, 'author_id');
// La clave foránea de Post::author() debe ser [author_id], se obtuvo [user_id].
```

Si el idioma no está traducido se usa el de respaldo (`app.fallback_locale`) y, si tampoco está, el inglés.

## Publicar las traducciones

Para cambiar los textos o agregar otro idioma:

```bash
php artisan vendor:publish --tag=assertions-translations
```

Se copian en `lang/vendor/assertions/{locale}/messages.php`. Para un idioma nuevo, copia la carpeta `en` con el código del idioma y traduce los textos. Los marcadores (`:class`, `:route`, `:expected`...) se reemplazan al fallar.

## Sin Laravel

Si la aserción se ejecuta en un test de PHPUnit sin aplicación (por ejemplo, las de clases), los mensajes salen en inglés.
