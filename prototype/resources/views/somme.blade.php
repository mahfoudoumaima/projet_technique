<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul de somme</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center">

        <h1 class="text-2xl font-bold mb-6">
            Calcul de la somme
        </h1>

        <p>Valeur X : {{ $x }}</p>

        <p>Valeur Y : {{ $y }}</p>

        <div class="bg-green-100 p-4 rounded-lg mt-5">
            <p>Résultat :</p>
            <p class="text-3xl font-bold text-green-700">
                {{ $result }}
            </p>
        </div>

    </div>

</body>
</html>