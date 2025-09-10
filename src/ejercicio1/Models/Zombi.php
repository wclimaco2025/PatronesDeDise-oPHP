<?php

namespace  Climaco\Guiaejercicios\ejercicio1\Models;
require_once __DIR__ . '/../../../vendor/autoload.php';

use Climaco\Guiaejercicios\ejercicio1\Interfaces\IMoves;

class Zombi implements IMoves
{
    private string $nombre;
    private int $velocidad;
    private string $ataque;

    public function __construct(string $nombre, int $velocidad, string $ataque)
    {
        $this->nombre = $nombre;
        $this->velocidad = $velocidad;
        $this->ataque = $ataque;
    }

    //Getters
    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getVelocidad(): int
    {
        return $this->velocidad;
    }

    public function getAtaque(): string
    {
        return $this->ataque;
    }

    //Setters
    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }
    public function setVelocidad(int $velocidad): void
    {
        $this->velocidad = $velocidad;
    }
    public function setAtaque(string $ataque): void
    {
        $this->ataque = $ataque;
    }

    //Methods

    public function attackt()
    {
        return "El zombi ataca con " .  $this->ataque;
    }

    public function defense()
    {
        // Implement defense logic here
    }

    public function moveFordward()
    {
        // Implement move forward logic here
    }

    public function moveBack()
    {
        // Implement move back logic here
    }

    public function moveLeft()
    {
        // Implement move left logic here
    }

    public function moveRight()
    {
        // Implement move right logic here
    }

}
?>