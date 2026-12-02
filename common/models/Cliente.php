<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "cliente".
 *
 * @property int $id
 * @property string|null $nome
 * @property string|null $email
 * @property string|null $telefone
 * @property string|null $password_hash
 * @property string|null $data_nascimento
 * @property string|null $morada
 */
class Cliente extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cliente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'email', 'telefone', 'password_hash', 'data_nascimento', 'morada'], 'default', 'value' => null],
            [['data_nascimento'], 'safe'],
            [['nome', 'email'], 'string', 'max' => 150],
            [['telefone'], 'string', 'max' => 45],
            [['password_hash', 'morada'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'email' => 'Email',
            'telefone' => 'Telefone',
            'password_hash' => 'Password Hash',
            'data_nascimento' => 'Data Nascimento',
            'morada' => 'Morada',
        ];
    }
    public function getUser()
    {
        return $this->hasOne(
            User::class,
            ['id' => 'user_id']
        );
    }


}
