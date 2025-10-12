<?php
/**
 * main.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

use yii\console\controllers\MigrateController;
$config = require dirname(__DIR__, 2).'/common/config/common.php';

$config['basePath'] = dirname(__DIR__);
$config['id'] = 'blackcube/console';
$config['name'] = 'Blackcube console application';
$config['aliases']['@webroot'] = dirname(__DIR__, 2).'/www';

$config['controllerNamespace'] = 'console\controllers';

$config['controllerMap'] = [
    'migrate' => [
        'class' => MigrateController::class,
        'migrationNamespaces' => [
        ],
        'migrationPath' => [
            '@app/migrations',
            //'@yii/caching/migrations',
        ]
    ],
];
// $config['params'] = [];

return $config;
