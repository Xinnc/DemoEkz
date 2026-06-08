<?php

use app\models\Request;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заявки';

?>
<div class="request-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать заявку', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <div class="d-flex flex-wrap gap-2 pb-4">
        <?php echo  Html::a('Новые', ['index', 'status' => 1] ,['class' => 'btn btn-success']);?>
    </div>

    <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'user.username',
                    'course',
                    'start_date',
                    'start_time',
                    'payment',
                    'status.status',
                    [
                            'class' => ActionColumn::className(),
                            'template' => '{review}',
                            'urlCreator' => function ($action, Request $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            },
                            'buttons' => [
                                    'review' => function ($url, $model, $key) {
                                        if ($model->status_id != 1) {
                                            return Html::a('Оставить отзыв', '/review/create?id=' . $model->id, ['class' => 'btn btn-success']);

                                        }
                                        return null;
                                    }
                            ]
                    ],
            ],
    ]); ?>


</div>
