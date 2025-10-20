<?php
/**
 * bloc_hero_home.php
 *
 * PHP version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 *
 * @var $this yii\web\View
 * @var $bloc Bloc;
 */

use blackcube\core\models\Bloc;
use blackcube\core\web\helpers\Quill;
use blackcube\core\web\helpers\Html;
use yii\helpers\Url;

$image = $bloc->hasAttribute('image') ? $bloc->image : '';
$title = $bloc->hasAttribute('title') ? $bloc->title : '';
$description = $bloc->hasAttribute('description') ? Quill::cleanHtml($bloc->description) : '';

?>
<!-- Hero Section -->
<section class="relative bg-accent text-white overflow-hidden">
    <?php if (!empty($image)): ?>
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <?php echo Html::img($image, [
            'class' => 'w-full h-full object-cover opacity-40',
            'alt' => Html::encode($title),
            'loading' => 'lazy',
            'width' => 1200,
        ]); ?>

        <div class="absolute inset-0 bg-gradient-to-br from-accent via-accent-light to-accent opacity-80"></div>
    </div>
    <?php endif; ?>

    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
        <div class="max-w-3xl">
            <h1 class="text-5xl sm:text-6xl font-bold mb-6 leading-tight">
                <?php echo Html::encode($bloc->title); ?>
            </h1>
            <div class="text-xl sm:text-2xl text-gray-300 mb-10 leading-relaxed">
                <?php echo $description; ?>
            </div>
            <div class="flex flex-col sm:flex-row gap-4">
                <?php if( $bloc->hasAttribute('ctaTitle')  && $bloc->hasAttribute('ctaTarget') ): ?>
                    <?php if (!empty($bloc->ctaTitle) && !empty($bloc->ctaTarget)): ?>
                    <?php echo Html::a($bloc->ctaTitle, Url::toRoute($bloc->ctaTarget), [
                        'class' => 'inline-flex items-center justify-center px-8 py-4 bg-primary hover:bg-primary-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:scale-105',
                        ]); ?>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if( $bloc->hasAttribute('ctaSecondaryTitle')  && $bloc->hasAttribute('ctaSecondaryTarget') ): ?>
                    <?php if (!empty($bloc->ctaSecondaryTitle) && !empty($bloc->ctaSecondaryTarget)): ?>
                        <?php echo Html::a($bloc->ctaSecondaryTitle, Url::toRoute($bloc->ctaSecondaryTarget), [
                                'class' => 'inline-flex items-center justify-center px-8 py-4 border-2 border-white/30 hover:border-white text-white font-semibold rounded-lg transition',
                        ]); ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
