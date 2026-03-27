<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\widgets\MaskedInput;

/** @var yii\web\View $this */
/** @var app\models\Author $model */
/** @var app\models\Subscription $subscribeModel */
/** @var yii\widgets\ActiveForm $form */

?>

<?php $form = ActiveForm::begin([
        'action' => ['author/subscribe'],
        'options' => ['data-pjax' => true],
]); ?>

<?= $form->field($subscribeModel, 'author_id')->hiddenInput()->label(false) ?>

<?= $form->field($subscribeModel, 'phone')->widget(MaskedInput::class, [
        'mask' => '+7 (999) 999-99-99',
])->label(false) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Subscribe'), ['class' => 'btn btn-warning']) ?>
    </div>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success"><?= Yii::$app->session->getFlash('success') ?></div>
<?php endif; ?>

<?php ActiveForm::end(); ?>