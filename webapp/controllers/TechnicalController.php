<?php
/**
 * TechnicalController.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2024 Blackcube
 * @license https://powshield.blackcube.io/en/license
 * @version XXX
 * @link https://www.blackcube.io
 * @package webapp\controllers
 */

namespace webapp\controllers;

use app\components\Parameters;
use blackcube\core\models\Bloc;
use yii\web\Controller;
use Yii;
use Exception;
/**
 * TechnicalController class
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2024 Blackcube
 * @license https://powshield.blackcube.io/en/license
 * @version XXX
 * @link https://www.blackcube.io
 * @package webapp\controllers
 * @since XXX
 */
class TechnicalController extends Controller
{
    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionError()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);
            $view = 'error';
            $exception = Yii::$app->errorHandler->exception;
            $code = 500;
            if (($exception !== null) && (isset($exception->statusCode))) {
                $code = $exception->statusCode;
            }
            $blocsSolution = null;
            if ($code == 404) {
                $view = 'error-404';
            }

            $this->view->registerMetaTag([
                'name' => 'robots',
                'content' => implode(',', ['nofollow', 'noindex'])
            ], 'robots');
            return $this->render($view,
                [
                    'exception' => Yii::$app->errorHandler->exception,
                ]
            );
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }


    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionMaintenance()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);

            $this->view->registerMetaTag([
                'name' => 'robots',
                'content' => implode(',', ['nofollow', 'noindex'])
            ], 'robots');
            return $this->render('maintenance');
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }
}
