<?php
/**
 * FaviconAsset.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace webapp\assets;

use yii\web\AssetBundle;

/**
 * favicon static assets
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class FaviconAsset extends AssetBundle
{
    /**
     * @inheritdoc
     */
    public $sourcePath = '@webapp/assets/favicon';

    /**
     * @inheritdoc
     */
    public $js = [
    ];

    /**
     * @inheritdoc
     */
    public $css = [
    ];

    /**
     * @inheritdoc
     */
    public $depends = [
    ];

    public static function register($view)
    {
        $bundle = parent::register($view);
        $view->registerLinkTag([
            'rel' => 'shortcut icon',
            'type' => 'image/x-icon',
            'href' => $bundle->baseUrl.'/favicon.ico'
        ]);
        $view->registerLinkTag([
            'rel' => 'icon',
            'type' => 'image/png',
            'sizes' => '16x16',
            'href' => $bundle->baseUrl.'/favicon-16x16.png'
        ]);
        $view->registerLinkTag([
            'rel' => 'icon',
            'type' => 'image/png',
            'sizes' => '32x32',
            'href' => $bundle->baseUrl.'/favicon-32x32.png'
        ]);
        $view->registerLinkTag([
            'rel' => 'apple-touch-icon',
            'sizes' => '180x180',
            'href' => $bundle->baseUrl.'/apple-touch-icon.png'
        ]);
        return $bundle;
    }

}
