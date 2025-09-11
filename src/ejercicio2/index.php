<?php

namespace Climaco\Guiaejercicios\ejercicio2;

require_once __DIR__ . '/../../vendor/autoload.php';

use Climaco\Guiaejercicios\ejercicio2\Adapters\Win7DocAdapter;
use Climaco\Guiaejercicios\ejercicio2\Models\{Win10, Win7};

$documentContent = null;

if (isset($_POST['submit'])) {
    $osType = strtolower($_POST['submit']);
    $document = null;

    switch ($osType) {
        case 'win10':
            $document = new Win10();
            break;
        case 'win7':
            $document = new Win7DocAdapter(new Win7());
            break;
    }

    if ($document !== null) {
        $documentContent = $document->getDocument();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 - Adaptador</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-800 via-gray-900 to-black min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-5xl font-bold text-center text-white mb-12 drop-shadow-lg">
             Ejercicio 2 - Adaptador 
        </h1>

        <main>
            <form action="index.php" method="POST">
                <div class="text-center mb-8">
                    <label class="text-2xl font-semibold text-white drop-shadow-md">
                        Selecciona un sistema operativo para ver el documento:
                    </label>
                </div>

                <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto mb-12">
                    <!-- Win10 Card -->
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                        <div class="text-center">
                            <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-6xl shadow-lg">
                                <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-3">Windows 10</h2>
                            <p class="text-gray-200 mb-4 text-lg">
                                Documento compatible con Windows 10.
                            </p>
                            <button name="submit" value="win10"
                                class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                                Ver Documento
                            </button>
                        </div>
                    </div>

                    <!-- Win7 Card -->
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                        <div class="text-center">
                            <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-teal-400 to-teal-600 rounded-full flex items-center justify-center text-6xl shadow-lg">
                                <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-3">Windows 7</h2>
                            <p class="text-gray-200 mb-4 text-lg">
                                Documento adaptado para Windows 7.
                            </p>
                            <button name="submit" value="win7"
                                class="w-full bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                                Ver Documento
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <?php if ($documentContent): ?>
                <div class="max-w-2xl mx-auto bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
                    <h3 class="text-3xl font-bold text-center text-white mb-6">
                        Contenido del Documento
                    </h3>
                    <div class="bg-white/5 rounded-xl p-6 border border-white/10 text-center">
                        <p class="text-white text-lg"><?php echo $documentContent; ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </main>

        <div class="text-center mt-12">
            <a href="../../index.php"
                class="inline-block bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                🏠 Volver al Menú Principal
            </a>
        </div>
    </div>
</body>

</html>