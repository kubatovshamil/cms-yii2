<?php
$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'language' => 'ru-RU',
    'timeZone' => 'Europe/Moscow',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
			'baseUrl' => '',
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'Up-andA3mG7fKXi2cfHnsmz1aCcgcu9O',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\Admin',
            'enableAutoLogin' => false,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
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
            'suffix' => '/',
            'rules' => [
                'products/index' => 'products/index',
                'products/<collection>' => 'products/collections',
                'products/collection/<type>' => 'products/types',
                'products/collection/<type>/<collection>' => 'products/types-collection',

                'products-men/index' => 'products-men/index',
                'products-men/<collection>' => 'products-men/collections',
                'products-men/collection/<type>' => 'products-men/types',
                'products-men/collection/<type>/<collection>' => 'products-men/types-collection',

                'products-women/index' => 'products-woman/index',
                'products-woman/<collection>' => 'products-woman/collections',
                'products-woman/collection/<type>' => 'products-woman/types',
                'products-woman/collection/<type>/<collection>' => 'products-woman/types-collection',

                'products-children/index' => 'products-children/index',
                'products-children/<collection>' => 'products-children/collections',
                'products-children/collection/<type>' => 'products-children/types',
                'products-children/collection/<type>/<collection>' => 'products-children/types-collection',

                'products-boy/index' => 'products-boy/index',
                'products-boy/<collection>' => 'products-boy/collections',
                'products-boy/collection/<type>' => 'products-boy/types',
                'products-boy/collection/<type>/<collection>' => 'products-boy/types-collection',

                'products-girl/index' => 'products-girl/index',
                'products-girl/<collection>' => 'products-girl/collections',
                'products-girl/collection/<type>' => 'products-girl/types',
                'products-girl/collection/<type>/<collection>' => 'products-girl/types-collection',
                [
                    'class' => 'app\components\ProductUrl'
                ],
                [
                    'class' => 'app\components\StaticPagesUrl'
                ],
                [
                    'class' => 'app\components\CollectionsUrl'
                ],
                'cms/index' => 'cms/default/index',
                'cms/login' => 'cms/default/login',
                'cms/logout' => 'cms/default/logout'
            ],
        ],
    ],
    'modules' => [
        'cms' => [
            'class' => 'app\modules\cms\Module',
        ],
    ],
    'params' => $params,
    'on beforeRequest' => function () {
        $app = Yii::$app;
        $pathInfo = $app->request->pathInfo;
        if (!empty($pathInfo) && substr($pathInfo, -1) !== '/') {
            $app->response->redirect('/' . rtrim($pathInfo) . '/', 301);
            Yii::$app->end();
        }
    },
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
     $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        //uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
         'class' => 'yii\gii\Module',
        //uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
