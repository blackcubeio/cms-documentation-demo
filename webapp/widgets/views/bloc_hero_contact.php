<?php
/**
 * bloc_hero_contact.php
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
use yii\helpers\Html;
use yii\helpers\Url;

$image = $bloc->hasAttribute('image') ? $bloc->image : '';
$title = $bloc->hasAttribute('title') ? $bloc->title : '';
$description = $bloc->hasAttribute('description') ? Quill::cleanHtml($bloc->description) : '';


?>
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-accent to-accent-light text-white overflow-hidden">
    <?php if (!empty($image)): ?>
    <div class="absolute inset-0 opacity-10">
        <?php echo Html::img($image, [
                'class' => 'w-full h-full object-cover',
                'alt' => Html::encode($title),
                'loading' => 'lazy',
                'width' => 1200,
        ]); ?>
    </div>
    <?php endif; ?>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">
            <?php echo Html::encode($title); ?>
        </h1>
        <div class="text-xl text-gray-300 max-w-2xl">
            <?php echo $description; ?>
        </div>
    </div>
</section>