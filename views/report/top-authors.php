<?php
use yii\helpers\Html;

/** @var \app\models\Author[] $authors */
/** @var int $year */

$this->title = "ТОП-10 авторов за $year год";
?>

<h1><?= Html::encode($this->title) ?></h1>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Место</th>
            <th>Автор</th>
            <th>Количество книг за год</th>
            <th>Книги этого года</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($authors as $index => $author): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td>
                    <?= Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]) ?>
                </td>
                <td class="text-center">
                    <strong><?= $author->books_count ?></strong>
                </td>
                <td>
                    <?php
                    $yearBooks = array_filter($author->books, function($book) use ($year) {
                        return $book->year == $year;
                    });

                    $links = [];

                    foreach ($yearBooks as $book) {
                        $links[] = Html::a(Html::encode($book->title), ['book/view', 'id' => $book->id], ['class' => 'label label-info']);
                    }

                    echo implode(' ', $links);
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if (empty($authors)): ?>
    <p class="alert alert-warning">За <?= $year ?> год авторов не найдено.</p>
<?php endif; ?>
