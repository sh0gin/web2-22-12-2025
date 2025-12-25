<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Courses;
use app\models\PaymentStatus;
use app\models\UserOrder;
use app\models\Video;
use yii\data\ActiveDataProvider;
use yii\filters\auth\HttpBearerAuth;
use yii\helpers\VarDumper;
use yii\rest\ActiveController;

class SiteController extends ActiveController
{
    public $modelClass = '';
    public $enableCsrfValidation = '';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // remove authentication filter
        $auth = $behaviors['authenticator'];
        unset($behaviors['authenticator']);

        // add CORS filter
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => [isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : $_SERVER['REMOTE_ADDR']],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
            ],
            'actions' => [
                'courses' => [
                    'Access-Control-Allow-Credentials' => true,
                ],
                'get-video' => [
                    'Access-Control-Allow-Credentials' => true,
                ],
                'buy' => [
                    'Access-Control-Allow-Credentials' => true,
                ],
                'orders' => [
                    'Access-Control-Allow-Credentials' => true,
                ],
            ]
        ];

        $auth = [
            'class' => HttpBearerAuth::class,
            'only' => ['courses', 'get-video', 'buy', 'orders']
        ];

        // re-add authentication filter
        $behaviors['authenticator'] = $auth;
        // avoid authentication on CORS-pre-flight requests (HTTP OPTIONS method)
        $behaviors['authenticator']['except'] = ['options'];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['delete'], $actions['create']);

        // customize the data provider preparation with the "prepareDataProvider()" method
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

        return $actions;
    }


    public function actionCourses()
    {
        $query = Courses::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        foreach ($dataProvider->models as &$value) {
            $value->img = 'img/' . $value->img;
            $value->start_date = Yii::$app->formatter->asDate($value->start_date, 'php:d-m-Y');
            $value->end_date = Yii::$app->formatter->asDate($value->end_date, 'php:d-m-Y');
            // тут должна быть обработка цены
        }

        return $this->asJson([
            'data' => $dataProvider->models,
            'total' => $dataProvider->totalCount,
            'current' => $dataProvider->pagination->page + 1,
            'per_page' => $dataProvider->count,
        ]);
    }

    public function actionGetVideo($course_id)
    {
        $model = Courses::findOne($course_id);

        if ($model) {
            $model = Video::findAll(['courses_id' => $course_id]);

            foreach ($model as $value) {
                unset($value->courses_id);
            }

            return $this->asJson([
                'data' => $model
            ]);
        } else {
            Yii::$app->response->statusCode = 403;
        }
    }

    public function actionBuy($course_id)
    {
        $course = Courses::findOne($course_id);

        if ($course) {
            if ($course->start_date > date("php:Y-m-d")) {
                return $this->asJson([
                    'pay_url' => 'http://other2/pay'
                ]);
            } else {
                Yii::$app->response->statusCode = 403;
            }
        } else {
            Yii::$app->response->statusCode = 403;
        }
    }

    public function actionPaymentWebhook()
    {
        $order = UserOrder::findOne(Yii::$app->request->post()['order_id']);

        if ($order) {
            if (Yii::$app->request->post()['status'] == 'success') {
                $order->payment_status_id = PaymentStatus::getId('Успешно');
            } else {
                $order->payment_status_id = PaymentStatus::getId('Отклоненно');
            }
            $order->save(false);
            Yii::$app->response->statusCode = 204;
            return '';
        } else {
            Yii::$app->response->statusCode = 403;
        }
    }

    public function actionOrders()
    {

        $models = UserOrder::findAll(['user_id' => Yii::$app->user->id]);

        $result = [];

        foreach ($models as $value) {

            $course = Courses::findAll($value->course_id);
            foreach ($course as &$elem) {
                $elem->img = 'img/' . $elem->img;
                $elem->start_date = Yii::$app->formatter->asDate($elem->start_date, 'php:d-m-Y');
                $elem->end_date = Yii::$app->formatter->asDate($elem->end_date, 'php:d-m-Y');
            }

            $result[] = [
                'id' => $value->id,
                'payment_status' => PaymentStatus::getTitle($value->course_id),
                'course' => $course,
            ];
        }

        return $this->asJson([
            'data' => $result,
        ]);
    }

    public function actionCancel($id)
    {
        $model = UserOrder::findOne($id);
        if ($model) {
            if ($model->payment_status_id != 2) {
                $model->delete();
                return $this->asJson([
                    'status' => 'success'
                ]);
            } else {
                Yii::$app->response->statusCode = 418;
                return $this->asJson([
                    'status' => 'was payed'
                ]);
            }
        } else {
            Yii::$app->response->statusCode = 403;
        }
    }
}
