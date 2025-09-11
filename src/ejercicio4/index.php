<?php
namespace Climaco\Guiaejercicios\ejercicio4;
require_once __DIR__ . '/../../vendor/autoload.php';

use Climaco\Guiaejercicios\ejercicio4\Models\{
    Message,
    ConsoleOutput,
    JsonOutput,
    TxtOutput
};

$output = '';
$message = 'Hola, este es un mensaje de prueba';
$strategy = 'console';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'] ?? $message;
    $strategy = $_POST['strategy'] ?? $strategy;
    $context = null;

    ob_start();
    switch ($strategy) {
        case 'json':
            $context = new Message(new JsonOutput());
            break;
        case 'txt':
            $context = new Message(new TxtOutput(__DIR__ . '/mensaje.txt'));
            break;
        case 'console':
        default:
            $context = new Message(new ConsoleOutput());
            break;
    }

    if ($context) {
        $context->showMessage($message);
    }

    $output = ob_get_clean();
    
    if ($strategy === 'txt') {
        $output .= "\n\n--- Contenido de mensaje.txt ---\n" . file_get_contents(__DIR__ . '/mensaje.txt');
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrón Strategy - Ejercicio 4</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #111827;
        }
    </style>
</head>
<body class="text-white">
    <div class="container mx-auto p-8">
        <h1 class="text-4xl font-bold text-center mb-8">Patrón Strategy</h1>
        <p class="text-center mb-12">Elige un mensaje y una estrategia de salida para ver el resultado.</p>

        <div class="bg-gray-800 p-8 rounded-lg shadow-lg max-w-2xl mx-auto">
            <form method="POST" action="">
                <div class="mb-6">
                    <label for="message" class="block text-lg font-medium mb-2">Mensaje:</label>
                    <textarea name="message" id="message" rows="4" class="w-full p-3 bg-gray-700 rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($message) ?></textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-lg font-medium mb-2">Estrategia de Salida:</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="p-4 bg-gray-700 rounded-md cursor-pointer hover:bg-gray-600 transition-colors">
                            <input type="radio" name="strategy" value="console" class="hidden" <?= $strategy === 'console' ? 'checked' : '' ?>>
                            <i class="fas fa-terminal text-2xl mb-2"></i>
                            <span class="font-semibold">Consola</span>
                        </label>
                        <label class="p-4 bg-gray-700 rounded-md cursor-pointer hover:bg-gray-600 transition-colors">
                            <input type="radio" name="strategy" value="json" class="hidden" <?= $strategy === 'json' ? 'checked' : '' ?>>
                            <i class="fas fa-code text-2xl mb-2"></i>
                            <span class="font-semibold">JSON</span>
                        </label>
                        <label class="p-4 bg-gray-700 rounded-md cursor-pointer hover:bg-gray-600 transition-colors">
                            <input type="radio" name="strategy" value="txt" class="hidden" <?= $strategy === 'txt' ? 'checked' : '' ?>>
                            <i class="fas fa-file-alt text-2xl mb-2"></i>
                            <span class="font-semibold">Archivo TXT</span>
                        </label>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition-transform transform hover:scale-105">
                        Mostrar Mensaje
                    </button>
                </div>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <div class="mt-8 pt-6 border-t border-gray-700">
                <h2 class="text-2xl font-bold mb-4">Resultado:</h2>
                <div class="bg-gray-900 p-4 rounded-md">
                    <pre class="whitespace-pre-wrap text-gray-300"><?= htmlspecialchars($output) ?></pre>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-12">
            <a href="../../index.php"
                class="inline-block bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                🏠 Volver al Menú Principal
            </a>
        </div>
    </div>
    <script>
        document.querySelectorAll('input[name="strategy"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('input[name="strategy"]').forEach(r => {
                    r.parentElement.classList.remove('bg-blue-600');
                    r.parentElement.classList.add('bg-gray-700');
                });
                if (this.checked) {
                    this.parentElement.classList.remove('bg-gray-700');
                    this.parentElement.classList.add('bg-blue-600');
                }
            });
            // Initial state
            if (radio.checked) {
                radio.parentElement.classList.remove('bg-gray-700');
                radio.parentElement.classList.add('bg-blue-600');
            }
        });
    </script>
</body>
</html>