<?php
namespace App\Models;

class MascotaModel{
    public $Id;
    public $Nombre;
    public $Tipo;
    public $Raza;
    public $Edad;
    public $NombreDuenio;
    public $Telefono;

     public function Agregar(){
        echo "<script>alert('Mascota registrada con éxito');</script>";
    }
}
