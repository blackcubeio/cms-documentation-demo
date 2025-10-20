<?php
/**
 * TarteAuCitronMatomoAsset.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace webapp\assets;

use yii\caching\Cache;
use yii\caching\FileDependency;
use yii\di\Instance;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\AssetBundle;
use yii\web\View;
use Exception;
use Yii;

/**
 * TarteAuCitronMatomoAsset assets management
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class TarteAuCitronMatomoAsset extends AssetBundle
{
    public $enabled = false;
    public $url;
    public $siteId;
    /**
     * {@inheritdoc}
     */
    public $depends = [
        TarteAuCitronAsset::class
    ];

    /**
     * {@inheritdoc}
     */
    public $jsOptions = [
        'position' => View::POS_HEAD,
    ];

    /**
     * {@inheritdoc}
     */
    public static function register($view)
    {
        $bundle = parent::register($view);
        if ($bundle->enabled === false) {
            return $bundle;
        }
        $jsTac = <<<JS
        tarteaucitron.user.matomoId = '{{SITE_ID}}';
        tarteaucitron.user.matomoHost = '{{YOUR_MATOMO_URL}}';
        (tarteaucitron.job = tarteaucitron.job || []).push('matomo');
JS;
        $jsTac = str_replace('{{SITE_ID}}', $bundle->siteId, $jsTac);
        $jsTac = str_replace('{{YOUR_MATOMO_URL}}', $bundle->url, $jsTac);

        $view->registerJs($jsTac, View::POS_HEAD);
        return $bundle;
    }
}