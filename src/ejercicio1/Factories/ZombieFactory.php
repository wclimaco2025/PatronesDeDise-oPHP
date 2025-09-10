<?php
namespace Climaco\Guiaejercicios\ejercicio1\Factories;
require_once __DIR__ . '/../../../vendor\autoload.php';

use Climaco\Guiaejercicios\ejercicio1\Interfaces\ICharacter;
use Climaco\Guiaejercicios\ejercicio1\Models\Zombi;

class ZombieFactory implements ICharacter
{
    public function createCharacter()
    {
        return new Zombi("Zombi1", 10, "Bite");
    }
}
?>