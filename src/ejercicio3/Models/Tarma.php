<?php
namespace Climaco\Guiaejercicios\ejercicio3\Models;
use Climaco\Guiaejercicios\ejercicio3\Interfaces\IPersonaje;

class Tarma implements IPersonaje
{
    public function getNombre()
    {
        return "Tarma Roving";
    }
    public function getAtaque()
    {
        return 45;
    }
    public function getDefensa()
    {
        return 35;
    }
}
