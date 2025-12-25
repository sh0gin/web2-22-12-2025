<?php

namespace app\modules\admin;

use Yii;
use yii\filters\AccessControl;

/**
 * admin module definition class
 */
class Module extends \yii\base\Module
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                      'allow' => false,
                      'roles' => ['@'],
                      'actions' => ['auth']  
                    ],
                    [
                        'allow' => true,
                        'actions' => ['auth'],
                        'controllers' => ['course-admin/user'],
                        'roles' => ['?'],

                    ],
                    [
                        'allow' => true,
                        'roles' => ['@'],

                    ],
                ],
                'denyCallback' => function () {
                    if (Yii::$app->user->isGuest) {
                        return Yii::$app->response->redirect('/course-admin/user/auth');
                    } else {
                        return Yii::$app->response->redirect('/course-admin/courses');
                    }
                }
            ],
        ];
    }
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\admin\controllers';
    public $layout = 'admin';
    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        // custom initialization code goes here
    }
}
