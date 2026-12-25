<?php
use yii\helpers\Html;
\yii\web\YiiAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <?= Html::cssFile(Yii::getAlias('@web') . '/css/site.css?v=' . filemtime(Yii::getAlias('@webroot') . '/css/site.css')) ?>
    <?= Html::csrfMetaTags() ?>
    <?= Html::cssFile(Yii::getAlias('@web') . '/css/admin.css') ?>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<header class="header">
    <a class="logo" href="<?= Yii::$app->homeUrl ?>"><i>E</i> eco<span>ride</span></a>
    <nav>
        <a href="<?= Yii::$app->homeUrl ?>#bikes">Велосипеды</a>
        <a href="<?= Yii::$app->homeUrl ?>#routes">Маршруты</a>
        <a href="<?= Yii::$app->homeUrl ?>#how">Как арендовать</a>
        <a href="<?= Yii::$app->homeUrl ?>#contacts">Контакты</a>
        <?php if (Yii::$app->user->isGuest): ?>
            <?= Html::a('Регистрация', ['/user/create']) ?>
            <?= Html::a('Вход', ['/site/login']) ?>
        <?php else: ?>
            <?= Html::a('Заявки', ['/rental/index']) ?>
            <?php if (Yii::$app->user->identity->isAdmin()): ?>
                <?= Html::a('Админ-панель', ['/admin/index']) ?>
            <?php endif; ?>
            <?= Html::a('Выход', ['/site/logout'], ['data-method' => 'post']) ?>
        <?php endif; ?>
    </nav>
    <a class="head-btn" href="<?= Yii::$app->homeUrl ?>#bikes">Выбрать велосипед ↗</a>
</header>

<?php foreach (Yii::$app->session->getAllFlashes(true) as $type => $messages): ?>
    <?php foreach ((array)$messages as $message): ?>
        <div class="notice alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
            <?= Html::encode($message) ?>
        </div>
    <?php endforeach; ?>
<?php endforeach; ?>

<?= $content ?>

<footer id="contacts">
    <div class="footer-grid">
        <a class="logo" href="<?= Yii::$app->homeUrl ?>"><i>E</i> eco<span>ride</span></a>
        <p>Больше природы.<br>Больше свободы.</p>
        <div>
            <small>МЫ НА СВЯЗИ</small>
            <a href="tel:+78005553535">8 800 555-35-35</a>
            <a href="mailto:hello@ecoride.ru">hello@ecoride.ru</a>
        </div>
        <div>
            <small>НАВИГАЦИЯ</small>
            <a href="<?= Yii::$app->homeUrl ?>#bikes">Велосипеды</a>
            <a href="<?= Yii::$app->homeUrl ?>#routes">Маршруты</a>
            <a href="<?= Yii::$app->homeUrl ?>#how">Как арендовать</a>
        </div>
    </div>
    <div class="copyright">
        <span>© 2026 EcoRide. Учебный проект.</span>
        <span>Двигайся навстречу природе ↗</span>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
