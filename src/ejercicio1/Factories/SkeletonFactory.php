<?php

namespace  Climaco\Guiaejercicios\ejercicio1\Factories;
//require_once __DIR__ . '/../../../vendor\autoload.php';

use Climaco\Guiaejercicios\ejercicio1\Interfaces\ICharacter;
use Climaco\Guiaejercicios\ejercicio1\Models\Skeleton;

class SkeletonFactory implements ICharacter
{
    public function createCharacter()
    {
        return new Skeleton("Skeleton1", 15, "Slash");
    }
}
