<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleados".
 *
 * @property int $empleado_id
 * @property int $usuario_id
 * @property int $aeropuerto_id
 * @property int $aerolinea_id
 * @property string $numero_empleado
 * @property string $nombre
 * @property string $apellido_paterno
 * @property string $apellido_materno
 * @property string $puesto
 * @property string $fecha_contratacion
 * @property int|null $estado_id
 *
 * @property Estados $estado
 * @property Mantenimientos[] $mantenimientos
 */
class Empleados extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const PUESTO_PILOTO = 'piloto';
    const PUESTO_SOBRECARGO = 'sobrecargo';
    const PUESTO_SEGURIDAD = 'seguridad';
    const PUESTO_MOSTRADOR = 'mostrador';
    const PUESTO_MIGRACION = 'migracion';
    const PUESTO_MANTENIMIENTO = 'mantenimiento';
    const PUESTO_LIMPIEZA = 'limpieza';
    const PUESTO_ADMINISTRATIVO = 'administrativo';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleados';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['estado_id'], 'default', 'value' => 1],
            [['usuario_id', 'aeropuerto_id', 'aerolinea_id', 'numero_empleado', 'nombre', 'apellido_paterno', 'apellido_materno', 'puesto', 'fecha_contratacion'], 'required'],
            [['usuario_id', 'aeropuerto_id', 'aerolinea_id', 'estado_id'], 'integer'],
            [['puesto'], 'string'],
            [['fecha_contratacion'], 'safe'],
            [['numero_empleado'], 'string', 'max' => 20],
            [['nombre', 'apellido_paterno', 'apellido_materno'], 'string', 'max' => 50],
            ['puesto', 'in', 'range' => array_keys(self::optsPuesto())],
            [['numero_empleado'], 'unique'],
            [['usuario_id'], 'unique'],
            [['estado_id'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['estado_id' => 'estado_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'empleado_id' => 'Empleado ID',
            'usuario_id' => 'Usuario ID',
            'aeropuerto_id' => 'Aeropuerto ID',
            'aerolinea_id' => 'Aerolinea ID',
            'numero_empleado' => 'Numero Empleado',
            'nombre' => 'Nombre',
            'apellido_paterno' => 'Apellido Paterno',
            'apellido_materno' => 'Apellido Materno',
            'puesto' => 'Puesto',
            'fecha_contratacion' => 'Fecha Contratacion',
            'estado_id' => 'Estado ID',
        ];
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
        return $this->hasMany(Mantenimientos::class, ['empleado_id' => 'empleado_id']);
    }


    /**
     * column puesto ENUM value labels
     * @return string[]
     */
    public static function optsPuesto()
    {
        return [
            self::PUESTO_PILOTO => 'piloto',
            self::PUESTO_SOBRECARGO => 'sobrecargo',
            self::PUESTO_SEGURIDAD => 'seguridad',
            self::PUESTO_MOSTRADOR => 'mostrador',
            self::PUESTO_MIGRACION => 'migracion',
            self::PUESTO_MANTENIMIENTO => 'mantenimiento',
            self::PUESTO_LIMPIEZA => 'limpieza',
            self::PUESTO_ADMINISTRATIVO => 'administrativo',
        ];
    }

    /**
     * @return string
     */
    public function displayPuesto()
    {
        return self::optsPuesto()[$this->puesto];
    }

    /**
     * @return bool
     */
    public function isPuestoPiloto()
    {
        return $this->puesto === self::PUESTO_PILOTO;
    }

    public function setPuestoToPiloto()
    {
        $this->puesto = self::PUESTO_PILOTO;
    }

    /**
     * @return bool
     */
    public function isPuestoSobrecargo()
    {
        return $this->puesto === self::PUESTO_SOBRECARGO;
    }

    public function setPuestoToSobrecargo()
    {
        $this->puesto = self::PUESTO_SOBRECARGO;
    }

    /**
     * @return bool
     */
    public function isPuestoSeguridad()
    {
        return $this->puesto === self::PUESTO_SEGURIDAD;
    }

    public function setPuestoToSeguridad()
    {
        $this->puesto = self::PUESTO_SEGURIDAD;
    }

    /**
     * @return bool
     */
    public function isPuestoMostrador()
    {
        return $this->puesto === self::PUESTO_MOSTRADOR;
    }

    public function setPuestoToMostrador()
    {
        $this->puesto = self::PUESTO_MOSTRADOR;
    }

    /**
     * @return bool
     */
    public function isPuestoMigracion()
    {
        return $this->puesto === self::PUESTO_MIGRACION;
    }

    public function setPuestoToMigracion()
    {
        $this->puesto = self::PUESTO_MIGRACION;
    }

    /**
     * @return bool
     */
    public function isPuestoMantenimiento()
    {
        return $this->puesto === self::PUESTO_MANTENIMIENTO;
    }

    public function setPuestoToMantenimiento()
    {
        $this->puesto = self::PUESTO_MANTENIMIENTO;
    }

    /**
     * @return bool
     */
    public function isPuestoLimpieza()
    {
        return $this->puesto === self::PUESTO_LIMPIEZA;
    }

    public function setPuestoToLimpieza()
    {
        $this->puesto = self::PUESTO_LIMPIEZA;
    }

    /**
     * @return bool
     */
    public function isPuestoAdministrativo()
    {
        return $this->puesto === self::PUESTO_ADMINISTRATIVO;
    }

    public function setPuestoToAdministrativo()
    {
        $this->puesto = self::PUESTO_ADMINISTRATIVO;
    }
}
