---
title: Broadcasting
weight: 5
---

Comprueban eventos que implementan `ShouldBroadcast`. Si el evento no lo implementa, fallan con:

```
App\Events\OrderShipped must implement ShouldBroadcast.
```

```php
Broadcast::shouldReceive('socket')->andReturn('socket-id');

$event = new OrderShipped($order);

$this->assertDontBroadcastToCurrentUser($event);
$this->assertEventChannelType('private', $event);
$this->assertEventChannelName('orders.1', $event);
```

| Método | Argumentos |
|---|---|
| `assertDontBroadcastToCurrentUser` | `object $event, string $socketId = 'socket-id', string $message = ''` |
| `assertEventChannelType` | `ChannelType\|string $channelType, object $event, string $message = ''` |
| `assertEventChannelName` | `string $channelName, object $event, string $message = ''` |

## assertDontBroadcastToCurrentUser

Comprueba que el evento llamó a `dontBroadcastToCurrentUser()` en el constructor. Ese método guarda en `$event->socket` lo que devuelve `Broadcast::socket()`, así que hay que simularlo **antes** de crear el evento:

```php
Broadcast::shouldReceive('socket')->andReturn('socket-id');
```

Si usas otro valor, pásalo como segundo argumento.

```
The App\Events\OrderShipped event must call dontBroadcastToCurrentUser() in the constructor.
```

## assertEventChannelType

Comprueba que el evento emite en al menos un canal del tipo indicado:

| Tipo | Clase |
|---|---|
| `public` | `Illuminate\Broadcasting\Channel` |
| `private` | `Illuminate\Broadcasting\PrivateChannel` |
| `presence` | `Illuminate\Broadcasting\PresenceChannel` |
| `encrypted` | `Illuminate\Broadcasting\EncryptedPrivateChannel` |

También acepta el enum `Wikigods\LaravelAssertions\Support\ChannelType`:

```php
$this->assertEventChannelType(ChannelType::Presence, $event);
```

La clase se compara exactamente: un `PrivateChannel` no cuenta como `public` aunque extienda `Channel`.

```
The App\Events\OrderShipped event must broadcast on a public channel.
```

## assertEventChannelName

Comprueba que el evento emite en un canal con ese nombre. Puedes escribirlo con o sin el prefijo que agrega Laravel:

```php
// broadcastOn(): new PrivateChannel('orders.1')
$this->assertEventChannelName('orders.1', $event);
$this->assertEventChannelName('private-orders.1', $event);
```

```
The App\Events\OrderShipped event must broadcast on the [orders.2] channel, it broadcasts on [private-orders.1].
```

> [!TIP]
> `broadcastOn()` puede devolver un canal, un array de canales o nombres como texto (canales públicos). Las aserciones aceptan cualquiera de esas formas.
