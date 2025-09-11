<?php
namespace Climaco\Guiaejercicios\ejercicio3\Decorators;
use Climaco\Guiaejercicios\ejercicio3\Decorators\PowerUp;

class RocketLauncher extends PowerUp
{
    // Solo modificaremos el nombre y el ataque
    public function getNombre():string
    {
        return $this->personaje->getNombre() . " con Rocket Launcher 🚀";
    }
    public function getAtaque():int
    {
        return $this->personaje->getAtaque()+ 70;
    }
}
?>