<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clases_asientos".
 *
 * @property int $clase_id
 * @property string $codigo
 * @property string $nombre
 * @property string|null $descripcion
 *
 * @property Asientos[] $asientos
 * @property Boletos[] $boletos
 */
class ClasesAsientos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clases_asientos';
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
            [['codigo'], 'string', 'max' => 30],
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
            'clase_id' => 'Clase ID',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
        ];
    }

    /**
     * Gets query for [[Asientos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAsientos()
    {
        return $this->hasMany(Asientos::class, ['clase_id' => 'clase_id']);
    }

    /**
     * Gets query for [[Boletos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoletos()
    {
        return $this->hasMany(Boletos::class, ['clase_id' => 'clase_id']);
    }

}
