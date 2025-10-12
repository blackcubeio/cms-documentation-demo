<?php
/**
 * TestController.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace console\controllers;

use yii\console\Controller;
use yii\console\ExitCode;
use Yii;

/**
 * TestController class
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class TestController extends Controller {

    /**
     * Init application
     * @return int
     */
    public function actionIndex()
    {
        $this->stdout('Blackcube'."\n");

        return ExitCode::OK;
    }

}
