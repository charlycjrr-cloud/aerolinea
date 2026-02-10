<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tiendas".
 *
 * @property int $tienda_id
 * @property int $aeropuerto_id
 * @property string $nombre
 * @property string|null $tipo
 * @property string|null $ubicacion
 * @property string|null $horario_apertura
 * @property string|null $horario_cierre
 * @property int|null $estado_id
 *
 * @property Aeropuertos $aeropuerto
 * @property Estados $estado
 */
class Tiendas extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_RESTAURANTE = 'restaurante';
    const TIPO_DUTY_FREE = 'duty_free';
    const TIPO_REGALOS = 'regalos';
    const TIPO_ROPA = 'ropa';
    const TIPO_ELECTRONICA = 'electronica';
    const TIPO_FARMACIA = 'farmacia';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tiendas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo', 'ubicacion', 'horario_apertura', 'horario_cierre'], 'default', 'value' => null],
            [['estado_id'], 'default', 'value' => 1],
            [['aeropuerto_id', 'nombre'], 'required'],
            [['aeropuerto_id', 'estado_id'], 'integer'],
            [['tipo'], 'string'],
            [['horario_apertura', 'horario_cierre'], 'safe'],
            [['nombre'], 'string', 'max' => 100],
            [['ubicacion'], 'string', 'max' => 50],
            ['tipo', 'in', 'range' => array_keys(self::optsTipo())],
            [['estado_id'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['estado_id' => 'estado_id']],
            [['aeropuerto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aeropuertos::class, 'targetAttribute' => ['aeropuerto_id' => 'aeropuerto_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'tienda_id' => 'Tienda ID',
            'aeropuerto_id' => 'Aeropuerto ID',
            'nombre' => 'Nombre',
            'tipo' => 'Tipo',
            'ubicacion' => 'Ubicacion',
            'horario_apertura' => 'Horario Apertura',
            'horario_cierre' => 'Horario Cierre',
            'estado_id' => 'Estado ID',
        ];
    }

    /**
     * Gets query for [[Aeropuerto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAeropuerto()
    {
        return $this->hasOne(Aeropuertos::class, ['aeropuerto_id' => 'aeropuerto_id']);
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
     * column tipo ENUM value labels
     * @return string[]
     */
    public static function optsTipo()
    {
        return [
            self::TIPO_RESTAURANTE => 'restaurante',
            self::TIPO_DUTY_FREE => 'duty_free',
            self::TIPO_REGALOS => 'regalos',
            self::TIPO_ROPA => 'ropa',
            self::TIPO_ELECTRONICA => 'electronica',
            self::TIPO_FARMACIA => 'farmacia',
        ];
    }

    /**
     * @return string
     */
    public function displayTipo()
    {
        return self::optsTipo()[$this->tipo];
    }

    /**
     * @return bool
     */
    public function isTipoRestaurante()
    {
        return $this->tipo === self::TIPO_RESTAURANTE;
    }

    public function setTipoToRestaurante()
    {
        $this->tipo = self::TIPO_RESTAURANTE;
    }

    /**
     * @return bool
     */
    public function isTipoDutyfree()
    {
        return $this->tipo === self::TIPO_DUTY_FREE;
    }

    public function setTipoToDutyfree()
    {
        $this->tipo = self::TIPO_DUTY_FREE;
    }

    /**
     * @return bool
     */
    public function isTipoRegalos()
    {
        return $this->tipo === self::TIPO_REGALOS;
    }

    public function setTipoToRegalos()
    {
        $this->tipo = self::TIPO_REGALOS;
    }

    /**
     * @return bool
     */
    public function isTipoRopa()
    {
        return $this->tipo === self::TIPO_ROPA;
    }

    public function setTipoToRopa()
    {
        $this->tipo = self::TIPO_ROPA;
    }

    /**
     * @return bool
     */
    public function isTipoElectronica()
    {
        return $this->tipo === self::TIPO_ELECTRONICA;
    }

    public function setTipoToElectronica()
    {
        $this->tipo = self::TIPO_ELECTRONICA;
    }

    /**
     * @return bool
     */
    public function isTipoFarmacia()
    {
        return $this->tipo === self::TIPO_FARMACIA;
    }

    public function setTipoToFarmacia()
    {
        $this->tipo = self::TIPO_FARMACIA;
    }
}
