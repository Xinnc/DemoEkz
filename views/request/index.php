<?php

use app\models\Request;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заявки';
$models = Request::find()->where(['user_id' => Yii::$app->user->identity->id])->all();
?>
<div class="request-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Оставить заявку о нарушении', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

<div class="d-flex gap-3 justify-content-between flex-wrap">
    <?php foreach ($models as $model): ?>
        <div class="card bg-light" style="width: 25rem;">
            <?php echo Html::img($model->image, ["class" => "card-img-top", "alt" => "image"]); ?>
            <div class="card-body">
                <h5 class="card-title">Номер авто: <?= Html::encode($model->auto_num) ?></h5>
                <div class="card p-2">
                    <p class="card-text">Описание нарушения: <?= Html::encode($model->description) ?></p>
                </div>
                <p class="card-text">Пользователь: <?= Html::encode($model->user->username) ?></p>
                <p class="card-text">Статус заявки: <?= Html::encode($model->status->status) ?></p>
                <?php if ($model->rejected): ?>
                    <p class="card-text">Причина отказа: <?= Html::encode($model->rejected) ?></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>


</div>
