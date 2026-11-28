<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "User".
 *
 * @property int $id
 * @property string $FIO
 * @property string $phone
 * @property string $password
 * @property string $username
 * @property string $email
 */
class User extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'User';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['FIO', 'phone', 'password', 'username', 'email'], 'required'],
            [['FIO', 'password', 'username'], 'string', 'max' => 255],
            [['phone', 'email'], 'string', 'max' => 25],
            [['username'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'FIO' => 'Fio',
            'phone' => 'Phone',
            'password' => 'Password',
            'username' => 'Username',
            'email' => 'Email',
        ];
    }

}
