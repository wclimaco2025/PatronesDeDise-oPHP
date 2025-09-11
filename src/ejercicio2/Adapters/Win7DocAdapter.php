<?php

namespace Climaco\Guiaejercicios\ejercicio2\Adapters;


use  Climaco\Guiaejercicios\ejercicio2\Models\{Win10,Win7};

class Win7DocAdapter extends Win10 {
    private $Win7 ;

    function __construct(Win7 $Win7Document){
        $this->Win7=$Win7Document;
    }

    public function getDocument(){
        return "Este método es para mostrar que se requiere de win10 pero se usa el adaptador para que funcione con win7";
    }
    
}
?>