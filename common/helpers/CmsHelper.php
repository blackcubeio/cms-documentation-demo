<?php
/**
 * CmsHelper.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace app\helpers;

use app\components\Excel;
use app\components\Parameters;
use blackcube\core\components\Element;
use blackcube\core\helpers\QueryCache;
use blackcube\core\models\Bloc;
use blackcube\core\web\helpers\Element as ElementHelper;
use blackcube\core\interfaces\ElementInterface;
use blackcube\core\models\Category;
use blackcube\core\models\Composite;
use blackcube\core\models\Node;
use blackcube\core\web\helpers\Html;
use webapp\helpers\Quill;
use Exception;
use Yii;
use yii\helpers\Url;

/**
 * class CmsHelper
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class CmsHelper
{

    /**
     * fetch all node which can be detailed
     *
     * @return array
     * @throws Exception
     */
    public static function getTargets()
    {
        try {

            $result = [];
            $result[] = [
                'route' => '',
                'title' => 'Choisir un élément',
                'group' => '',
            ];
            // search nodes
            $nodeQuery = Node::find()
                ->active()
                ->andWhere(['>=', 'level' , 1])
                ->orderBy(['left' => SORT_ASC]);
            foreach ($nodeQuery->each() as $node) {
                $prefix = str_repeat('-', ($node->level - 1));
                $result[] = [
                    'route' => $node->getRoute(),
                    'title' => $prefix.' '.$node->name.' ('.$node->languageId.')',
                    'group' => 'Rubriques'
                ];
                $compositeQuery = $node->getComposites()
                    ->active();
                $prefix = str_repeat('-', ($node->level - 1));
                foreach ($compositeQuery->each() as $composite) {
                    $result[] = [
                        'route' => $composite->getRoute(),
                        'title' => $composite->name.' ('.$composite->languageId.')',
                        'group' => $prefix.' '.$node->name.' ('.$node->languageId.')'
                    ];
                }
            }


            return $result;
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

    public static function groupBlocs($blocs, $onId = [])
    {
        $groupedBlocs = [];
        $currentGroup = [];
        $previousId = null;
        foreach ($blocs as $bloc) {
            if (($bloc->blocTypeId == $previousId || $previousId == null) && in_array($bloc->blocTypeId, $onId)) {
                $currentGroup[] = $bloc;
            } else {
                if (!empty($currentGroup)) {
                    $groupedBlocs[] = $currentGroup;
                    $currentGroup = [];
                    $previousId = null;
                }
                $groupedBlocs[] = $bloc;
            }
            $previousId = $bloc->blocTypeId;
        }
        return $groupedBlocs;
    }
}