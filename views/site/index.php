<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h2 class="fw-bold display-4">Культурный водитель</h2>
        <?php echo \yii\bootstrap5\Carousel::widget([
                'items' => [
                        '<img style="aspect-ratio: 16/9" height="700" class="object-fit-cover w-100" src="/images/aaa.jpg">',
                        '<img style="aspect-ratio: 16/9" height="700" class="object-fit-cover w-100" src="/images/bbb.jpg">',
                        '<img style="aspect-ratio: 16/9" height="700" class="object-fit-cover w-100" src="/images/sss.jpg">'
                ]
        ]) ?>
        <h4>Самый культурный сайт</h4>
    </div>

</div>
