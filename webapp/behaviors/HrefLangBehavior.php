<?php

namespace webapp\behaviors;

use app\helpers\Parameters;
use blackcube\core\components\Element;
use blackcube\core\web\controllers\BlackcubeController;
use blackcube\core\web\controllers\BlackcubeControllerEvent;
use yii\base\Behavior;
use yii\helpers\Url;

class HrefLangBehavior extends Behavior {

    /**
     * {@inheritdoc}
     */
    public function events() :array
    {
        return [
            BlackcubeController::EVENT_AFTER_ELEMENT => 'registerHrefLang',
        ];
    }

    /**
     * Register hreflang tags
     * @param BlackcubeControllerEvent $event
     * @throws \yii\base\InvalidConfigException
     */
    public function registerHrefLang($event)
        {
            $element = $event->element;
            /** @var $element \blackcube\core\models\Node|\blackcube\core\models\Composite|\blackcube\core\models\Category|\blackcube\core\models\Tag */
            $view = $this->owner->getView();
            $hrefLangs = [];

            $hrefLangs[] = [
                'rel' => 'alternate',
                'hreflang' => $element->languageId,
                'href' => Url::toRoute($element->getRoute(), true),
            ];

            $heroBlocTypeId = Parameters::get('BLOC', 'HERO');
            $bloc = $element->getBlocs()->andWhere(['blocTypeId' => $heroBlocTypeId])->one();
            if ($bloc !== null && empty($bloc->lang) === false) {
                $langElement = Element::instanciate($bloc->lang);
                if ($langElement !== null) {
                    $hrefLangs[] = [
                        'rel' => 'alternate',
                        'hreflang' => $langElement->languageId,
                        'href' => Url::toRoute($langElement->getRoute(), true),
                    ];
                }
            }
            if (count($hrefLangs) > 1) {
                foreach ($hrefLangs as $hrefLang) {
                    $view->registerLinkTag($hrefLang);
                }
            }
        }
}