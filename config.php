<?php

declare(strict_types=1);

return [
    'type' => ['Plugin'],
    'title' => __d('baser_core', 'メンテナンス制御'),
    'description' => __d('baser_core', 'メンテナンス画面の表示設定を行うプラグインです。'),
    'author' => 'Ryo',
    'url' => 'https://www.ryoblog.net',
    'installMessage' => '',
    'adminLink' => [
        'plugin' => 'Maintenance',
        'controller' => 'Maintenance',
        'action' => 'config'
    ],
];
