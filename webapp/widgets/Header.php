<?php
/**
 * File Header.php
 *
 * PHP version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace webapp\widgets;

use blackcube\core\models\Menu;
use blackcube\core\models\Node;
use yii\base\Widget;
use Yii;

/**
 * Class Header
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class Header extends Widget
{
    public $element;

    /**
     * {@inheritDoc}
     */
    public function run()
    {
        Yii::debug('Trace: '.__METHOD__, __METHOD__);
        $hero = $this->element?->getBlocs()
            ->andWhere(['blocTypeId' => 1])
            ->one();
        $language = $this->element->languageId ?? Yii::$app->language;
        $altLanguage = ($language === 'fr') ? 'en' : 'fr';
        $route = $this->element->getRoute();
        $altRoute = $hero?->lang;
        if ($altRoute !== null) {
            $homes = Node::find()
                ->andWhere([
                    'level' => 2,
                ])
                ->andWhere(
                    ['in', 'languageId', ['fr', 'en']]
                )
                ->limit(2)
                ->all();
            foreach($homes as $home) {
                if ($home->languageId === $language) {
                    $homeCurrentRoute = $home->getRoute();
                } else {
                    $homeAlternateRoute = $home->getRoute();
                }
            }
            if($altRoute === null) {
                $altRoute = $homeAlternateRoute;
            }
        } else {
            $home = Node::find()
                ->andWhere([
                    'level' => 2,
                    'languageId' => $language
                ])
                ->one();
            $homeCurrentRoute = $home?->getRoute();
        }

        $menu = Menu::find()
            ->andWhere([
                'name' => 'header',
                'languageId' => $language
            ])->one();

        return $this->render('header', [
            'homeRoute' => $homeCurrentRoute ?? '/',
            'route' => $route,
            'language' => $language,
            'altRoute' => $altRoute ?? '/',
            'altLanguage' => $altLanguage,
            'menu' => $menu,
        ]);
    }
}
