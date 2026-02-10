<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "boletos".
 *
 * @property int $boleto_id
 * @property string $codigo_boleto
 * @property int $vuelo_id
 * @property int $pasajero_id
 * @property int $asiento_id
 * @property float $precio
 * @property string $estado
 * @property string $fecha_emision
 * @property string $fecha_confirmacion
 * @property string $fecha_abordaje
 * @property int $clase_id
 *
 * @property ClasesAsiento $clase
 * @property Confirmaciones $confirmaciones
 * @property Equipajes[] $equipajes
 * @property Pasajeros $pasajero
 * @property Vuelos $vuelo
 */
class Boletos extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ESTADO_RESERVADO = 'reservado';
    const ESTADO_PAGADO = 'pagado';
    const ESTADO_CHECKIN = 'checkin';
    const ESTADO_ABORDADO = 'abordado';
    const ESTADO_CANCELADO = 'cancelado';
    const ESTADO_USADO = 'usado';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'boletos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['estado'], 'default', 'value' => 'reservado'],
            [['clase_id'], 'default', 'value' => 1],
            [['codigo_boleto', 'vuelo_id', 'pasajero_id', 'asiento_id', 'precio', 'fecha_confirmacion', 'fecha_abordaje'], 'required'],
            [['vuelo_id', 'pasajero_id', 'asiento_id', 'clase_id'], 'integer'],
            [['precio'], 'number'],
            [['estado'], 'string'],
            [['fecha_emision', 'fecha_confirmacion', 'fecha_abordaje'], 'safe'],
            [['codigo_boleto'], 'string', 'max' => 13],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['codigo_boleto'], 'unique'],
            [['vuelo_id', 'asiento_id'], 'unique', 'targetAttribute' => ['vuelo_id', 'asiento_id']],
            [['vuelo_id'], 'exist', 'skipOnError' => true, 'targetClass' => Vuelos::class, 'targetAttribute' => ['vuelo_id' => 'vuelo_id']],
            [['pasajero_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pasajeros::class, 'targetAttribute' => ['pasajero_id' => 'pasajero_id']],
            [['clase_id'], 'exist', 'skipOnError' => true, 'targetClass' => ClasesAsiento::class, 'targetAttribute' => ['clase_id' => 'clase_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'boleto_id' => 'Boleto ID',
            'codigo_boleto' => 'Codigo Boleto',
            'vuelo_id' => 'Vuelo ID',
            'pasajero_id' => 'Pasajero ID',
            'asiento_id' => 'Asiento ID',
            'precio' => 'Precio',
            'estado' => 'Estado',
            'fecha_emision' => 'Fecha Emision',
            'fecha_confirmacion' => 'Fecha Confirmacion',
            'fecha_abordaje' => 'Fecha Abordaje',
            'clase_id' => 'Clase ID',
        ];
    }

    /**
     * Gets query for [[Clase]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClase()
    {
        return $this->hasOne(ClasesAsiento::class, ['clase_id' => 'clase_id']);
    }

    /**
     * Gets query for [[Confirmaciones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConfirmaciones()
    {
        return $this->hasOne(Confirmaciones::class, ['boleto_id' => 'boleto_id']);
    }

    /**
     * Gets query for [[Equipajes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEquipajes()
    {
        return $this->hasMany(Equipajes::class, ['boleto_id' => 'boleto_id']);
    }

    /**
     * Gets query for [[Pasajero]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPasajero()
    {
        return $this->hasOne(Pasajeros::class, ['pasajero_id' => 'pasajero_id']);
    }

    /**
     * Gets query for [[Vuelo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVuelo()
    {
        return $this->hasOne(Vuelos::class, ['vuelo_id' => 'vuelo_id']);
    }


    /**
     * column estado ENUM value labels
     * @return string[]
     */
    public static function optsEstado()
    {
        return [
            self::ESTADO_RESERVADO => 'reservado',
            self::ESTADO_PAGADO => 'pagado',
            self::ESTADO_CHECKIN => 'checkin',
            self::ESTADO_ABORDADO => 'abordado',
            self::ESTADO_CANCELADO => 'cancelado',
            self::ESTADO_USADO => 'usado',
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
    public function isEstadoReservado()
    {
        return $this->estado === self::ESTADO_RESERVADO;
    }

    public function setEstadoToReservado()
    {
        $this->estado = self::ESTADO_RESERVADO;
    }

    /**
     * @return bool
     */
    public function isEstadoPagado()
    {
        return $this->estado === self::ESTADO_PAGADO;
    }

    public function setEstadoToPagado()
    {
        $this->estado = self::ESTADO_PAGADO;
    }

    /**
     * @return bool
     */
    public function isEstadoCheckin()
    {
        return $this->estado === self::ESTADO_CHECKIN;
    }

    public function setEstadoToCheckin()
    {
        $this->estado = self::ESTADO_CHECKIN;
    }

    /**
     * @return bool
     */
    public function isEstadoAbordado()
    {
        return $this->estado === self::ESTADO_ABORDADO;
    }

    public function setEstadoToAbordado()
    {
        $this->estado = self::ESTADO_ABORDADO;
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
    public function isEstadoUsado()
    {
        return $this->estado === self::ESTADO_USADO;
    }

    public function setEstadoToUsado()
    {
        $this->estado = self::ESTADO_USADO;
    }
}
