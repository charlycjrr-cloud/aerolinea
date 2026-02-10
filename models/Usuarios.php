<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "usuarios".
 *
 * @property int $usuario_id
 *
 * @property Pasajeros $pasajeros
 */
class Usuarios extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usuarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'usuario_id' => 'Usuario ID',
        ];
    }

    /**
     * Gets query for [[Pasajeros]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPasajeros()
    {
        return $this->hasOne(Pasajeros::class, ['usuario_id' => 'usuario_id']);
    }

}
