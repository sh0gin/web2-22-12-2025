<?php

namespace app\models;

use Yii;
use yii\helpers\VarDumper;

/**
 * This is the model class for table "courses".
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $hours
 * @property string $img
 * @property string $start_date
 * @property string $end_date
 * @property float $price
 *
 * @property UserOrder[] $userOrders
 * @property Video[] $videos
 */
class Courses extends \yii\db\ActiveRecord
{
    public const CREATE = 'create';
    public $image_file;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'courses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'description', 'hours', 'img', 'start_date', 'end_date', 'price'], 'required'],
            [['hours'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['price'], 'number'],
            [['name'], 'string', 'max' => 30],
            [['description'], 'string', 'max' => 100],
            [['hours'], 'compare', 'compareValue' => 10, 'operator' => '<='],
            [['price'], 'compare', 'compareValue' => 100, 'operator' => '>='],
            ['image_file', 'file', 'maxSize' => 1024 * 2000, "skipOnEmpty" => false, 'extensions' => ['jpg', 'jpeg'], 'on' => self::CREATE],
            ['image_file', 'file', 'maxSize' => 1024 * 2000, 'extensions' => ['jpg', 'jpeg'], "skipOnEmpty" => true],
            [['start_date', 'end_date'], 'validateDate'],
            [['start_date', 'end_date'], 'date', 'format' => 'php:d-m-Y'],
            [
                'end_date',
                'compare',
                'compareAttribute' => 'start_date',
                'operator' => '>=',
                'message' => 'Дата начала курса не может быть больше даты конца!'
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'description' => 'Описание',
            'hours' => 'Продолжительность(в часах)',
            'img' => 'Обложка курса',
            'start_date' => 'Дата начала',
            'end_date' => 'Дата окончания',
            'price' => 'Цена',
            'image_file' => 'Обложка курса'
        ];
    }

    public function validateDate($attribute, $params) {
        $dateString = $this->$attribute;
        $date = \Datetime::createFromFormat('d-m-Y', $dateString);

        if (!$date || $dateString != Yii::$app->formatter->asDate($date, 'php:d-m-Y')) {
            $this->addError($attribute, 'Дата должна быть валидной');
        }
        if ($date <= new \DateTime()) {
            $this->addError($attribute, 'Дата уже прошла');
        }
    }

    /**
     * Gets query for [[UserOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserOrders()
    {
        return $this->hasMany(UserOrder::class, ['course_id' => 'id']);
    }

    /**
     * Gets query for [[Videos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideos()
    {
        return $this->hasMany(Video::class, ['courses_id' => 'id']);
    }

    public function upload()
    {
        $this->image_file->saveAs('img/' . $this->image_file->name);
        $im = file_get_contents('img/' . $this->image_file->name);
        $img = imagecreatefromstring($im);

        $width = imagesx($img);
        $height = imagesy($img);
        $maxWidth = 300;
        $maxHeight = 300;

        $ratioWidth = $maxWidth / $width;
        $ratioHeight = $maxHeight / $height;
        $ratio = min($ratioWidth, $ratioHeight);

        $newWidth = $ratio * $width;
        $newHeight = $ratio * $height;

        $thumb = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        $path = 'mpic_' . Yii::$app->security->generateRandomString(5) . '.' . $this->image_file->extension;
        imagejpeg($thumb, 'img/' . $path);
        return $path;
    }
}
