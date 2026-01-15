<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier employé</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Modifier employé</h1>

    <form action="{{ route('employes.update', $employe->id) }}" method="POST" class="space-y-3">
        @csrf
        @method('PUT')

        <input type="text" name="nom" value="{{ $employe->nom }}" class="w-full border p-2 rounded">
        <input type="text" name="prenom" value="{{ $employe->prenom }}" class="w-full border p-2 rounded">
        <input type="text" name="poste" value="{{ $employe->poste }}" class="w-full border p-2 rounded">
        <input type="number" name="salaire" value="{{ $employe->salaire }}" class="w-full border p-2 rounded">
        <input type="date" name="date_embauche" value="{{ $employe->date_embauche }}" class="w-full border p-2 rounded">

        <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
            Mettre à jour
        </button>
    </form>
</div>

</body>
</html>
