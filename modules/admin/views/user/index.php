<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\VarDumper;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Пользователи';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>



    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>

    <table class="table table-striped table-hover align-middle fs-5">
        <thead class="table-light">
            <tr>
                <th>Email</th>
                <th>Имя</th>
                <th>Курс</th>
                <th>Дата записи</th>
                <th>Статус оплаты</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataProvider->models as $value) { ?>
                <tr>
                    <td><?= $value["email"] ?></td>
                    <td><?= $value["name"] ?></td>
                    <td><?= $value['title'] ?></td>
                    <td><?= $value["create"] ?></td>
                    <td><?= $value["payment"] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <?php Pjax::end(); ?>

</div>