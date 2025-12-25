<?php

use app\models\Courses;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\CoursesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Курсы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="courses-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать новый курс', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>

    <table class="table table-striped table-hover align-middle fs-5">
        <thead class="table-light">
            <tr>
                <th>Название курса</th>
                <th>Описание курса</th>
                <th>Продолжительность (в часах)</th>
                <th>Цена</th>
                <th>Дата начала</th>
                <th>Дата окончание</th>
                <th>Обложка курса</th>
                <th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($dataProvider->models as $value) { ?>
            <tr>
                <td><?= $value->name ?></td>
                <td><?= $value->description ?></td>
                <td><?= $value->hours ?></td>
                <td><?= $value->price ?></td>
                <td><?= $value->start_date ?></td>
                <td><?= $value->end_date ?></td>
                <td><?= Html::img("/img/$value->img", ['alt' => 'Обложка курса']) ?></td>
                <td class="text-end">
                    <div class="btn-group" role="group">
                        <a href="courses/view?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-primary no-reverse">
                            <img src="/course/img/icons/eye.svg" alt="eye" class="action-image">
                        </a>
                        <a href="courses/update?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-success no-reverse">
                            <img src="/course/img/icons/pencil.svg" alt="eye" class="action-image">
                        </a>
                        <a href="courses/delete?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-danger no-reverse">
                            <img src="/course/img/icons/trash.svg" alt="eye" class="action-image">
                        </a>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <?php Pjax::end(); ?>

</div>