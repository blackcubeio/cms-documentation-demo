<?php
/**
 * bloc_title.php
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

use yii\helpers\Html;
use yii\helpers\Url;

$size = 'text-3xl';
$hn = 'h2';
if ($bloc->hasAttribute('hn')) {
    switch ($bloc->hn) {
        case 'h2':
            $size = 'text-3xl';
            break;
        case 'h3':
            $size = 'text-2xl';
            break;
        case 'h4':
            $size = 'text-xl';
            break;
    }
}

$title = $bloc->hasAttribute('title') ? $bloc->title : '';
?>
<!-- bloc_titre -->
<?php echo Html::tag($hn, Html::encode($title), [
        'class' => $size.' font-bold text-accent mb-4 mt-12',
        'id' => 'title-'.$bloc->id
    ]); ?>