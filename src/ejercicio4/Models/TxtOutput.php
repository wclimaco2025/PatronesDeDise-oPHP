<?php 
namespace Climaco\Guiaejercicios\ejercicio4\Models;
use Climaco\Guiaejercicios\ejercicio4\Interfaces\IOutputStrategy;
class TxtOutput implements IOutputStrategy{
    private string $filename;
    public function __construct(string $filename= 'mensaje.txt')
    {
        $this->filename = $filename;
    }
    public function show(string $message): void
    {
       
        file_put_contents($this->filename, $message . PHP_EOL, FILE_APPEND);
        echo '[TXT]: '. $message . PHP_EOL;
    }
}
?>
