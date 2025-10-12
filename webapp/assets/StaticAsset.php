<?php
/**
 * StaticAsset.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2024 Blackcube
 * @license https://powshield.blackcube.io/en/license
 * @version XXX
 * @link https://www.blackcube.io
 * @package webapp\assets
 */

namespace webapp\assets;

use yii\web\AssetBundle;
use yii\web\View;
use Yii;

/**
 * Base static assets
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2024 Blackcube
 * @license https://powshield.blackcube.io/en/license
 * @version XXX
 * @link https://www.blackcube.io
 * @package webapp\assets
 * @since XXX
 */
class StaticAsset extends AssetBundle
{
    /**
     * @inheritdoc
     */
    public $sourcePath = '@webapp/assets/static';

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

    /**
     * @inheritdoc
     */
    public $jsOptions = [
        'position' => View::POS_HEAD,
        'defer' => 'defer'
    ];

}