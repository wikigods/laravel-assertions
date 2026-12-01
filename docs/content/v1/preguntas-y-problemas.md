---
title: Preguntas y problemas
weight: 4
---

¿Encontraste un error o tienes una idea? Abre un issue en [GitHub](https://github.com/wikigods/laravel-assertions/issues).

## ¿Las aserciones de relaciones consultan la base de datos?

No. Crean una instancia del modelo, llaman al método de la relación y leen su configuración. Funcionan sin migraciones ni `RefreshDatabase`.

## ¿Por qué `assertViewExists` y no `assertViewIs`?

En Laravel, `$response->assertViewIs('posts.index')` comprueba qué vista devolvió una respuesta. `assertViewExists` solo comprueba que el archivo de la vista existe, sin hacer ninguna petición.

## `assertDontBroadcastToCurrentUser` siempre falla

`dontBroadcastToCurrentUser()` guarda el socket que devuelve `Broadcast::socket()`. En los tests no hay socket, así que hay que simularlo antes de crear el evento:

```php
Broadcast::shouldReceive('socket')->andReturn('socket-id');

$this->assertDontBroadcastToCurrentUser(new OrderShipped($order));
```

## `assertCasts` falla por el `id`

`getCasts()` incluye el cast de la clave primaria en los modelos autoincrementales (`'id' => 'int'`), igual que en Laravel. Inclúyelo en el array esperado.

## ¿Puedo usarlas sin Laravel?

Las de clases y modelos sí, en cualquier `PHPUnit\Framework\TestCase`. Las de rutas y vistas necesitan la aplicación. Sin aplicación los mensajes salen en inglés.
