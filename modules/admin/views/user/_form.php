<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">
    <section class="container">
        <div class="d-flex flex-column justify-content-center form-container category">
            <div class="card shadow">
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <div class="mb-5">
                        <?= $form->field($model, 'email', ["options" => ['class' => 'form-label fs-2']])->textInput(["options" => ['class' => 'form-control fs-2']]) ?>
                    </div>
                    <div class="mb-5">
                        <?= $form->field($model, 'password', ["options" => ['class' => 'form-label fs-2']])->passwordInput(["options" => ['class' => 'form-control fs-2']]) ?>
                    </div>

                    <div class="form-group m-2">
                        <?= Html::submitButton('Войти', ['class' => 'btn btn-success']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </section>
</div>