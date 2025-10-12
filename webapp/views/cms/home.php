<?php
/**
 * home.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 *
 * @var $this yii\web\View
 * @var $element \blackcube\core\models\Node|\blackcube\core\models\Composite
 * @var $hero \blackcube\core\models\Bloc
 * @var $blocs array
 */

use webapp\widgets;
use yii\helpers\Html;
use yii\helpers\Url;

if (isset($title) && $title !== null) {
    $this->title = $title;
}
?>

<?php echo widgets\Header::widget([
    'element' => $element
]); ?>

<?php echo widgets\BlocHero::widget([
    'type' => 'home',
    'bloc' => $hero
]); ?>

<?php echo widgets\Blocs::widget([
    'blocs' => $blocs
]); ?>


<?php echo widgets\Footer::widget([]); ?>