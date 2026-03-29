<?php

namespace app\services;
use Yii;

interface ISmsService
{
    function send(string $phone, string $text): void;
}

class SmsService implements ISmsService {
    private string $apiKey;

    public function __construct() {
        $this->apiKey = Yii::$app->params['smsApiKey'];
    }

    public function send(string $phone, string $text): void {
        // TODO: You need to put it in the background task
        // FixMe: Use yii2-httpclient
        @file_get_contents("https://smspilot.ru/api.php?send=$text&to=$phone&apikey={$this->apiKey}");
    }
}