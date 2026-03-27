<?php

namespace app\services;

use app\models\Book;
use app\models\Subscription;

class SubscriptionService {
    private SmsService $smsService;

    public function __construct(SmsService $smsService) {
        $this->smsService = $smsService;
    }

    public function notify(Book $book): void {
        $authorIds = array_map(fn($a) => $a->id, $book->authors);
        $subs = Subscription::findAll(['author_id'=>$authorIds]);

        foreach ($subs as $sub) {
            $this->smsService->send($sub->phone, "New book: {$book->title}");
        }
    }
}