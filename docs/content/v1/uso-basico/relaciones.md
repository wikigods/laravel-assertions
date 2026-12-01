---
title: Relaciones
weight: 4
---

Comprueban que un modelo define una relación Eloquent. Revisan, en este orden:

1. que el método existe;
2. que devuelve el tipo de relación esperado;
3. que apunta al modelo relacionado;
4. en las relaciones *through*, el modelo intermedio;
5. las claves que indiques (las que dejes en `null` no se comprueban).

No consultan la base de datos: crean una instancia del modelo y leen la configuración de la relación.

```php
$this->assertBelongsTo(Post::class, 'author', User::class, 'user_id');
$this->assertHasMany(User::class, 'posts', Post::class);
$this->assertBelongsToMany(User::class, 'roles', Role::class, 'role_user');
$this->assertHasManyThrough(Country::class, 'posts', Post::class, User::class);
```

El primer argumento acepta el nombre de la clase o una instancia. Todas aceptan `string $message = ''` al final.

## assertBelongsTo

```php
assertBelongsTo($model, string $relation, string $related, ?string $foreignKey = null, ?string $ownerKey = null)
```

```php
// public function author(): BelongsTo
// {
//     return $this->belongsTo(User::class, 'user_id');
// }

$this->assertBelongsTo(Post::class, 'author', User::class, 'user_id', 'id');
```

## assertHasOne

```php
assertHasOne($model, string $relation, string $related, ?string $foreignKey = null, ?string $localKey = null)
```

```php
$this->assertHasOne(User::class, 'phone', Phone::class, 'user_id');
```

## assertHasMany

```php
assertHasMany($model, string $relation, string $related, ?string $foreignKey = null, ?string $localKey = null)
```

```php
$this->assertHasMany(User::class, 'posts', Post::class, 'user_id', 'id');
```

## assertBelongsToMany

```php
assertBelongsToMany($model, string $relation, string $related, ?string $table = null, ?string $foreignPivotKey = null, ?string $relatedPivotKey = null)
```

```php
$this->assertBelongsToMany(User::class, 'roles', Role::class, 'role_user', 'user_id', 'role_id');
```

## assertHasOneThrough

```php
assertHasOneThrough($model, string $relation, string $related, string $through, ?string $firstKey = null, ?string $secondKey = null)
```

```php
// public function carOwner(): HasOneThrough
// {
//     return $this->hasOneThrough(Owner::class, Car::class);
// }

$this->assertHasOneThrough(Mechanic::class, 'carOwner', Owner::class, Car::class, 'mechanic_id', 'car_id');
```

`$firstKey` es la clave foránea en el modelo intermedio y `$secondKey`, la del modelo final, igual que en `hasOneThrough()`.

## assertHasManyThrough

```php
assertHasManyThrough($model, string $relation, string $related, string $through, ?string $firstKey = null, ?string $secondKey = null)
```

```php
$this->assertHasManyThrough(Country::class, 'posts', Post::class, User::class, 'country_id', 'user_id');
```

## Argumentos con nombre

Para comprobar solo una clave que no es la primera, usa argumentos con nombre:

```php
$this->assertHasManyThrough(Country::class, 'posts', Post::class, User::class, secondKey: 'author_id');
```

## Mensajes al fallar

```
The User model does not define the comments() relationship.
User::posts() must be a HasOne relationship, HasMany given.
Post::author() must be related to App\Models\Role, App\Models\User given.
Country::posts() must go through App\Models\Phone, App\Models\User given.
Post::author() foreign key must be [author_id], [user_id] given.
User::roles() pivot table must be [users_roles], [role_user] given.
```

> [!NOTE]
> El tipo se compara con `instanceof`. Una relación propia que extienda `HasMany` cuenta como `HasMany`. `MorphToMany` extiende `BelongsToMany`, así que también pasa `assertBelongsToMany`.
