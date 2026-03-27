<?php

namespace app\services;
use Yii;

class SmsService {
    private string $apiKey;

    public function __construct() {
        $this->apiKey = Yii::$app->params['smsApiKey'];
    }

    public function send(string $phone, string $text): void {
        // TODO: You need to put it in the background task
        @file_get_contents("https://smspilot.ru/api.php?send=$text&to=$phone&apikey={$this->apiKey}");
    }
}