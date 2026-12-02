<?php


use yii\helpers\Html;
use yii\widgets\ActiveForm;

$user = Yii::$app->user->identity;



?>

<div class="container my-5">

    <!-- Cartão superior -->
    <div class="card shadow-sm mb-5">
        <div class="card-body d-flex align-items-center">

            <div class="me-4">
                <img src="<?= Yii::getAlias('@web/images/user.png') ?>"
                     class="rounded-circle"
                     width="120"
                     height="120"
                     alt="Perfil">
            </div>

            <div>
                <h2><?= Html::encode($user->username) ?></h2>

                <p class="text-muted mb-0">
                    <?= Html::encode($user->email) ?>
                </p>
            </div>

        </div>
    </div>

    <div class="row">

        <!-- Menu lateral -->
        <div class="col-md-3">

            <div class="list-group">

                <a href="#" class="list-group-item list-group-item-action active">
                    Dados Pessoais
                </a>

                <a href="#" class="list-group-item list-group-item-action">
                    As Minhas Viagens
                </a>

                <a href="#" class="list-group-item list-group-item-action">
                    Documentos
                </a>

                <a href="#" class="list-group-item list-group-item-action">
                    Favoritos
                </a>

                <?= \yii\helpers\Html::a(
                'Sair da conta',
                ['/site/logout'],
                [
                    'class' => 'list-group-item list-group-item-action text-danger',
                    'data-method' => 'post',
                ]
                ) ?>

            </div>

        </div>

        <!-- Conteúdo -->
        <div class="col-md-9">

            <div class="card">
                <div class="card-header">
                    <strong>Dados Pessoais</strong>
                </div>

                <div class="card-body">

                    <?php $form = ActiveForm::begin(); ?>

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text"
                            class="form-control"
                            value="<?= Html::encode($user->username) ?>"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text"
                            class="form-control"
                            value="<?= Html::encode($user->email) ?>"
                            readonly>
                    </div>

                    <?= $form->field($cliente, 'morada')->textInput() ?>

                    <?= $form->field($cliente, 'telefone')->textInput() ?>

                    <?= $form->field($cliente, 'data_nascimento')
                        ->input('date') ?>

                    <div class="form-group mt-3">
                        <?= Html::submitButton(
                            'Guardar Alterações',
                            ['class' => 'btn btn-success']
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>

    </div>

</div>