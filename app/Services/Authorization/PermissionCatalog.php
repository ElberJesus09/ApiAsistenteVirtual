<?php

namespace App\Services\Authorization;

class PermissionCatalog
{
    public const ADMIN = 'admin';
    public const OPERATOR = 'operator';
    public const VIEWER = 'viewer';

    public const PERMISSIONS = [
        'knowledge.view',
        'knowledge.ingest',
        'knowledge.ask',
        'settings.manage',
    ];

    public const ROLE_PERMISSIONS = [
        self::ADMIN => self::PERMISSIONS,
        self::OPERATOR => [
            'knowledge.view',
            'knowledge.ingest',
            'knowledge.ask',
        ],
        self::VIEWER => [
            'knowledge.view',
            'knowledge.ask',
        ],
    ];
}
