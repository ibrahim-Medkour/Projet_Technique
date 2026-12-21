<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice de somme</title>

    
    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<div class="bg-white p-8 rounded-lg shadow-md text-center">

    <h1 class="text-2xl font-bold text-blue-600 mb-6">
        Calculatrice de somme
    </h1>

    <p class="mb-3">X = {{ $x }}</p>
    <p class="mb-3">Y = {{ $y }}</p>

    <p class="text-xl font-bold text-green-600">
        Somme = {{ $resultat }}
    </p>

</div>


</body>

</html>