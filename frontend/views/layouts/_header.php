<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
    [
        'label' => 'Home',
        'url' => ['/site/index'],
    ],
    [
        'label' => 'Sobre',
        'url' => ['/site/about'],
    ],
    [
        'label' => 'Contactos',
        'url' => ['/site/contact'],
    ],
    [
        'label' => 'Registo',
        'url' => ['/site/signup'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Login',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Minhas Viagens',
        
    ],
    [
        'label' => 'Destinos',
        
    ],
    [
        'label' => 'Perfil',
        'url' => ['/site/perfil'],
        'visible' => !Yii::$app->user->isGuest,
        
    ],
    [
        'label' => 'Logout (' . Html::encode(Yii::$app->user->identity?->username) . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ]
];

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Html::img(
                '@web/images/logoTriplan1.png',
                    [
                        'alt' => 'TripPlan',
                        'style' => 'height:100px;'
                    ]
            ),
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar navbar-expand-lg custom-navbar']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-link nav-link fs-5',
            'aria-label' => 'Switch to dark mode',
        ],
    ) ?>
    <?php NavBar::end() ?>  
</header>
