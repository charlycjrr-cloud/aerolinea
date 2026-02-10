<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "aviones".
 *
 * @property int $avion_id
 * @property int $aerolinea_id
 * @property string $matricula
 * @property string $modelo
 * @property int $capacidad_pasajero
 * @property string $ano_fabricacion
 * @property float $hora_vuelo_total
 * @property int|null $estado_id
 *
 * @property Aerolineas $aerolinea
 * @property Asientos[] $asientos
 * @property Estados $estado
 * @property Mantenimientos[] $mantenimientos
 * @property Vuelos[] $vuelos
 */
class Aviones extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'aviones';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['hora_vuelo_total'], 'default', 'value' => 0.00],
            [['estado_id'], 'default', 'value' => 1],
            [['aerolinea_id', 'matricula', 'modelo', 'capacidad_pasajero', 'ano_fabricacion'], 'required'],
            [['aerolinea_id', 'capacidad_pasajero', 'estado_id'], 'integer'],
            [['ano_fabricacion'], 'safe'],
            [['hora_vuelo_total'], 'number'],
            [['matricula'], 'string', 'max' => 10],
            [['modelo'], 'string', 'max' => 50],
            [['matricula'], 'unique'],
            [['aerolinea_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aerolineas::class, 'targetAttribute' => ['aerolinea_id' => 'aerolinea_id']],
            [['estado_id'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['estado_id' => 'estado_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'avion_id' => 'Avion ID',
            'aerolinea_id' => 'Aerolinea ID',
            'matricula' => 'Matricula',
            'modelo' => 'Modelo',
            'capacidad_pasajero' => 'Capacidad Pasajero',
            'ano_fabricacion' => 'Ano Fabricacion',
            'hora_vuelo_total' => 'Hora Vuelo Total',
            'estado_id' => 'Estado ID',
        ];
    }

    /**
     * Gets query for [[Aerolinea]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAerolinea()
    {
        return $this->hasOne(Aerolineas::class, ['aerolinea_id' => 'aerolinea_id']);
    }

    /**
     * Gets query for [[Asientos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAsientos()
    {
        return $this->hasMany(Asientos::class, ['avion_id' => 'avion_id']);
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
     * Gets query for [[Mantenimientos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMantenimientos()
    {
        return $this->hasMany(Mantenimientos::class, ['avion_id' => 'avion_id']);
    }

    /**
     * Gets query for [[Vuelos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVuelos()
    {
        return $this->hasMany(Vuelos::class, ['avion_id' => 'avion_id']);
    }

}
