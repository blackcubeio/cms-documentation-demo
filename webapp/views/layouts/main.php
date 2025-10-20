<?php
/**
 * main.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 *
 * @var $this yii\web\View
 * @var $content string
 */


use webapp\assets\FaviconAsset;
use webapp\assets\TarteAuCitronAsset;
use webapp\assets\StaticAsset;
use webapp\assets\TarteAuCitronMatomoAsset;use webapp\assets\WebpackAsset;
use yii\helpers\Html;

WebpackAsset::register($this);
FaviconAsset::register($this);
TarteAuCitronAsset::register($this);
TarteAuCitronMatomoAsset::register($this);

$this->beginPage(); ?><!DOCTYPE html>
    <?php echo Html::beginTag('html', [
            'lang' => Yii::$app->language,
    ]); ?>
        <head>
            <title>
                <?php echo empty($this->title) ? Yii::$app->name : $this->title; ?>
            </title>
            <meta http-equiv="x-ua-compatible" content="ie=edge">
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="preconnect" href="//fonts.googleapis.com">
            <link rel="preconnect" href="//fonts.gstatic.com" crossorigin>
            <?php $this->head(); ?>
        </head>
        <?php echo Html::beginTag('body',[
                'class' => 'font-sans antialiased bg-white text-gray-900'
        ]); ?>
            <?php $this->beginBody(); ?>
                    <?php echo $content; ?>
            <?php $this->endBody(); ?>
        <?php echo Html::endTag('body'); ?>
    <?php echo Html::endTag('html'); ?>
<?php $this->endPage();