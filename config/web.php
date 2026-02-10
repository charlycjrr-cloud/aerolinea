<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'lOW_8kwwdlLDbRuN7jwAaw-xPn5LO47N',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
            
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                ['class' => 'yii\rest\UrlRule', 'controller' => 'aerolineas'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'aeropuertos'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'asientos'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'aviones'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'boletos'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'ciudades'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'clases-asientos'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'confirmmaciones'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'empleados'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'equipajes'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'estados'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'mantenimientos'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'paises'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'pasajeros'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'tiendas'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'usuarios'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'vuelos'],
                
            ],
        ],
        
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
