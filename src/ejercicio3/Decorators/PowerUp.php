<?php
namespace Climaco\Guiaejercicios\ejercicio3\Decorators;
use Climaco\Guiaejercicios\ejercicio3\Interfaces\IPersonaje;

abstract class PowerUp implements IPersonaje
{
    protected Ipersonaje $personaje;

    public function __construct(IPersonaje $personaje)
    {
        $this->personaje = $personaje;
    }
    public function getNombre():string
    {
        return $this->personaje->getNombre();
    }
    public function getAtaque():int
    {
        return $this->personaje->getAtaque();
    }
    public function getDefensa():int
    {
        return $this->personaje->getDefensa();
    }
}
?>