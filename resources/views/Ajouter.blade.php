<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter employé</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Ajouter un employé</h1>

    <form action="{{ route('employes.store') }}" method="POST" class="space-y-3">
        @csrf
        @method('POST')
        <input type="text" name="nom" placeholder="Nom" class="w-full border p-2 rounded" required>
        <input type="text" name="prenom" placeholder="Prénom" class="w-full border p-2 rounded" required>
        <input type="text" name="poste" placeholder="Poste" class="w-full border p-2 rounded" required>
        <input type="number" name="salaire" placeholder="Salaire" class="w-full border p-2 rounded" required>
        <input type="date" name="date_embauche" placeholder="date_embauche" class="w-full border p-2 rounded" required>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Enregistrer
        </button>
    </form>
</div>

</body>
</html>
