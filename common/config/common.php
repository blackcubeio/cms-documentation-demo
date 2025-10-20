<?php
/**
 * common.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */


use app\components\Mailer;
use blackcube\core\actions\SitemapAction;
use blackcube\core\components\Flysystem;
use blackcube\core\components\FlysystemLocal;
use blackcube\core\components\FlysystemAwsS3;
use webapp\assets\TarteAuCitronAsset;
use webapp\assets\TarteAuCitronMatomoAsset;
use yii\db\Connection;
use yii\caching\DummyCache;
use yii\caching\DbCache;
use yii\db\mysql\Schema as MysqSchema;
use yii\db\pgsql\Schema as PgsqlSchema;
use yii\log\FileTarget;
use yii\log\SyslogTarget;
use yii\redis\Connection as RedisConnection;
use yii\redis\Cache as RedisCache;
use yii\caching\CacheInterface;


$config = [
    'sourceLanguage' => 'en',
    'language' => 'fr',
    'timezone' => 'Europe/Paris',
    'extensions' => require dirname(__DIR__, 2) . '/vendor/yiisoft/extensions.php',
    'basePath' => dirname(__DIR__),
    'aliases' => [
        '@approot' => dirname(__DIR__, 2),
        '@app' => dirname(__DIR__) . '/',
        '@webapp' => dirname(__DIR__, 2) . '/webapp',
        '@console' => dirname(__DIR__, 2) . '/console',
        '@data' => dirname(__DIR__, 2) . '/data',
    ],
    'vendorPath' => dirname(__DIR__, 2) . '/vendor',
    'version' => getstrenv('APP_VERSION'),
    'container' => [
        'definitions' => [
            'sitemap.xml' => [
                'class' => SitemapAction::class,
                // 'additionalSitemapAlias' => '@app/config/sitemap.xml',
            ],
            TarteAuCitronAsset::class => [
                'class' => TarteAuCitronAsset::class,
            ],
            TarteAuCitronMatomoAsset::class => [
                'class' => TarteAuCitronMatomoAsset::class,
                'enabled' => getboolenv('MATOMO_ENABLED'),
                'url' => getstrenv('MATOMO_URL'),
                'siteId' => getintenv('MATOMO_SITE_ID'),
            ],
        ],
        'singletons' => [
            CacheInterface::class => DummyCache::class,
            Connection::class => [
                'charset' => 'utf8',
                'dsn' => getstrenv('DB_DRIVER').':host=' . getstrenv('DB_HOST') . ';port=' . getstrenv('DB_PORT') . ';dbname=' . getstrenv('DB_DATABASE'),
                'username' => getstrenv('DB_USER'),
                'password' => getstrenv('DB_PASSWORD'),
                'tablePrefix' => getstrenv('DB_TABLE_PREFIX'),
                'enableSchemaCache' => getboolenv('DB_SCHEMA_CACHE'),
                'schemaCacheDuration' => getintenv('DB_SCHEMA_CACHE_DURATION'),
            ],
            Flysystem::class => [
                'class' => FlysystemLocal::class,
                'path' => getstrenv('FILESYSTEM_LOCAL_PATH'),
            ],
        ]

    ],
    'bootstrap' => [
        'log',
        'blackcube',
        'bo',
    ],
    'modules' => [
        'blackcube' => [
            'class' => blackcube\core\Module::class,
            // 'cache' => 'cache',
        ],
        'bo' => [
            'class' => blackcube\admin\Module::class, //
            'adminTemplatesAlias' => '@app/admin',
            'additionalAssets' => [],
            'modules' => [
            ],
            // 'cache' => 'cache',
        ],
    ],
    'components' => [
        'db' => Connection::class,
        'cache' => CacheInterface::class,
        'fs' => Flysystem::class,
        'mailer' => [
            'class' => Mailer::class,
            'apiKey' => getstrenv('MAILJET_API_KEY'),
            'apiSecret' => getstrenv('MAILJET_API_SECRET'),
            // 'enabled' => getboolenv('MAILJET_ENABLED'),
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => FileTarget::class,
                    'levels' => YII_DEBUG ? ['error', 'warning', 'profile']:['error', 'warning'],
                    'maskVars' => [
                        '_SERVER.HTTP_AUTHORIZATION',
                        '_SERVER.PHP_AUTH_USER',
                        '_SERVER.PHP_AUTH_PW',
                        '_SERVER.DB_PASSWORD',
                        '_SERVER.REDIS_PASSWORD',
                        '_SERVER.FILESYSTEM_S3_SECRET',
                    ],
                ],
            ],
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => \yii\i18n\PhpMessageSource::class,
                    'basePath' => '@app/messages',
                    'sourceLanguage' => 'en',
                    'fileMap' => [
                        'app' => 'app.php',
                    ],
                ],
            ],
        ],
    ],
    'params' => [
    ],
];

if (getstrenv('DB_DRIVER') === 'pgsql') {
    $config['container']['singletons'][Connection::class]['schemaMap'] = [
        getstrenv('DB_DRIVER') => [
            'class' => getstrenv('DB_DRIVER') === 'pgsql' ? PgsqlSchema::class : MysqSchema::class,
            'defaultSchema' => getstrenv('DB_SCHEMA')
        ]
    ];
}

if (getboolenv('SYSLOG_ENABLED') === true) {
    $config['components']['log']['targets'][] = [
        'class' => SyslogTarget::class,
        'enabled' => getboolenv('SYSLOG_ENABLED'),
        'levels' => YII_DEBUG ? ['error', 'warning', 'profile']:['error', 'warning'],
        'identity' => getstrenv('SYSLOG_IDENTITY'),
        'maskVars' => [
            '_SERVER.HTTP_AUTHORIZATION',
            '_SERVER.PHP_AUTH_USER',
            '_SERVER.PHP_AUTH_PW',
            '_SERVER.DB_PASSWORD',
            '_SERVER.REDIS_PASSWORD',
            '_SERVER.FILESYSTEM_S3_SECRET',
        ],
    ];
}
if (getboolenv('REDIS_ENABLED')) {
    $config['container']['singletons'][RedisConnection::class] = [
        'class' => RedisConnection::class,
        'hostname' => getstrenv('REDIS_HOST'),
        'port' => getintenv('REDIS_PORT'),
        'database' => getintenv('REDIS_DATABASE'),
    ];
    $password = getstrenv('REDIS_PASSWORD');
    if ($password !== false && empty($password) === false) {
        $config['container']['singletons'][RedisConnection::class]['password'] = $password;
    }

    $config['container']['singletons'][CacheInterface::class] = [
        'class' => RedisCache::class,
        'redis' => RedisConnection::class
    ];
    $config['components']['redis'] = RedisConnection::class;

}
if (getstrenv('FILESYSTEM_TYPE') === 's3') {
    $config['container']['singletons'][Flysystem::class] = [
        'class' => FlysystemAwsS3::class,
        'key' => getstrenv('FILESYSTEM_S3_KEY'),
        'secret' => getstrenv('FILESYSTEM_S3_SECRET'),
        'bucket' => getstrenv('FILESYSTEM_S3_BUCKET'),
        'region' => getstrenv('FILESYSTEM_S3_REGION'),
        'version' => 'latest',
        'endpoint' => getstrenv('FILESYSTEM_S3_ENDPOINT'),
        'pathStyleEndpoint' => getboolenv('FILESYSTEM_S3_PATH_STYLE'),
    ];
    $config['components']['fs'] = Flysystem::class;
}

return $config;
