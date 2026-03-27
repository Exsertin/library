<?php

use app\services\SmsService;
use app\services\SubscriptionService;

return [
    'definitions' => [
        SmsService::class => SmsService::class,
        SubscriptionService::class => function () {
            return new SubscriptionService(
                Yii::$container->get(SmsService::class)
            );
        },
    ],
];