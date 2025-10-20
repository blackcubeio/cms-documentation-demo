<?php
/**
 * TarteAuCitronAsset.php
 *
 * PHP version 8.3+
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
 * TarteAuCitronAsset assets management
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class TarteAuCitronAsset extends AssetBundle
{
    public $privacyUrl = '';
    public $bodyPosition = 'bottom';
    public $orientation = '#middle';
    public $groupServices = true;
    public $showDetailsOnClick = true;
    public $serviceDefaultState = 'wait';
    public $showAlertSmall = false;
    public $cookieslist = false;
    public $closePopup = false;
    public $showIcon = false;
    public $iconPosition = 'BottomRight';
    public $adblocker = false;
    public $DenyAllCta = true;
    public $AcceptAllCta = true;
    public $highPrivacy = true;
    public $alwaysNeedConsent = false;
    public $handleBrowserDNTRequest = false;
    public $removeCredit = true;
    public $moreInfoLink = false;
    public $useExternalCss = true;
    public $useExternalJs = false;
    public $readmoreLink = '';
    public $mandatory = true;
    public $mandatoryCta = true;
    public $googleConsentMode = true;
    public $partnersList = false;

    /**
     * {@inheritdoc}
     */
    public $js = [
        'js/tarteaucitron.js',
    ];
    /**
     * {@inheritdoc}
     */
    public $sourcePath = '@webapp/assets/tarteaucitron';
    /**
     * {@inheritdoc}
     */
    public $css = [
        'css/tarteaucitron.css',
    ];

    /**
     * {@inheritdoc}
     */
    public $depends = [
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
        $initParameters = [
            'privacyUrl' => $bundle->privacyUrl,
            'bodyPosition' => $bundle->bodyPosition,
            'orientation' => $bundle->orientation,
            'groupServices' => $bundle->groupServices,
            'showDetailsOnClick' => $bundle->showDetailsOnClick,
            'serviceDefaultState' => $bundle->serviceDefaultState,
            'showAlertSmall' => $bundle->showAlertSmall,
            'cookieslist' => $bundle->cookieslist,
            'closePopup' => $bundle->closePopup,
            'showIcon' => $bundle->showIcon,
            'iconPosition' => $bundle->iconPosition,
            'adblocker' => $bundle->adblocker,
            'DenyAllCta' => $bundle->DenyAllCta,
            'AcceptAllCta' => $bundle->AcceptAllCta,
            'highPrivacy' => $bundle->highPrivacy,
            'alwaysNeedConsent' => $bundle->alwaysNeedConsent,
            'handleBrowserDNTRequest' => $bundle->handleBrowserDNTRequest,
            'removeCredit' => $bundle->removeCredit,
            'moreInfoLink' => $bundle->moreInfoLink,
            'useExternalCss' => $bundle->useExternalCss,
            'useExternalJs' => $bundle->useExternalJs,
            'readmoreLink' => $bundle->readmoreLink,
            'mandatory' => $bundle->mandatory,
            'mandatoryCta' => $bundle->mandatoryCta,
            'googleConsentMode' => $bundle->googleConsentMode,
            'partnersList' => $bundle->partnersList,
        ];
        $jsCode = 'tarteaucitron.init('.Json::encode($initParameters).');';

        $view->registerJs($jsCode, View::POS_HEAD);
        $jsLines = [];
//         $jsMaps = <<<JS
// (tarteaucitron.job = tarteaucitron.job || []).push('maps_noapi');
// JS;
//         $jsLines[] = $jsMaps;

        if (empty($jsLines) === false) {
            $view->registerJs(implode("\n", $jsLines), View::POS_HEAD);
        }

        return $bundle;
    }
}