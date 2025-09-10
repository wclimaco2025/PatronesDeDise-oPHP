<?php

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guía de Ejercicios - Patrones de Diseño PHP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-4 drop-shadow-lg">
                🎯 Patrones de Diseño PHP
            </h1>
            <p class="text-xl text-gray-200 max-w-2xl mx-auto">
                Explora diferentes patrones de diseño a través de ejercicios prácticos e interactivos
            </p>
        </div>

        <!-- Cards Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            
            <!-- Ejercicio 1 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-green-400 to-blue-500 rounded-full flex items-center justify-center text-3xl shadow-lg">
                        ⚔️
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-3">Ejercicio 1</h2>
                    <h3 class="text-lg font-semibold text-blue-200 mb-4">Juego Esqueletos y Zombies</h3>
                    <p class="text-gray-300 mb-6 text-sm">
                        Implementación del patrón Factory para crear diferentes tipos de personajes en un juego.
                    </p>
                    <div class="mb-4">
                        <span class="inline-block bg-green-500/20 text-green-200 px-3 py-1 rounded-full text-xs font-semibold border border-green-500/30">
                            Factory Pattern
                        </span>
                    </div>
                    <a href="src/ejercicio1/Game.php" 
                       class="block w-full bg-gradient-to-r from-green-500 to-blue-600 hover:from-green-600 hover:to-blue-700 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                        🎮 Jugar Ahora
                    </a>
                </div>
            </div>

            <!-- Ejercicio 2 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center text-3xl shadow-lg">
                        �
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-3">Ejercicio 2</h2>
                    <h3 class="text-lg font-semibold text-orange-200 mb-4">Compatibilidad Windows</h3>
                    <p class="text-gray-300 mb-6 text-sm">
                        Sistema para abrir archivos de Office entre Windows 7 y Windows 10 usando adaptadores de compatibilidad.
                    </p>
                    <div class="mb-4">
                        <span class="inline-block bg-orange-500/20 text-orange-200 px-3 py-1 rounded-full text-xs font-semibold border border-orange-500/30">
                            Adapter Pattern
                        </span>
                    </div>
                    <a href="src/ejercicio2/index.php" 
                       class="block w-full bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                        �️ Probar Compatibilidad
                    </a>
                </div>
            </div>

            <!-- Ejercicio 3 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-purple-400 to-indigo-500 rounded-full flex items-center justify-center text-3xl shadow-lg">
                        �️
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-3">Ejercicio 3</h2>
                    <h3 class="text-lg font-semibold text-purple-200 mb-4">Armas para Personajes</h3>
                    <p class="text-gray-300 mb-6 text-sm">
                        Sistema para añadir diferentes armas a personajes de videojuegos de forma dinámica.
                    </p>
                    <div class="mb-4">
                        <span class="inline-block bg-purple-500/20 text-purple-200 px-3 py-1 rounded-full text-xs font-semibold border border-purple-500/30">
                            Decorator Pattern
                        </span>
                    </div>
                    <a href="src/ejercicio3/index.php" 
                       class="block w-full bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                        ⚔️ Equipar Armas
                    </a>
                </div>
            </div>

            <!-- Ejercicio 4 -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl hover:transform hover:scale-105 transition-all duration-300 hover:bg-white/15">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full flex items-center justify-center text-3xl shadow-lg">
                        �
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-3">Ejercicio 4</h2>
                    <h3 class="text-lg font-semibold text-yellow-200 mb-4">Sistema de Mensajes</h3>
                    <p class="text-gray-300 mb-6 text-sm">
                        Sistema para mostrar mensajes en diferentes formatos: consola, JSON y archivo TXT.
                    </p>
                    <div class="mb-4">
                        <span class="inline-block bg-yellow-500/20 text-yellow-200 px-3 py-1 rounded-full text-xs font-semibold border border-yellow-500/30">
                            Strategy Pattern
                        </span>
                    </div>
                    <a href="src/ejercicio4/index.php" 
                       class="block w-full bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                        � Enviar Mensajes
                    </a>
                </div>
            </div>      
    </div>
     <!-- Footer -->
        <div class="text-center mt-16">
            <p class="text-gray-400 text-sm">
                🎓 Guía de Ejercicios - Patrones de Diseño en PHP
            </p>
        </div>
</body>
</html>