<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AdminAsset;
use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AdminAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <?php $this->head() ?>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Goods</title>
    <link rel="shortcut icon" href="/course/img/favicon.png" type="image/x-icon">
    <!-- <script defer src="/course/bootstrap/js/bootstrap.bundle.js"></script> -->
    <link rel="stylesheet" href="/course/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/course/css/style.css">
</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <header>
        <nav class="mt-3 d-flex justify-content-between fs-2">
            <a href="/course-admin/courses" class="text-primary text-decoration-none">Курсы</a>
            <a href="/course-admin/video" class="text-primary text-decoration-none">Уроки</a>
            <a href="/course-admin/user" class="text-primary text-decoration-none">Заказы</a>
            <div>
                <?php if (!Yii::$app->user->isGuest) { ?><a href="/course-admin/user/logout" class="login text-decoration-none">Выход</a><?php } ?> </div>
        </nav>
    </header>

    <main id="main" class="flex-shrink-0" role="main">
        <div class="container text-position">
            <?= $content ?>
        </div>
    </main>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>