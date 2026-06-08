<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Congratulations!</h1>

        <p class="lead">You have successfully created your Yii-powered application.</p>

        <p><a class="btn btn-lg btn-success" href="https://www.yiiframework.com">Get started with Yii</a></p>
    </div>

    <div class="body-content">

       <?php echo \yii\bootstrap5\Carousel::widget([
               'items' => [
                       '<img style="aspect-ratio: 16/9" class="object-fit-cover w-100" src="/images/img.jpg">',
                       '<img style="aspect-ratio: 16/9" class="object-fit-cover w-100" src="/images/meme.jpg">'
               ],
               'options' => [
                       'class' => 'carousel slide',
                       'data-bs-interval' => 1000,
                       'data-bs-ride' => 'carousel',
               ]
                       ]
       )?>

    </div>
</div>
