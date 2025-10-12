<?php
/**
 * RedirectController.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace webapp\controllers;


use Yii;
use Exception;
use yii\web\Controller;

/**
 * RedirectController class
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class RedirectController extends Controller
{

    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionGithub()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);

            return $this->redirect('https://github.com/blackcubeio');
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

}
