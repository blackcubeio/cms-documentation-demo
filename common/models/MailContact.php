<?php


namespace app\models;

use yii\base\Model;

class MailContact extends Model
{
    public $email;
    public $name;
    public $subject;
    public $message;

    public function rules()
    {
        return [
            [['email', 'name', 'subject', 'message'], 'required'],
            [['email'], 'email'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => \Yii::t('app', 'Email'),
            'name' => \Yii::t('app','Nom'),
            'subject' => \Yii::t('app','Sujet'),
            'message' => \Yii::t('app','Message'),
        ];
    }

    public function attributeHints()
    {
        return [
            'email' => \Yii::t('app', 'jean.dupont@example.com'),
            'name' => \Yii::t('app','Jean Dupont'),
            'subject' => \Yii::t('app','Question sur ...'),
            'message' => \Yii::t('app','Décrivez votre demande...'),
        ];
    }
}