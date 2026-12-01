<?php

return [
    'route' => [
        'registered' => 'The [:route] route should be registered.',
        'not_registered' => 'The [:route] route should not be registered.',
    ],

    'class' => [
        'uses_trait' => ':class must use the :trait trait.',
        'not_uses_trait' => ':class must not use the :trait trait.',
    ],

    'model' => [
        'route_key_name' => 'The :class model route key name must be [:expected], [:actual] given.',
        'casts' => 'The :class model casts do not match the expected casts.',
        'appends' => 'The :class model appends do not match the expected appends.',
        'uuid' => 'The :class model :key must be a valid UUID, :value given.',
    ],

    'relation' => [
        'missing' => 'The :class model does not define the :relation() relationship.',
        'type' => ':method() must be a :expected relationship, :actual given.',
        'related' => ':method() must be related to :expected, :actual given.',
        'through' => ':method() must go through :expected, :actual given.',
        'key' => ':method() :key must be [:expected], [:actual] given.',
    ],

    'keys' => [
        'foreign_key' => 'foreign key',
        'owner_key' => 'owner key',
        'local_key' => 'local key',
        'table' => 'pivot table',
        'foreign_pivot_key' => 'foreign pivot key',
        'related_pivot_key' => 'related pivot key',
        'first_key' => 'first key',
        'second_key' => 'second key',
        'second_local_key' => 'second local key',
    ],

    'broadcast' => [
        'should_broadcast' => ':event must implement ShouldBroadcast.',
        'dont_broadcast_to_current_user' => 'The :event event must call dontBroadcastToCurrentUser() in the constructor.',
        'channel_type' => 'The :event event must broadcast on a :type channel.',
        'channel_name' => 'The :event event must broadcast on the [:channel] channel, it broadcasts on [:actual].',
    ],

    'view' => [
        'exists' => 'The [:view] view should exist.',
        'not_exists' => 'The [:view] view should not exist.',
    ],
];
