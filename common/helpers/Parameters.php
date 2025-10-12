<?php
/**
 * Parameters.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace app\helpers;

use blackcube\core\models\Parameter as  BcParameter;
use Exception;
use Yii;

/**
 * class Parameters
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class Parameters
{


    private static $parameters;

    public static function get($domain, $name)
    {
        $parameters = self::getParameters();
        return $parameters[$domain][$name] ?? null;
    }


    /**
     * @return mixed
     */
    private static function getParameters()
    {
        if (self::$parameters === null) {
            $parametersQuery = BcParameter::find();
            /** @var BcParameter $parameter */
            foreach ($parametersQuery->each() as $parameter) {
               self::$parameters[$parameter->domain][$parameter->name] = $parameter->value;
            }
        }
        return self::$parameters;
    }

}