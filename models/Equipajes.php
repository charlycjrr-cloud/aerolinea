<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "equipajes".
 *
 * @property int $equipaje_id
 * @property int $boleto_id
 * @property int $confirmacion_id
 * @property string $numero_etiqueta
 * @property float $peso_kg
 * @property string $tipo
 * @property string|null $estado
 * @property string|null $fecha_registro
 * @property string|null $fecha_entrega
 *
 * @property Boletos $boleto
 * @property Confirmaciones $confirmacion
 */
class Equipajes extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_MANO = 'mano';
    const TIPO_BODEGA = 'bodega';
    const ESTADO_REGISTRADO = 'registrado';
    const ESTADO_ABORDADO = 'abordado';
    const ESTADO_TRANSITO = 'transito';
    const ESTADO_ENTREGADO = 'entregado';
    const ESTADO_EXTRAVIADO = 'extraviado';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'equipajes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_entrega'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => 'registrado'],
            [['boleto_id', 'confirmacion_id', 'numero_etiqueta', 'peso_kg', 'tipo'], 'required'],
            [['boleto_id', 'confirmacion_id'], 'integer'],
            [['peso_kg'], 'number'],
            [['tipo', 'estado'], 'string'],
            [['fecha_registro', 'fecha_entrega'], 'safe'],
            [['numero_etiqueta'], 'string', 'max' => 20],
            ['tipo', 'in', 'range' => array_keys(self::optsTipo())],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['numero_etiqueta'], 'unique'],
            [['boleto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Boletos::class, 'targetAttribute' => ['boleto_id' => 'boleto_id']],
            [['confirmacion_id'], 'exist', 'skipOnError' => true, 'targetClass' => Confirmaciones::class, 'targetAttribute' => ['confirmacion_id' => 'confirmacion_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'equipaje_id' => 'Equipaje ID',
            'boleto_id' => 'Boleto ID',
            'confirmacion_id' => 'Confirmacion ID',
            'numero_etiqueta' => 'Numero Etiqueta',
            'peso_kg' => 'Peso Kg',
            'tipo' => 'Tipo',
            'estado' => 'Estado',
            'fecha_registro' => 'Fecha Registro',
            'fecha_entrega' => 'Fecha Entrega',
        ];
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
     * Gets query for [[Confirmacion]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConfirmacion()
    {
        return $this->hasOne(Confirmaciones::class, ['confirmacion_id' => 'confirmacion_id']);
    }


    /**
     * column tipo ENUM value labels
     * @return string[]
     */
    public static function optsTipo()
    {
        return [
            self::TIPO_MANO => 'mano',
            self::TIPO_BODEGA => 'bodega',
        ];
    }

    /**
     * column estado ENUM value labels
     * @return string[]
     */
    public static function optsEstado()
    {
        return [
            self::ESTADO_REGISTRADO => 'registrado',
            self::ESTADO_ABORDADO => 'abordado',
            self::ESTADO_TRANSITO => 'transito',
            self::ESTADO_ENTREGADO => 'entregado',
            self::ESTADO_EXTRAVIADO => 'extraviado',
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
    public function isTipoMano()
    {
        return $this->tipo === self::TIPO_MANO;
    }

    public function setTipoToMano()
    {
        $this->tipo = self::TIPO_MANO;
    }

    /**
     * @return bool
     */
    public function isTipoBodega()
    {
        return $this->tipo === self::TIPO_BODEGA;
    }

    public function setTipoToBodega()
    {
        $this->tipo = self::TIPO_BODEGA;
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
    public function isEstadoRegistrado()
    {
        return $this->estado === self::ESTADO_REGISTRADO;
    }

    public function setEstadoToRegistrado()
    {
        $this->estado = self::ESTADO_REGISTRADO;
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
    public function isEstadoTransito()
    {
        return $this->estado === self::ESTADO_TRANSITO;
    }

    public function setEstadoToTransito()
    {
        $this->estado = self::ESTADO_TRANSITO;
    }

    /**
     * @return bool
     */
    public function isEstadoEntregado()
    {
        return $this->estado === self::ESTADO_ENTREGADO;
    }

    public function setEstadoToEntregado()
    {
        $this->estado = self::ESTADO_ENTREGADO;
    }

    /**
     * @return bool
     */
    public function isEstadoExtraviado()
    {
        return $this->estado === self::ESTADO_EXTRAVIADO;
    }

    public function setEstadoToExtraviado()
    {
        $this->estado = self::ESTADO_EXTRAVIADO;
    }
}
