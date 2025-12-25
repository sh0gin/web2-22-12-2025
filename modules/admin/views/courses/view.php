<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Courses $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Courses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="courses-view">


    <div class="d-flex justify-content-between p-2">
        <?= Html::a('Студенты', ['/course-admin/user', 'courses_id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <h1>Уроки курса - <?= Html::encode($this->title) ?></h1>
        <?= Html::a('Добавить урок', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-success',
            'data' => [
                'method' => 'post',
            ],
        ]) ?>
    </div>

    <table class="table table-striped table-hover align-middle fs-5">
        <thead class="table-light">
            <tr>
                <th>Название урока</th>
                <th>Описание курса</th>
                <th>Ссылка на урок</th>
                <th>Продолжительность (в часах)</th>
                <th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataProvider->models as $value) { ?>
                <tr>
                    <td><?= $value->name ?></td>
                    <td><?= $value->description ?></td>
                    <td><?= $value->video_link ?></td>
                    <td><?= $value->hours ?></td>
                    <td class="text-end">
                        <div class="btn-group" role="group">
                            <a href="video/view?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-primary no-reverse">
                                <img src="/course/img/icons/eye.svg" alt="eye" class="action-image">
                            </a>
                            <a href="video/update?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-success no-reverse">
                                <img src="/course/img/icons/pencil.svg" alt="eye" class="action-image">
                            </a>
                            <a href="video/delete?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-danger no-reverse">
                                <img src="/course/img/icons/trash.svg" alt="eye" class="action-image">
                            </a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</div>