<?php
/**
 * bloc_cta.php
 *
 * PHP version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 *
 * @var $this yii\web\View
 * @var $bloc \blackcube\core\models\Bloc
 */

use blackcube\core\web\helpers\Quill;
use yii\helpers\Html;
use yii\helpers\Url;
?>
<!-- CTA Section -->
<section class="py-20 bg-accent text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-6">
            <?php echo $bloc->hasAttribute('title') ? Html::encode($bloc->title) : ''; ?>
        </h2>
        <div class="text-xl text-gray-300 mb-10">
            <?php echo $bloc->hasAttribute('description') ? Quill::cleanHtml($bloc->description) : ''; ?>
        </div>
        <?php if ($bloc->hasAttribute('ctaTitle')  && $bloc->hasAttribute('ctaTarget') ): ?>
            <?php if (!empty($bloc->ctaTitle) && !empty($bloc->ctaTarget)): ?>
                <?php echo Html::a($bloc->ctaTitle, Url::toRoute($bloc->ctaTarget), [
                        'class' => 'inline-flex items-center justify-center px-8 py-4 bg-primary hover:bg-primary-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:scale-105',
                ]); ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>