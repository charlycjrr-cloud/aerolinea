<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "asientos".
 *
 * @property int $asiento_id
 * @property int $avion_id
 * @property string $numero_asiento
 * @property int $fila
 * @property string $columna
 * @property string $tipo
 * @property string $extra
 * @property string $estado
 * @property int $clase_id
 *
 * @property Aviones $avion
 * @property ClasesAsiento $clase
 */
class Asientos extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_VENTANA = 'ventana';
    const TIPO_PASILLO = 'pasillo';
    const TIPO_CENTRO = 'centro';
    const ESTADO_DISPONIBLE = 'disponible';
    const ESTADO_OCUPADO = 'ocupado';
    const ESTADO_AVERIADO = 'averiado';
    const ESTADO_RESERVADO = 'reservado';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'asientos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['estado'], 'default', 'value' => 'disponible'],
            [['clase_id'], 'default', 'value' => 1],
            [['avion_id', 'numero_asiento', 'fila', 'columna', 'tipo', 'extra'], 'required'],
            [['avion_id', 'fila', 'clase_id'], 'integer'],
            [['tipo', 'extra', 'estado'], 'string'],
            [['numero_asiento'], 'string', 'max' => 4],
            [['columna'], 'string', 'max' => 1],
            ['tipo', 'in', 'range' => array_keys(self::optsTipo())],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['avion_id', 'numero_asiento'], 'unique', 'targetAttribute' => ['avion_id', 'numero_asiento']],
            [['avion_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aviones::class, 'targetAttribute' => ['avion_id' => 'avion_id']],
            [['clase_id'], 'exist', 'skipOnError' => true, 'targetClass' => ClasesAsiento::class, 'targetAttribute' => ['clase_id' => 'clase_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'asiento_id' => 'Asiento ID',
            'avion_id' => 'Avion ID',
            'numero_asiento' => 'Numero Asiento',
            'fila' => 'Fila',
            'columna' => 'Columna',
            'tipo' => 'Tipo',
            'extra' => 'Extra',
            'estado' => 'Estado',
            'clase_id' => 'Clase ID',
        ];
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
     * Gets query for [[Clase]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClase()
    {
        return $this->hasOne(ClasesAsiento::class, ['clase_id' => 'clase_id']);
    }


    /**
     * column tipo ENUM value labels
     * @return string[]
     */
    public static function optsTipo()
    {
        return [
            self::TIPO_VENTANA => 'ventana',
            self::TIPO_PASILLO => 'pasillo',
            self::TIPO_CENTRO => 'centro',
        ];
    }

    /**
     * column estado ENUM value labels
     * @return string[]
     */
    public static function optsEstado()
    {
        return [
            self::ESTADO_DISPONIBLE => 'disponible',
            self::ESTADO_OCUPADO => 'ocupado',
            self::ESTADO_AVERIADO => 'averiado',
            self::ESTADO_RESERVADO => 'reservado',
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
    public function isTipoVentana()
    {
        return $this->tipo === self::TIPO_VENTANA;
    }

    public function setTipoToVentana()
    {
        $this->tipo = self::TIPO_VENTANA;
    }

    /**
     * @return bool
     */
    public function isTipoPasillo()
    {
        return $this->tipo === self::TIPO_PASILLO;
    }

    public function setTipoToPasillo()
    {
        $this->tipo = self::TIPO_PASILLO;
    }

    /**
     * @return bool
     */
    public function isTipoCentro()
    {
        return $this->tipo === self::TIPO_CENTRO;
    }

    public function setTipoToCentro()
    {
        $this->tipo = self::TIPO_CENTRO;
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
    public function isEstadoDisponible()
    {
        return $this->estado === self::ESTADO_DISPONIBLE;
    }

    public function setEstadoToDisponible()
    {
        $this->estado = self::ESTADO_DISPONIBLE;
    }

    /**
     * @return bool
     */
    public function isEstadoOcupado()
    {
        return $this->estado === self::ESTADO_OCUPADO;
    }

    public function setEstadoToOcupado()
    {
        $this->estado = self::ESTADO_OCUPADO;
    }

    /**
     * @return bool
     */
    public function isEstadoAveriado()
    {
        return $this->estado === self::ESTADO_AVERIADO;
    }

    public function setEstadoToAveriado()
    {
        $this->estado = self::ESTADO_AVERIADO;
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
}
