<?php 
namespace Climaco\Guiaejercicios\ejercicio4\Models;
use Climaco\Guiaejercicios\ejercicio4\Interfaces\IOutputStrategy;
class JSONOutput implements IOutputStrategy{
    public function show(string $message): void
    {
        $json = json_encode(['message' => $message, 'type' => 'json'],JSON_PRETTY_PRINT);
        echo '[JSON]: '. $json . PHP_EOL;
    }
}
?>