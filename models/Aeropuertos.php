<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "aeropuertos".
 *
 * @property int $aeropuerto_id
 * @property string $codigo_iata
 * @property string $nombre
 * @property int $ciudad_id
 * @property int $pista
 * @property int|null $estado_id
 *
 * @property Ciudades $ciudad
 * @property Confirmaciones[] $confirmaciones
 * @property Estados $estado
 * @property Tiendas[] $tiendas
 * @property Vuelos[] $vuelos
 * @property Vuelos[] $vuelos0
 */
class Aeropuertos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'aeropuertos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['estado_id'], 'default', 'value' => 1],
            [['codigo_iata', 'nombre', 'ciudad_id'], 'required'],
            [['ciudad_id', 'pista', 'estado_id'], 'integer'],
            [['codigo_iata'], 'string', 'max' => 3],
            [['nombre'], 'string', 'max' => 100],
            [['codigo_iata'], 'unique'],
            [['ciudad_id'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudades::class, 'targetAttribute' => ['ciudad_id' => 'ciudad_id']],
            [['estado_id'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['estado_id' => 'estado_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'aeropuerto_id' => 'Aeropuerto ID',
            'codigo_iata' => 'Codigo Iata',
            'nombre' => 'Nombre',
            'ciudad_id' => 'Ciudad ID',
            'pista' => 'Pista',
            'estado_id' => 'Estado ID',
        ];
    }

    /**
     * Gets query for [[Ciudad]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCiudad()
    {
        return $this->hasOne(Ciudades::class, ['ciudad_id' => 'ciudad_id']);
    }

    /**
     * Gets query for [[Confirmaciones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConfirmaciones()
    {
        return $this->hasMany(Confirmaciones::class, ['aeropuerto_id' => 'aeropuerto_id']);
    }

    /**
     * Gets query for [[Estado]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEstado()
    {
        return $this->hasOne(Estados::class, ['estado_id' => 'estado_id']);
    }

    /**
     * Gets query for [[Tiendas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiendas()
    {
        return $this->hasMany(Tiendas::class, ['aeropuerto_id' => 'aeropuerto_id']);
    }

    /**
     * Gets query for [[Vuelos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVuelos()
    {
        return $this->hasMany(Vuelos::class, ['aeropuerto_salida_id' => 'aeropuerto_id']);
    }

    /**
     * Gets query for [[Vuelos0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVuelos0()
    {
        return $this->hasMany(Vuelos::class, ['aeropuerto_llegada_id' => 'aeropuerto_id']);
    }

}
