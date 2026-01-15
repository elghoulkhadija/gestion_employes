<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails employé</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Détails de l’employé</h1>

    <p><strong>Nom :</strong> {{ $employe->nom }}</p>
    <p><strong>Prénom :</strong> {{ $employe->prenom }}</p>
    <p><strong>Poste :</strong> {{ $employe->poste }}</p>
    <p><strong>Salaire :</strong> {{ $employe->salaire }} DH</p>
    <p><strong>Date embauche :</strong> {{ $employe->date_embauche }}</p>

    <a href="{{ route('employes.index') }}"
       class="inline-block mt-4 bg-gray-700 text-white px-4 py-2 rounded">
        Retour
    </a>
</div>

</body>
</html>
