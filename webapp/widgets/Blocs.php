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

use app\helpers\Parameters;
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

    public $type;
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
                $config = [
                    'bloc' => $bloc
                ];
                if ($widgetClass === BlocCta::class) {
                    $config['type'] = $this->type;
                }
                if($widgetClass !== null) {
                    $html .= $widgetClass::widget($config);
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
            case Parameters::get('BLOC', 'HERO'):
                return BlocHero::class;
            case Parameters::get('BLOC', 'TITLE'):
                return BlocTitle::class;
            case Parameters::get('BLOC', 'CONTENT'):
                return BlocContent::class;
            case Parameters::get('BLOC', 'CODE'):
                return BlocCode::class;
            case Parameters::get('BLOC', 'INFO'):
                return BlocInfo::class;
            case Parameters::get('BLOC', 'FEATURE'):
                return SectionFeatures::class;
            case Parameters::get('BLOC', 'CTA'):
                return BlocCta::class;
            case Parameters::get('BLOC', 'CARD'):
                return BlocCard::class;
            default:
                return null;
        }
    }
}
