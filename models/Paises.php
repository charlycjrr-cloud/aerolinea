<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "paises".
 *
 * @property int $pais_id
 * @property string $codigo_iso
 * @property string $nombre
 * @property string|null $nacionalidad
 *
 * @property Aerolineas[] $aerolineas
 * @property Ciudades[] $ciudades
 * @property Pasajeros[] $pasajeros
 */
class Paises extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'paises';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nacionalidad'], 'default', 'value' => null],
            [['codigo_iso', 'nombre'], 'required'],
            [['codigo_iso'], 'string', 'max' => 2],
            [['nombre'], 'string', 'max' => 100],
            [['nacionalidad'], 'string', 'max' => 50],
            [['codigo_iso'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'pais_id' => 'Pais ID',
            'codigo_iso' => 'Codigo Iso',
            'nombre' => 'Nombre',
            'nacionalidad' => 'Nacionalidad',
        ];
    }

    /**
     * Gets query for [[Aerolineas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAerolineas()
    {
        return $this->hasMany(Aerolineas::class, ['pais_id' => 'pais_id']);
    }

    /**
     * Gets query for [[Ciudades]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCiudades()
    {
        return $this->hasMany(Ciudades::class, ['pais_id' => 'pais_id']);
    }

    /**
     * Gets query for [[Pasajeros]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPasajeros()
    {
        return $this->hasMany(Pasajeros::class, ['nacionalidad_id' => 'pais_id']);
    }

}
