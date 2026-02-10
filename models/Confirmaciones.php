<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "confirmaciones".
 *
 * @property int $confirmacion_id
 * @property int $boleto_id
 * @property string $tipo
 * @property int $empleado_id
 * @property int $aeropuerto_id
 * @property string $hora_confirmacion
 * @property string $puerta_asignada
 * @property string $observacion
 *
 * @property Aeropuertos $aeropuerto
 * @property Boletos $boleto
 * @property Equipajes[] $equipajes
 */
class Confirmaciones extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_ONLINE = 'online';
    const TIPO_MOSTRADOR = 'mostrador';
    const TIPO_KIOSKO = 'kiosko';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'confirmaciones';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['boleto_id', 'tipo', 'empleado_id', 'aeropuerto_id', 'puerta_asignada', 'observacion'], 'required'],
            [['boleto_id', 'empleado_id', 'aeropuerto_id'], 'integer'],
            [['tipo', 'observacion'], 'string'],
            [['hora_confirmacion'], 'safe'],
            [['puerta_asignada'], 'string', 'max' => 10],
            ['tipo', 'in', 'range' => array_keys(self::optsTipo())],
            [['boleto_id'], 'unique'],
            [['boleto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Boletos::class, 'targetAttribute' => ['boleto_id' => 'boleto_id']],
            [['aeropuerto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aeropuertos::class, 'targetAttribute' => ['aeropuerto_id' => 'aeropuerto_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'confirmacion_id' => 'Confirmacion ID',
            'boleto_id' => 'Boleto ID',
            'tipo' => 'Tipo',
            'empleado_id' => 'Empleado ID',
            'aeropuerto_id' => 'Aeropuerto ID',
            'hora_confirmacion' => 'Hora Confirmacion',
            'puerta_asignada' => 'Puerta Asignada',
            'observacion' => 'Observacion',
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
     * Gets query for [[Boleto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoleto()
    {
        return $this->hasOne(Boletos::class, ['boleto_id' => 'boleto_id']);
    }

    /**
     * Gets query for [[Equipajes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEquipajes()
    {
        return $this->hasMany(Equipajes::class, ['confirmacion_id' => 'confirmacion_id']);
    }


    /**
     * column tipo ENUM value labels
     * @return string[]
     */
    public static function optsTipo()
    {
        return [
            self::TIPO_ONLINE => 'online',
            self::TIPO_MOSTRADOR => 'mostrador',
            self::TIPO_KIOSKO => 'kiosko',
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
    public function isTipoOnline()
    {
        return $this->tipo === self::TIPO_ONLINE;
    }

    public function setTipoToOnline()
    {
        $this->tipo = self::TIPO_ONLINE;
    }

    /**
     * @return bool
     */
    public function isTipoMostrador()
    {
        return $this->tipo === self::TIPO_MOSTRADOR;
    }

    public function setTipoToMostrador()
    {
        $this->tipo = self::TIPO_MOSTRADOR;
    }

    /**
     * @return bool
     */
    public function isTipoKiosko()
    {
        return $this->tipo === self::TIPO_KIOSKO;
    }

    public function setTipoToKiosko()
    {
        $this->tipo = self::TIPO_KIOSKO;
    }
}
