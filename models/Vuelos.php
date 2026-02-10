<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "vuelos".
 *
 * @property int $vuelo_id
 * @property int $aerolinea_id
 * @property string $codigo_vuelo
 * @property int $aeropuerto_salida_id
 * @property int $aeropuerto_llegada_id
 * @property int $avion_id
 * @property string $fecha_programada
 * @property string|null $puerta_salida
 * @property string|null $puerta_llegada
 * @property string|null $estado
 *
 * @property Aerolineas $aerolinea
 * @property Aeropuertos $aeropuertoLlegada
 * @property Aeropuertos $aeropuertoSalida
 * @property Aviones $avion
 * @property Boletos[] $boletos
 */
class Vuelos extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ESTADO_PROGRAMADO = 'programado';
    const ESTADO_EMBARCANDO = 'embarcando';
    const ESTADO_EN_VUELO = 'en_vuelo';
    const ESTADO_ATERRIZADO = 'aterrizado';
    const ESTADO_CANCELADO = 'cancelado';
    const ESTADO_RETRASADO = 'retrasado';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'vuelos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['puerta_salida', 'puerta_llegada'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => 'programado'],
            [['aerolinea_id', 'codigo_vuelo', 'aeropuerto_salida_id', 'aeropuerto_llegada_id', 'avion_id', 'fecha_programada'], 'required'],
            [['aerolinea_id', 'aeropuerto_salida_id', 'aeropuerto_llegada_id', 'avion_id'], 'integer'],
            [['fecha_programada'], 'safe'],
            [['estado'], 'string'],
            [['codigo_vuelo', 'puerta_salida', 'puerta_llegada'], 'string', 'max' => 10],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['codigo_vuelo'], 'unique'],
            [['aerolinea_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aerolineas::class, 'targetAttribute' => ['aerolinea_id' => 'aerolinea_id']],
            [['aeropuerto_salida_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aeropuertos::class, 'targetAttribute' => ['aeropuerto_salida_id' => 'aeropuerto_id']],
            [['aeropuerto_llegada_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aeropuertos::class, 'targetAttribute' => ['aeropuerto_llegada_id' => 'aeropuerto_id']],
            [['avion_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aviones::class, 'targetAttribute' => ['avion_id' => 'avion_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'vuelo_id' => 'Vuelo ID',
            'aerolinea_id' => 'Aerolinea ID',
            'codigo_vuelo' => 'Codigo Vuelo',
            'aeropuerto_salida_id' => 'Aeropuerto Salida ID',
            'aeropuerto_llegada_id' => 'Aeropuerto Llegada ID',
            'avion_id' => 'Avion ID',
            'fecha_programada' => 'Fecha Programada',
            'puerta_salida' => 'Puerta Salida',
            'puerta_llegada' => 'Puerta Llegada',
            'estado' => 'Estado',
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
     * Gets query for [[AeropuertoLlegada]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAeropuertoLlegada()
    {
        return $this->hasOne(Aeropuertos::class, ['aeropuerto_id' => 'aeropuerto_llegada_id']);
    }

    /**
     * Gets query for [[AeropuertoSalida]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAeropuertoSalida()
    {
        return $this->hasOne(Aeropuertos::class, ['aeropuerto_id' => 'aeropuerto_salida_id']);
    }

    /**
     * Gets query for [[Avion]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAvion()
    {
        return $this->hasOne(Aviones::class, ['avion_id' => 'avion_id']);
    }

    /**
     * Gets query for [[Boletos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoletos()
    {
        return $this->hasMany(Boletos::class, ['vuelo_id' => 'vuelo_id']);
    }


    /**
     * column estado ENUM value labels
     * @return string[]
     */
    public static function optsEstado()
    {
        return [
            self::ESTADO_PROGRAMADO => 'programado',
            self::ESTADO_EMBARCANDO => 'embarcando',
            self::ESTADO_EN_VUELO => 'en_vuelo',
            self::ESTADO_ATERRIZADO => 'aterrizado',
            self::ESTADO_CANCELADO => 'cancelado',
            self::ESTADO_RETRASADO => 'retrasado',
        ];
    }

    /**
     * @return string
     */
    public function displayEstado()
    {
        return self::optsEstado()[$this->estado];
    }

    /**
     * @return bool
     */
    public function isEstadoProgramado()
    {
        return $this->estado === self::ESTADO_PROGRAMADO;
    }

    public function setEstadoToProgramado()
    {
        $this->estado = self::ESTADO_PROGRAMADO;
    }

    /**
     * @return bool
     */
    public function isEstadoEmbarcando()
    {
        return $this->estado === self::ESTADO_EMBARCANDO;
    }

    public function setEstadoToEmbarcando()
    {
        $this->estado = self::ESTADO_EMBARCANDO;
    }

    /**
     * @return bool
     */
    public function isEstadoEnvuelo()
    {
        return $this->estado === self::ESTADO_EN_VUELO;
    }

    public function setEstadoToEnvuelo()
    {
        $this->estado = self::ESTADO_EN_VUELO;
    }

    /**
     * @return bool
     */
    public function isEstadoAterrizado()
    {
        return $this->estado === self::ESTADO_ATERRIZADO;
    }

    public function setEstadoToAterrizado()
    {
        $this->estado = self::ESTADO_ATERRIZADO;
    }

    /**
     * @return bool
     */
    public function isEstadoCancelado()
    {
        return $this->estado === self::ESTADO_CANCELADO;
    }

    public function setEstadoToCancelado()
    {
        $this->estado = self::ESTADO_CANCELADO;
    }

    /**
     * @return bool
     */
    public function isEstadoRetrasado()
    {
        return $this->estado === self::ESTADO_RETRASADO;
    }

    public function setEstadoToRetrasado()
    {
        $this->estado = self::ESTADO_RETRASADO;
    }
}
