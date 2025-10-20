<?php
/**
 * CmsController.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

namespace webapp\controllers;


use app\helpers\CmsHelper;
use app\models\MailContact;
use app\helpers\Parameters;
use blackcube\core\web\helpers\Element as ElementHelper;
use blackcube\core\web\controllers\BlackcubeController;
use webapp\behaviors\HrefLangBehavior;
use Yii;
use Exception;
use yii\helpers\Json;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;

/**
 * CmsController class
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */
class CmsController extends BlackcubeController
{

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['lang'] = [
            'class' => HrefLangBehavior::class
        ];
        return $behaviors;
    }

    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionRedirectLanguage()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);
            $node = $this->element;
            $lang = Yii::$app->request->getPreferredLanguage(['fr','en']);
            $targetNode = $node->getChildren()
                ->andWhere(['languageId' => $lang])
                ->active()
                ->one();
            if ($targetNode !== null) {
                return $this->redirect([$targetNode->getRoute()]);
            } else {
                throw new NotFoundHttpException('No home node found');
            }
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionRedirectFirstComposite()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);
            $node = $this->element;
            $targetComposite = $node->getComposites()
                ->active()
                ->one();
            if ($targetComposite !== null) {
                return $this->redirect([$targetComposite->getRoute()]);
            } else {
                throw new NotFoundHttpException('No content found');
            }
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionHome()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);
            Yii::$app->language = $this->element->languageId;
            $heroBlocTypeId = Parameters::get('BLOC', 'HERO');
            $featureBlocTypeId = Parameters::get('BLOC', 'FEATURE');
            $hero = ElementHelper::getFirstWithType($this->element, $heroBlocTypeId);
            /**
             * similar to
             * $hero = $this->element->getBlocs()
             *    ->andWhere(['blocTypeId' => $heroBlocTypeId])
             *    ->one();
             **/
            $blocs = ElementHelper::getExceptTypes($this->element, [$heroBlocTypeId]);
            /**
             * similar to
             * $blocs = $this->element->getBlocs()
             *     ->andWhere(['!=', 'blocTypeId', $heroBlocTypeId])
             *     ->all();
             **/
            $groupedBlocs = CmsHelper::groupBlocs($blocs, [$featureBlocTypeId]);
            return $this->render('home', [
                'element' => $this->element,
                'hero' => $hero,
                'blocs' => $groupedBlocs,
            ]);
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionDocumentation()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);
            Yii::$app->language = $this->element->languageId;
            $heroBlocTypeId = Parameters::get('BLOC', 'HERO');
            $featureBlocTypeId = Parameters::get('BLOC', 'FEATURE');
            $hero = ElementHelper::getFirstWithType($this->element, $heroBlocTypeId);
            $blocs = ElementHelper::getExceptTypes($this->element, [$heroBlocTypeId]);
            $groupedBlocs = CmsHelper::groupBlocs($blocs, [$featureBlocTypeId]);
            return $this->render('documentation', [
                'element' => $this->element,
                'hero' => $hero,
                'blocs' => $groupedBlocs,
            ]);
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

    /**
     * @return \yii\web\Response|string
     * @since XXX
     */
    public function actionContact()
    {
        try {
            Yii::debug('Trace :'.__METHOD__, __METHOD__);
            Yii::$app->language = $this->element->languageId;
            $heroBlocTypeId = Parameters::get('BLOC', 'HERO');
            $contactBlocTypeId = Parameters::get('BLOC', 'CONTACT');
            $featureBlocTypeId = Parameters::get('BLOC', 'FEATURE');
            $hero = ElementHelper::getFirstWithType($this->element, $heroBlocTypeId);
            $contact = ElementHelper::getFirstWithType($this->element, $contactBlocTypeId);
            $blocs = ElementHelper::getExceptTypes($this->element, [$heroBlocTypeId, $contactBlocTypeId]);
            $mailContact = Yii::createObject(MailContact::class);
            $groupedBlocs = CmsHelper::groupBlocs($blocs, [$featureBlocTypeId]);
            if (Yii::$app->request->isPost) {
                $mailContact->load(Yii::$app->request->bodyParams);
                if ($mailContact->validate()) {

                    $message = "Nouveau message depuis le formulaire de contact :\n";
                    $message .= "Nom : ".$mailContact->name."\n";
                    $message .= "Email : ".$mailContact->email."\n";
                    $message .= "Contenu: \n".$mailContact->message;
                    $from = getstrenv('MAILJET_FROM');
                    $to = getstrenv('MAILJET_TO');

                    $mailSent = Yii::$app->mailer
                        ->compose()
                        ->setFrom($from)
                        ->setTo($to)
                        ->setSubject('Blackcube doc: '.$mailContact->subject)
                        ->setTextBody($message)
                        ->send();
                    return $this->render('contact-success',
                        [
                            'element' => $this->element,
                            'hero' => $hero,
                            'contact' => $contact,
                            'blocs' => $groupedBlocs,
                        ]);
                }
            }

            return $this->render('contact', [
                'element' => $this->element,
                'hero' => $hero,
                'contact' => $contact,
                'blocs' => $groupedBlocs,
                'mailContact' => $mailContact,
            ]);
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            throw $e;
        }
    }

}
