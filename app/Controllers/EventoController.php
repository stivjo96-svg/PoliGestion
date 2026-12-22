<?php
require_once __DIR__ . '/../Core/Database/Connection.php';
require_once __DIR__ . '/../Models/EventoDeportivo.php';
class EventoController
{
    private $modelo;
    public function __construct() { $this->modelo = new EventoDeportivo(Connection::connect()); }
    public function listar() { return $this->modelo->listar(); }
    public function buscar($id) { return $this->modelo->buscar($id); }
    private function texto($post,$campo,$max,$obligatorio=false)
    {
        $v = $post[$campo] ?? '';
        if (!is_string($v)) throw new DomainException('Datos no válidos.');
        $v = trim($v);
        if (($obligatorio && $v === '') || (function_exists('mb_strlen') ? mb_strlen($v,'UTF-8') : strlen($v)) > $max) throw new DomainException('Revisa el campo ' . str_replace('_',' ',$campo) . '.');
        return $v === '' ? null : $v;
    }
    private function fecha($post,$campo)
    {
        $v = $post[$campo] ?? '';
        $f = is_string($v) ? DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$v,new DateTimeZone('America/Guayaquil')) : false;
        if (!$f || $f->format('Y-m-d\TH:i') !== $v || $f->format('Y') < '1000') throw new DomainException('Ingresa fechas y horas válidas.');
        return $f;
    }
    private function datos($post)
    {
        $inicio=$this->fecha($post,'fecha_inicio'); $fin=$this->fecha($post,'fecha_fin');
        if ($fin <= $inicio) throw new DomainException('La fecha y hora de finalización deben ser posteriores al inicio.');
        return [':titulo'=>$this->texto($post,'titulo',150,true),':descripcion'=>$this->texto($post,'descripcion',4000),':fecha_inicio'=>$inicio->format('Y-m-d H:i:s'),':fecha_fin'=>$fin->format('Y-m-d H:i:s'),':lugar'=>$this->texto($post,'lugar',120),':responsable'=>$this->texto($post,'responsable',120)];
    }
    private function id($post)
    {
        $id=filter_var($post['id_evento'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        if (!$id) throw new DomainException('Evento no válido.');
        return $id;
    }
    public function guardar($post,$usuario) { $this->modelo->guardar($this->datos($post),$usuario); }
    public function actualizar($post) { $this->modelo->actualizar($this->id($post),$this->datos($post)); }
    public function cambiarEstado($post)
    {
        $estado=$post['nuevo_estado'] ?? '';
        if (!is_string($estado)) throw new DomainException('Estado no válido.');
        $this->modelo->cambiarEstado($this->id($post),$estado);
    }
}
