<?php
/**
 * error-404.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2024 Blackcube
 * @license https://powshield.blackcube.io/en/license
 * @version XXX
 * @link https://www.blackcube.io
 * @package webapp\views\technical
 *
 * @var $this yii\web\View
 */

use yii\helpers\Url;
use webapp\widgets;

$baseUrl = \webapp\assets\StaticAsset::register($this)->baseUrl;
?>

<?php echo widgets\Header::widget(); ?>

<section class="bg-white py-16 flex items-center justify-center min-h-screen">
    <div class="mx-auto max-w-screen-lg px-4 md:px-8">
        <div class="grid gap-8 sm:grid-cols-2">
            <!-- content - start -->
            <div class="flex flex-col items-center justify-center sm:items-start md:py-24 lg:py-32">
                <h1 class="text-4xl font-bold text-primary mb-5">404 - Page Not Found <br/>404 - Page Non trouvée</h1>
                <p class="text-gray-txt mb-5">
                    The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
                </p>
                <p class="text-gray-txt mb-5">
                    La page que vous recherchez a peut-être été supprimée, a changé de nom ou est temporairement indisponible.
                </p>
            </div>
            <!-- content - end -->

            <!-- image - start -->
            <div class="relative h-80 overflow-hidden rounded-lg bg-gray-100 shadow-lg md:h-auto">
                <?php echo \yii\helpers\Html::img($baseUrl . '/img/error.jpg', [
                    'class' => 'w-full h-auto',
                    'alt' => 'Error'
                ]); ?>
            </div>
            <!-- image - end -->
        </div>
    </div>
</section>

<?php echo widgets\Footer::widget(); ?>