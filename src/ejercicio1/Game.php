<?php

namespace Climaco\Guiaejercicios\ejercicio1;

require_once __DIR__ . '/../../vendor/autoload.php';

use Climaco\Guiaejercicios\ejercicio1\Factories\{SkeletonFactory, ZombieFactory};

$character = null;

if (isset($_POST['submit'])) {
    $characterType = strtolower($_POST['submit']);
    $factory = null;

    switch ($characterType) {
        case 'skeleton':
            $factory = new SkeletonFactory();
            break;
        case 'zombie':
            $factory = new ZombieFactory();
            break;
    }

    if ($factory !== null) {
        $character = $factory->createCharacter();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game - Esqueletos y Zombies</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-5xl font-bold text-center text-white mb-12 drop-shadow-lg">
            ⚔️ Esqueletos y Zombies ⚔️
        </h1>

        <main>
            <form action="Game.php" method="POST">
                <div class="text-center mb-8">
                    <label class="text-2xl font-semibold text-white drop-shadow-md">
                        Selecciona tu personaje:
                    </label>
                </div>

                <!-- Selección de Personajes -->
                <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto mb-12">
                    <!-- Esqueleto Card -->
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                        <div class="text-center">
                            <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-gray-300 to-gray-600 rounded-full flex items-center justify-center text-6xl shadow-lg">
                                💀
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-3">Esqueleto</h2>
                            <p class="text-gray-200 mb-4 text-lg">
                                Guerrero ágil de huesos antiguos. Rápido y letal con su espada.
                            </p>
                            <div class="mb-6">
                                <span class="inline-block bg-green-500 text-white px-4 py-2 rounded-full text-sm font-semibold">
                                    📊 Nivel: Fácil
                                </span>
                            </div>
                            <button name="submit" value="Skeleton"
                                class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                                ⚔️ Seleccionar Esqueleto
                            </button>
                        </div>
                    </div>

                    <!-- Zombie Card -->
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                        <div class="text-center">
                            <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-green-400 to-green-700 rounded-full flex items-center justify-center text-6xl shadow-lg">
                                🧟
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-3">Zombie</h2>
                            <p class="text-gray-200 mb-4 text-lg">
                                No-muerto resistente. Lento pero devastador en combate cuerpo a cuerpo.
                            </p>
                            <div class="mb-6">
                                <span class="inline-block bg-red-500 text-white px-4 py-2 rounded-full text-sm font-semibold">
                                    📊 Nivel: Difícil
                                </span>
                            </div>
                            <button name="submit" value="Zombie"
                                class="w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                                🧟 Seleccionar Zombie
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <?php if ($character): ?>
                <!-- Personaje Seleccionado -->
                <div class="max-w-2xl mx-auto bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
                    <h3 class="text-3xl font-bold text-center text-white mb-6">
                        🎯 Personaje Seleccionado
                    </h3>
                    <div class="bg-white/5 rounded-xl p-6 border border-white/10">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                            <div class="bg-blue-500/20 rounded-lg p-4">
                                <div class="text-2xl mb-2">👤</div>
                                <div class="text-white font-semibold">Nombre</div>
                                <div class="text-blue-200 text-lg"><?php echo $character->getNombre(); ?></div>
                            </div>
                            <div class="bg-red-500/20 rounded-lg p-4">
                                <div class="text-2xl mb-2">⚔️</div>
                                <div class="text-white font-semibold">Ataque</div>
                                <div class="text-red-200 text-lg"><?php echo $character->getAtaque(); ?></div>
                            </div>
                            <div class="bg-green-500/20 rounded-lg p-4">
                                <div class="text-2xl mb-2">💨</div>
                                <div class="text-white font-semibold">Velocidad</div>
                                <div class="text-green-200 text-lg"><?php echo $character->getVelocidad(); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>

        <!-- Botón de regreso -->
        <div class="text-center mt-12">
            <a href="../../index.php"
                class="inline-block bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                🏠 Volver al Menú Principal
            </a>
        </div>
    </div>
</body>

</html>