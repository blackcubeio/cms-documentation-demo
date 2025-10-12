<?php
/**
 * File Blocs.php
 *
 * PHP version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace webapp\widgets;

use blackcube\core\models\Bloc;
use yii\base\Widget;
use Yii;

/**
 * Class Blocs
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class Blocs extends Widget
{

    public array $blocs = [];

    /**
     * {@inheritDoc}
     */
    public function run()
    {
        Yii::debug('Trace: '.__METHOD__, __METHOD__);
        $html = '';
        foreach($this->blocs as $bloc) {
            if ($bloc instanceof Bloc) {
                $widgetClass = $this->mapWidget($bloc);
                if($widgetClass !== null) {
                    $html .= $widgetClass::widget([
                        'bloc' => $bloc
                    ]);
                }
            } elseif (is_array($bloc) && !empty($bloc)) {
                $widgetClass = $this->mapWidget($bloc[0]);
                if($widgetClass !== null) {
                    $html .= $widgetClass::widget([
                        'blocs' => $bloc
                    ]);
                }
            }

        }
        return $html;
    }

    private function mapWidget($bloc) {
        switch($bloc->blocTypeId) {
            case 1:
                return BlocHero::class;
            case 2:
                return BlocTitle::class;
            case 3:
                return BlocContent::class;
            case 4:
                return BlocCode::class;
            case 5:
                return BlocInfo::class;
            case 6:
                return SectionFeatures::class;
            case 7:
                return BlocCta::class;
            case 8:
                return BlocCard::class;
            default:
                return null;
        }
    }
}
