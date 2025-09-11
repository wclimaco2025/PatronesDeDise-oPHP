<?php
namespace  Climaco\Guiaejercicios\ejercicio1\Models;
require_once __DIR__ . '/../../../vendor\autoload.php';
use Climaco\Guiaejercicios\ejercicio1\Interfaces\IMoves;

class Skeleton implements IMoves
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
        return "El esqueleto ataca con " .  $this->ataque;
    }

    public function defense()
    {
        return "El esqueleto se defiende";
    }

    public function moveFordward()
    {
        return "El esqueleto avanza " .  $this->velocidad . " pasos";
    }

    public function moveBack()
    {
        return "El esqueleto retrocede " .  $this->velocidad . " pasos";
    }

    public function moveLeft()
    {
        return "El esqueleto se mueve a la izquierda " .  $this->velocidad . " pasos";
    }

    public function moveRight()
    {
        return "El esqueleto se mueve a la derecha " .  $this->velocidad . " pasos";
    }
}
?>