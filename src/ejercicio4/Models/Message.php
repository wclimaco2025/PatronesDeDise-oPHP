<?php
namespace Climaco\Guiaejercicios\ejercicio4\Models;
use Climaco\Guiaejercicios\ejercicio4\Interfaces\IOutputStrategy;

class Message{
    private $strategy;
    public function __construct(IOutputStrategy $strategy)
    {
        $this->strategy = $strategy;
    }
    public function setStrategy(IOutputStrategy $strategy)
    {
        $this->strategy = $strategy;
    }
    public function showMessage($message)
    {
        $this->strategy->show($message);
    }
}
?>