<?php

namespace Climaco\Guiaejercicios\ejercicio3;

require_once __DIR__ . '/../../vendor/autoload.php';

use Climaco\Guiaejercicios\ejercicio3\Models\{Marco, Tarma};
use Climaco\Guiaejercicios\ejercicio3\Decorators\{ChalecoAntibalas, HeavyMachineGun, RocketLauncher};

$characterDetails = null;

if (isset($_POST['character'])) {
    $characterType = $_POST['character'];
    $powerUps = $_POST['powerups'] ?? [];

    $character = null;
    switch ($characterType) {
        case 'marco':
            $character = new Marco();
            break;
        case 'tarma':
            $character = new Tarma();
            break;
    }

    if ($character) {
        foreach ($powerUps as $powerUp) {
            switch ($powerUp) {
                case 'heavy_machine_gun':
                    $character = new HeavyMachineGun($character);
                    break;
                case 'rocket_launcher':
                    $character = new RocketLauncher($character);
                    break;
                case 'chaleco_antibalas':
                    $character = new ChalecoAntibalas($character);
                    break;
            }
        }

        $characterDetails = [
            'name' => $character->getNombre(),
            'attack' => $character->getAtaque(),
            'defense' => $character->getDefensa(),
            'icon' => ($characterType === 'marco') ? '🧑' : '👨‍🦰',
        ];
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Decorator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-800 via-gray-900 to-black min-h-screen text-white">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-5xl font-bold text-center mb-12 drop-shadow-lg">
            Ejercicio 3 - Decorator
        </h1>

        <main>
            <form action="index.php" method="POST">
                <div class="max-w-4xl mx-auto bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
                    <h2 class="text-3xl font-bold text-center mb-6">Crea tu Personaje</h2>

                    <!-- Selección de Personaje -->
                    <div class="mb-6">
                        <h3 class="text-2xl font-semibold mb-4">1. Elige tu Personaje</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <label class="bg-white/10 p-6 rounded-xl border border-white/20 cursor-pointer hover:bg-white/20 transition-all">
                                <input type="radio" name="character" value="marco" class="hidden" required>
                                <div class="text-center">
                                    <div class="text-6xl mb-4">🧑</div>
                                    <div class="text-2xl font-bold">Marco</div>
                                </div>
                            </label>
                            <label class="bg-white/10 p-6 rounded-xl border border-white/20 cursor-pointer hover:bg-white/20 transition-all">
                                <input type="radio" name="character" value="tarma" class="hidden" required>
                                <div class="text-center">
                                    <div class="text-6xl mb-4">👨‍🦰</div>
                                    <div class="text-2xl font-bold">Tarma</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Selección de Power-ups -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-semibold mb-4">2. Elige tus Power-ups</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <label class="bg-white/10 p-6 rounded-xl border border-white/20 cursor-pointer hover:bg-white/20 transition-all">
                                <input type="checkbox" name="powerups[]" value="heavy_machine_gun" class="hidden">
                                <div class="text-center">
                                    <div class="text-4xl mb-3">🔫</div>
                                    <div class="font-semibold">Heavy Machine Gun</div>
                                </div>
                            </label>
                            <label class="bg-white/10 p-6 rounded-xl border border-white/20 cursor-pointer hover:bg-white/20 transition-all">
                                <input type="checkbox" name="powerups[]" value="rocket_launcher" class="hidden">
                                <div class="text-center">
                                    <div class="text-4xl mb-3">🚀</div>
                                    <div class="font-semibold">Rocket Launcher</div>
                                </div>
                            </label>
                            <label class="bg-white/10 p-6 rounded-xl border border-white/20 cursor-pointer hover:bg-white/20 transition-all">
                                <input type="checkbox" name="powerups[]" value="chaleco_antibalas" class="hidden">
                                <div class="text-center">
                                    <div class="text-4xl mb-3">👕</div>
                                    <div class="font-semibold">Chaleco Antibalas</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit"
                            class="w-full md:w-auto bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                            Ver Stats
                        </button>
                    </div>
                </div>
            </form>

            <?php if ($characterDetails): ?>
                <div class="max-w-2xl mx-auto mt-12 bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
                    <h3 class="text-3xl font-bold text-center text-white mb-6">
                        Stats de Personaje
                    </h3>
                    <div class="bg-white/5 rounded-xl p-6 border border-white/10">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                            <div class="bg-blue-500/20 rounded-lg p-4">
                                <div class="text-2xl mb-2"><?php echo $characterDetails['icon']; ?></div>
                                <div class="text-white font-semibold">Nombre</div>
                                <div class="text-blue-200 text-lg"><?php echo $characterDetails['name']; ?></div>
                            </div>
                            <div class="bg-red-500/20 rounded-lg p-4">
                                <div class="text-2xl mb-2">⚔️</div>
                                <div class="text-white font-semibold">Ataque</div>
                                <div class="text-red-200 text-lg"><?php echo $characterDetails['attack']; ?></div>
                            </div>
                            <div class="bg-green-500/20 rounded-lg p-4">
                                <div class="text-2xl mb-2">🛡️</div>
                                <div class="text-white font-semibold">Defensa</div>
                                <div class="text-green-200 text-lg"><?php echo $characterDetails['defense']; ?></div>
                            </div>
                        </div>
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
    <script>
        document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
            input.addEventListener('change', () => {
                const parent = input.closest('label');
                if (input.checked) {
                    parent.classList.add('ring-2', 'ring-green-500');
                } else {
                    parent.classList.remove('ring-2', 'ring-green-500');
                }
            });
        });
    </script>
</body>

</html>