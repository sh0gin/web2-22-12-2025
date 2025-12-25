<?php

namespace app\models;

use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $email
 * @property string $password
 * @property int $role_id
 * @property string|null $authKey
 * @property string|null $name
 *
 * @property Role $role
 * @property UserOrder[] $userOrders
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{

   public const REG = 'register';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['authKey', 'name'], 'default', 'value' => null],
            [['role_id'], 'default', 'value' => 1],
            [['email', 'password'], 'required'],
            [['role_id'], 'integer'],
            [['email', 'password', 'authKey', 'name'], 'string', 'max' => 255],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::class, 'targetAttribute' => ['role_id' => 'id']],
            ['email', 'unique', 'on' => self::REG],
            ['password', 'match', 'pattern' => '/(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[_#!%])/', "message" => 'обязательное, минимум 3 символа, с содержанием минимум одного символа верхнего и нижнего регистра, одной цифры и один из спецсимволов «_», «#», «!», «%»', 'on' => self::REG],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Электронная почта',
            'password' => 'Пароль',
            'role_id' => 'Роль в системе',
            'authKey' => 'Auth Key',
            'name' => 'Имя',
        ];
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    /**
     * Gets query for [[UserOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserOrders()
    {
        return $this->hasMany(UserOrder::class, ['user_id' => 'id']);
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['authKey' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    public function getIsAdmin()
    {
        return $this->role_id == 2;
    }

    public static function findByUsername($email) {
            return self::findOne(['email' => $email]);
    }
    
    public function validatePassword($password) {
        return Yii::$app->security->validatePassword($password, $this->password);
    }
}
