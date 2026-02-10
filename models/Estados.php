<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "estados".
 *
 * @property int $estado_id
 * @property string $codigo
 * @property string $nombre
 * @property string|null $descripcion
 *
 * @property Aerolineas[] $aerolineas
 * @property Aeropuertos[] $aeropuertos
 * @property Aviones[] $aviones
 * @property Empleados[] $empleados
 * @property Tiendas[] $tiendas
 */
class Estados extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'estados';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descripcion'], 'default', 'value' => null],
            [['codigo', 'nombre'], 'required'],
            [['descripcion'], 'string'],
            [['codigo'], 'string', 'max' => 20],
            [['nombre'], 'string', 'max' => 50],
            [['codigo'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'estado_id' => 'Estado ID',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
        ];
    }

    /**
     * Gets query for [[Aerolineas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAerolineas()
    {
        return $this->hasMany(Aerolineas::class, ['estado_id' => 'estado_id']);
    }

    /**
     * Gets query for [[Aeropuertos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAeropuertos()
    {
        return $this->hasMany(Aeropuertos::class, ['estado_id' => 'estado_id']);
    }

    /**
     * Gets query for [[Aviones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAviones()
    {
        return $this->hasMany(Aviones::class, ['estado_id' => 'estado_id']);
    }

    /**
     * Gets query for [[Empleados]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleados::class, ['estado_id' => 'estado_id']);
    }

    /**
     * Gets query for [[Tiendas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiendas()
    {
        return $this->hasMany(Tiendas::class, ['estado_id' => 'estado_id']);
    }

}
