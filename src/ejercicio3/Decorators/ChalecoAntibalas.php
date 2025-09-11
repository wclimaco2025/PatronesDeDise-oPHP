<?php 
namespace Climaco\Guiaejercicios\ejercicio3\Decorators;
use Climaco\Guiaejercicios\ejercicio3\Decorators\PowerUp;
class ChalecoAntibalas extends PowerUp
{
    // Solo modificaremos el nombre y la defensa
    public function getNombre():string
    {
        return $this->personaje->getNombre() . " con Chaleco Antibalas 👕";
    }
    public function getDefensa():int
    {
        return $this->personaje->getDefensa()+ 50;
    }
}
?>