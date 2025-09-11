<?php 
namespace Climaco\Guiaejercicios\ejercicio4\Models;
use Climaco\Guiaejercicios\ejercicio4\Interfaces\IOutputStrategy;
class ConsoleOutput implements IOutputStrategy{
    public function show(string $message): void
    {
        echo '[Consola] '. $message . PHP_EOL;
    }
}
?>