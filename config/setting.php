<?php
declare(strict_types=1);

return [
    'BcApp' => [
        'adminNavigation' => [
            'Plugins' => [
                'menus' => [
                    'Maintenance' => [
                        'title' => __d('baser_core', 'メンテナンス表示設定'),
                        'url' => [
                            'admin' => true,
                            'plugin' => 'Maintenance',
                            'controller' => 'Maintenance',
                            'action' => 'config'
                        ]
                    ]
                ]
            ]
        ]
    ]
];
