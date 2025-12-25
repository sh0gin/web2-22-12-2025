<?php

use yii\bootstrap5\Html;

use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Courses $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="courses-form">
    <section class="container">
        <div class="d-flex flex-column justify-content-center form-container good">
            <div class="card shadow">
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    <!-- label  делаем с options -->
                    <?= $form->field($model, 'name', ["options" => ['class' => "form-label fs-2"]])->textInput(['maxlength' => true, 'class' => 'form-control fs-2']) ?>

                    <?= $form->field($model, 'description', ["options" => ['class' => "form-label fs-2"]])->textInput(['maxlength' => true, 'class' => 'form-control fs-2']) ?>

                    <?= $form->field($model, 'hours', ["options" => ['class' => "form-label fs-2"]])->textInput(['class' => 'form-control fs-2']) ?>

                    <?= $form->field($model, 'image_file', ["options" => ['class' => "form-label fs-2"]])->fileInput(['maxlength' => true, 'class' => 'form-control fs-2']) ?>

                    <div class="mb-5">
                        <?= $form->field($model, 'start_date', ['options' => ['class' => "form-label fs-2"]])->widget(\yii\widgets\MaskedInput::class, [
                            'mask' => '99-99-9999',
                        ])  ?>
                    </div>

                    <?= $form->field($model, 'end_date', ["options" => ['class' => "form-label fs-2"]])->textInput(['class' => 'form-control fs-2', 'type' => 'date'])->widget(\yii\widgets\MaskedInput::class, [
                            'mask' => '99-99-9999',
                        ])  ?>

                    <?= $form->field($model, 'price', ["options" => ['class' => "form-label fs-2"]])->textInput(['maxlength' => true, 'class' => 'form-control fs-2']) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </section>
</div>