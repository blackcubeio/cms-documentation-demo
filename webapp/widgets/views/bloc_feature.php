<?php
/**
 * bloc_feature.php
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
 * @var $icon string
 */

use blackcube\core\web\helpers\Quill;
use yii\helpers\Html;
use yii\helpers\Url;
?>
<!-- Feature 1 -->
<div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition">
    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
        <?php echo $icon; ?>
    </div>
    <h3 class="text-xl font-semibold mb-3 text-accent">
        <?php echo $bloc->hasAttribute('title') ? Html::encode($bloc->title) : ''; ?>
    </h3>
    <div class="text-gray-600 leading-relaxed">
        <?php echo $bloc->hasAttribute('description') ? Quill::cleanHtml($bloc->description) : ''; ?>
    </div>
</div>