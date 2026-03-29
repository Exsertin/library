<?php

namespace app\controllers;

use app\models\Author;
use yii\web\Controller;

class ReportController extends Controller
{
    public function actionTopAuthors(string $year) {
        $authors = Author::find()
            ->select(['a.*','COUNT(*) as books_count'])
            ->alias('a')
            ->innerJoinWith('books b', false)
            ->where(['b.year' => $year])
            ->groupBy('a.id')
            ->orderBy(['books_count' => SORT_DESC])
            ->limit(10)
            ->all();

        return $this->render('top-authors', [
            'authors' => $authors,
            'year' => $year,
        ]);
    }
}