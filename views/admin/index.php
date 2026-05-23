<?php

use app\models\Request;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заявки';
$models = Request::find()->all();
?>
<div class="request-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="d-flex gap-4 flex-wrap">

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
                    <?php if ($model->status->status == "Новое"): ?>
                        <?php echo Html::a("Изменить статус", ["/admin/update", "id" => $model->id], ["class" => "btn btn-success"]); ?>
                    <?php endif; ?>

                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <!--    -->
    <!--    --><?php //= GridView::widget([
    //        'dataProvider' => $dataProvider,
    //        'columns' => [
    //            ['class' => 'yii\grid\SerialColumn'],
    //
    //            'user.username',
    //            'auto_num',
    //            'description:ntext',
    //            'status.status',
    //            'rejected:ntext',
    //            [
    //                'class' => ActionColumn::className(),
    //                'template' => '{update}',
    //                'visibleButtons' => [
    //                        'update' => function ($model, $key, $index) {
    //                            return $model->status_id == 1;
    //                        }
    //                ],
    //                'urlCreator' => function ($action, Request $model, $key, $index, $column) {
    //                    return Url::toRoute([$action, 'id' => $model->id]);
    //                 }
    //            ],
    //        ],
    //    ]); ?>


</div>
