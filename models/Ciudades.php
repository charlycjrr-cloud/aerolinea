<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ciudades".
 *
 * @property int $ciudad_id
 * @property int $pais_id
 * @property string $nombre
 * @property string $zona_horaria
 *
 * @property Aeropuertos[] $aeropuertos
 * @property Paises $pais
 */
class Ciudades extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ciudades';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pais_id', 'nombre', 'zona_horaria'], 'required'],
            [['pais_id'], 'integer'],
            [['nombre'], 'string', 'max' => 100],
            [['zona_horaria'], 'string', 'max' => 50],
            [['pais_id'], 'exist', 'skipOnError' => true, 'targetClass' => Paises::class, 'targetAttribute' => ['pais_id' => 'pais_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ciudad_id' => 'Ciudad ID',
            'pais_id' => 'Pais ID',
            'nombre' => 'Nombre',
            'zona_horaria' => 'Zona Horaria',
        ];
    }

    /**
     * Gets query for [[Aeropuertos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAeropuertos()
    {
        return $this->hasMany(Aeropuertos::class, ['ciudad_id' => 'ciudad_id']);
    }

    /**
     * Gets query for [[Pais]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPais()
    {
        return $this->hasOne(Paises::class, ['pais_id' => 'pais_id']);
    }

}
