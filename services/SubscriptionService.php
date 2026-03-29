<?php

namespace app\services;

use app\models\Book;
use app\models\Subscription;

interface ISubscriptionService {
    function notify(Book $book): void;
}

class SubscriptionService implements ISubscriptionService{
    private ISmsService $smsService;

    public function __construct(ISmsService $smsService) {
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