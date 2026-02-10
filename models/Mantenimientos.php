<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mantenimientos".
 *
 * @property int $mantenimiento_id
 * @property int $avion_id
 * @property string $tipo
 * @property string $fecha_programada
 * @property string|null $fecha_inicio
 * @property string|null $fecha_fin
 * @property float|null $hora_empleada
 * @property string|null $descripcion
 * @property int|null $empleado_id
 * @property string|null $estado
 *
 * @property Aviones $avion
 * @property Empleados $empleado
 */
class Mantenimientos extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_PREVENTIVO = 'preventivo';
    const TIPO_CORRECTIVO = 'correctivo';
    const TIPO_REVISION = 'revision';
    const ESTADO_PROGRAMADO = 'programado';
    const ESTADO_EN_PROCESO = 'en_proceso';
    const ESTADO_COMPLETADO = 'completado';
    const ESTADO_CANCELADO = 'cancelado';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mantenimientos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_inicio', 'fecha_fin', 'hora_empleada', 'descripcion', 'empleado_id'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => 'programado'],
            [['avion_id', 'tipo', 'fecha_programada'], 'required'],
            [['avion_id', 'empleado_id'], 'integer'],
            [['tipo', 'descripcion', 'estado'], 'string'],
            [['fecha_programada', 'fecha_inicio', 'fecha_fin'], 'safe'],
            [['hora_empleada'], 'number'],
            ['tipo', 'in', 'range' => array_keys(self::optsTipo())],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['avion_id'], 'exist', 'skipOnError' => true, 'targetClass' => Aviones::class, 'targetAttribute' => ['avion_id' => 'avion_id']],
            [['empleado_id'], 'exist', 'skipOnError' => true, 'targetClass' => Empleados::class, 'targetAttribute' => ['empleado_id' => 'empleado_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'mantenimiento_id' => 'Mantenimiento ID',
            'avion_id' => 'Avion ID',
            'tipo' => 'Tipo',
            'fecha_programada' => 'Fecha Programada',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_fin' => 'Fecha Fin',
            'hora_empleada' => 'Hora Empleada',
            'descripcion' => 'Descripcion',
            'empleado_id' => 'Empleado ID',
            'estado' => 'Estado',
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
     * Gets query for [[Empleado]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleados::class, ['empleado_id' => 'empleado_id']);
    }


    /**
     * column tipo ENUM value labels
     * @return string[]
     */
    public static function optsTipo()
    {
        return [
            self::TIPO_PREVENTIVO => 'preventivo',
            self::TIPO_CORRECTIVO => 'correctivo',
            self::TIPO_REVISION => 'revision',
        ];
    }

    /**
     * column estado ENUM value labels
     * @return string[]
     */
    public static function optsEstado()
    {
        return [
            self::ESTADO_PROGRAMADO => 'programado',
            self::ESTADO_EN_PROCESO => 'en_proceso',
            self::ESTADO_COMPLETADO => 'completado',
            self::ESTADO_CANCELADO => 'cancelado',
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
    public function isTipoPreventivo()
    {
        return $this->tipo === self::TIPO_PREVENTIVO;
    }

    public function setTipoToPreventivo()
    {
        $this->tipo = self::TIPO_PREVENTIVO;
    }

    /**
     * @return bool
     */
    public function isTipoCorrectivo()
    {
        return $this->tipo === self::TIPO_CORRECTIVO;
    }

    public function setTipoToCorrectivo()
    {
        $this->tipo = self::TIPO_CORRECTIVO;
    }

    /**
     * @return bool
     */
    public function isTipoRevision()
    {
        return $this->tipo === self::TIPO_REVISION;
    }

    public function setTipoToRevision()
    {
        $this->tipo = self::TIPO_REVISION;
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
    public function isEstadoEnproceso()
    {
        return $this->estado === self::ESTADO_EN_PROCESO;
    }

    public function setEstadoToEnproceso()
    {
        $this->estado = self::ESTADO_EN_PROCESO;
    }

    /**
     * @return bool
     */
    public function isEstadoCompletado()
    {
        return $this->estado === self::ESTADO_COMPLETADO;
    }

    public function setEstadoToCompletado()
    {
        $this->estado = self::ESTADO_COMPLETADO;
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
}
