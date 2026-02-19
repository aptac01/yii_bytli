<?php

 //@var $this \yii\web\View 
 //@var $content string 

use yii\helpers\Html;
use app\assets\AppAsset;

 //Регистрируем активы (CSS/JS)
AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="wrap">
    <!-- Шапка (можно добавить меню, логотип и т. п.) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand text-start" href="<?= \yii\helpers\Url::home() ?>">
                Короткие ссылки
            </a>
        </div>
    </nav>

    <div class="wrap">
        <div class="container mt-3">
            <?= $content ?>
        </div>
    </div>
</div>

<footer class="footer mt-5 py-3 bg-light">
    <div class="container">
        <p class="text-muted">&copy; <?= date('Y') ?> aptac01</p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
