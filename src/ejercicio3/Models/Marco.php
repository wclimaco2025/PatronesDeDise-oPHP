<?php
namespace Climaco\Guiaejercicios\ejercicio3\Models;
use Climaco\Guiaejercicios\ejercicio3\Interfaces\IPersonaje;

class Marco implements IPersonaje
{ 
    public function getNombre()
    {
        return "Marco Rossi";
    }
    public function getAtaque()
    {
        return 10;
    }

    public function getDefensa() 
    {
        return 5;
    }

   
}
