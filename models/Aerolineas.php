<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "aerolineas".
 *
 * @property int $aerolinea_id
 * @property string $codigo_iata
 * @property string $nombre
 * @property int $pais_id
 * @property string $fecha_fundacion
 * @property int|null $estado_id
 *
 * @property Aviones[] $aviones
 * @property Estados $estado
 * @property Paises $pais
 * @property Vuelos[] $vuelos
 */
class Aerolineas extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'aerolineas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['estado_id'], 'default', 'value' => 1],
            [['codigo_iata', 'nombre', 'pais_id', 'fecha_fundacion'], 'required'],
            [['pais_id', 'estado_id'], 'integer'],
            [['fecha_fundacion'], 'safe'],
            [['codigo_iata'], 'string', 'max' => 2],
            [['nombre'], 'string', 'max' => 100],
            [['codigo_iata'], 'unique'],
            [['pais_id'], 'exist', 'skipOnError' => true, 'targetClass' => Paises::class, 'targetAttribute' => ['pais_id' => 'pais_id']],
            [['estado_id'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['estado_id' => 'estado_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'aerolinea_id' => 'Aerolinea ID',
            'codigo_iata' => 'Codigo Iata',
            'nombre' => 'Nombre',
            'pais_id' => 'Pais ID',
            'fecha_fundacion' => 'Fecha Fundacion',
            'estado_id' => 'Estado ID',
        ];
    }

    /**
     * Gets query for [[Aviones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAviones()
    {
        return $this->hasMany(Aviones::class, ['aerolinea_id' => 'aerolinea_id']);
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
     * Gets query for [[Pais]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPais()
    {
        return $this->hasOne(Paises::class, ['pais_id' => 'pais_id']);
    }

    /**
     * Gets query for [[Vuelos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVuelos()
    {
        return $this->hasMany(Vuelos::class, ['aerolinea_id' => 'aerolinea_id']);
    }

}
