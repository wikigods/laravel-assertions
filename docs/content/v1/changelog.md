---
title: Changelog
weight: 5
---

Todos los cambios importantes se documentan en el [CHANGELOG](https://github.com/wikigods/laravel-assertions/blob/main/CHANGELOG.md) del repositorio.

## 1.0.0 - 2026-11-30

### Added

- Trait `LaravelAssertions` con todas las aserciones, y un trait por grupo en `Concerns/`.
- Rutas: `assertRouteRegistered` y `assertRouteNotRegistered`.
- Clases: `assertClassUsesTrait` y `assertClassNotUsesTrait`. Detectan los traits de las clases padre y los traits usados por otros traits.
- Modelos: `assertRouteKeyName`, `assertCasts`, `assertAppends` (con diff al fallar) y `assertIsUuid`.
- Relaciones: `assertBelongsTo`, `assertHasOne`, `assertHasMany`, `assertBelongsToMany`, `assertHasOneThrough` y `assertHasManyThrough`. Comprueban el tipo, el modelo relacionado, el modelo intermedio y, si se indican, las claves. No ejecutan consultas.
- Broadcasting: `assertDontBroadcastToCurrentUser`, `assertEventChannelType` y `assertEventChannelName`. Aceptan eventos con uno o varios canales.
- Vistas: `assertViewExists` y `assertViewNotExists`.
- Constraints de PHPUnit utilizables con `assertThat()` y el operador `Not`, compatible también con `LogicalNot`.
- Mensajes de fallo traducibles en inglés y español, publicables con la etiqueta `assertions-translations`.
