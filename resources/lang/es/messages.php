<?php

return [
    'route' => [
        'registered' => 'La ruta [:route] debería estar registrada.',
        'not_registered' => 'La ruta [:route] no debería estar registrada.',
    ],

    'class' => [
        'uses_trait' => ':class debe usar el trait :trait.',
        'not_uses_trait' => ':class no debe usar el trait :trait.',
    ],

    'model' => [
        'route_key_name' => 'El route key name del modelo :class debe ser [:expected], se obtuvo [:actual].',
        'casts' => 'Los casts del modelo :class no coinciden con los esperados.',
        'appends' => 'Los appends del modelo :class no coinciden con los esperados.',
        'uuid' => 'La clave :key del modelo :class debe ser un UUID válido, se obtuvo :value.',
    ],

    'relation' => [
        'missing' => 'El modelo :class no define la relación :relation().',
        'type' => ':method() debe ser una relación :expected, se obtuvo :actual.',
        'related' => ':method() debe relacionarse con :expected, se obtuvo :actual.',
        'through' => ':method() debe pasar por :expected, se obtuvo :actual.',
        'key' => 'La :key de :method() debe ser [:expected], se obtuvo [:actual].',
    ],

    'keys' => [
        'foreign_key' => 'clave foránea',
        'owner_key' => 'clave del propietario',
        'local_key' => 'clave local',
        'table' => 'tabla pivote',
        'foreign_pivot_key' => 'clave foránea del pivote',
        'related_pivot_key' => 'clave relacionada del pivote',
        'first_key' => 'primera clave',
        'second_key' => 'segunda clave',
        'second_local_key' => 'segunda clave local',
    ],

    'broadcast' => [
        'should_broadcast' => ':event debe implementar ShouldBroadcast.',
        'dont_broadcast_to_current_user' => 'El evento :event debe llamar a dontBroadcastToCurrentUser() en el constructor.',
        'channel_type' => 'El evento :event debe emitirse en un canal :type.',
        'channel_name' => 'El evento :event debe emitirse en el canal [:channel], se emite en [:actual].',
    ],

    'view' => [
        'exists' => 'La vista [:view] debería existir.',
        'not_exists' => 'La vista [:view] no debería existir.',
    ],
];
