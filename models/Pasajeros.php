<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pasajeros".
 *
 * @property int $pasajero_id
 * @property int|null $usuario_id
 * @property string $pasaporte
 * @property string $nombre
 * @property string $apellido_paterno
 * @property string $apellido_materno
 * @property string|null $fecha_nacimiento
 * @property int $nacionalidad_id
 * @property string|null $telefono
 * @property string|null $tipo_pasajero
 * @property string|null $necesidad_especial
 *
 * @property Boletos[] $boletos
 * @property Paises $nacionalidad
 * @property Usuarios $usuario
 */
class Pasajeros extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_PASAJERO_ADULTO = 'adulto';
    const TIPO_PASAJERO_NINO = 'nino';
    const TIPO_PASAJERO_INFANTE = 'infante';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pasajeros';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'fecha_nacimiento', 'telefono', 'necesidad_especial'], 'default', 'value' => null],
            [['tipo_pasajero'], 'default', 'value' => 'adulto'],
            [['usuario_id', 'nacionalidad_id'], 'integer'],
            [['pasaporte', 'nombre', 'apellido_paterno', 'apellido_materno', 'nacionalidad_id'], 'required'],
            [['fecha_nacimiento'], 'safe'],
            [['tipo_pasajero', 'necesidad_especial'], 'string'],
            [['pasaporte', 'telefono'], 'string', 'max' => 20],
            [['nombre', 'apellido_paterno', 'apellido_materno'], 'string', 'max' => 50],
            ['tipo_pasajero', 'in', 'range' => array_keys(self::optsTipoPasajero())],
            [['pasaporte'], 'unique'],
            [['usuario_id'], 'unique'],
            [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::class, 'targetAttribute' => ['usuario_id' => 'usuario_id']],
            [['nacionalidad_id'], 'exist', 'skipOnError' => true, 'targetClass' => Paises::class, 'targetAttribute' => ['nacionalidad_id' => 'pais_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'pasajero_id' => 'Pasajero ID',
            'usuario_id' => 'Usuario ID',
            'pasaporte' => 'Pasaporte',
            'nombre' => 'Nombre',
            'apellido_paterno' => 'Apellido Paterno',
            'apellido_materno' => 'Apellido Materno',
            'fecha_nacimiento' => 'Fecha Nacimiento',
            'nacionalidad_id' => 'Nacionalidad ID',
            'telefono' => 'Telefono',
            'tipo_pasajero' => 'Tipo Pasajero',
            'necesidad_especial' => 'Necesidad Especial',
        ];
    }

    /**
     * Gets query for [[Boletos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoletos()
    {
        return $this->hasMany(Boletos::class, ['pasajero_id' => 'pasajero_id']);
    }

    /**
     * Gets query for [[Nacionalidad]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNacionalidad()
    {
        return $this->hasOne(Paises::class, ['pais_id' => 'nacionalidad_id']);
    }

    /**
     * Gets query for [[Usuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuarios::class, ['usuario_id' => 'usuario_id']);
    }


    /**
     * column tipo_pasajero ENUM value labels
     * @return string[]
     */
    public static function optsTipoPasajero()
    {
        return [
            self::TIPO_PASAJERO_ADULTO => 'adulto',
            self::TIPO_PASAJERO_NINO => 'nino',
            self::TIPO_PASAJERO_INFANTE => 'infante',
        ];
    }

    /**
     * @return string
     */
    public function displayTipoPasajero()
    {
        return self::optsTipoPasajero()[$this->tipo_pasajero];
    }

    /**
     * @return bool
     */
    public function isTipoPasajeroAdulto()
    {
        return $this->tipo_pasajero === self::TIPO_PASAJERO_ADULTO;
    }

    public function setTipoPasajeroToAdulto()
    {
        $this->tipo_pasajero = self::TIPO_PASAJERO_ADULTO;
    }

    /**
     * @return bool
     */
    public function isTipoPasajeroNino()
    {
        return $this->tipo_pasajero === self::TIPO_PASAJERO_NINO;
    }

    public function setTipoPasajeroToNino()
    {
        $this->tipo_pasajero = self::TIPO_PASAJERO_NINO;
    }

    /**
     * @return bool
     */
    public function isTipoPasajeroInfante()
    {
        return $this->tipo_pasajero === self::TIPO_PASAJERO_INFANTE;
    }

    public function setTipoPasajeroToInfante()
    {
        $this->tipo_pasajero = self::TIPO_PASAJERO_INFANTE;
    }
}
