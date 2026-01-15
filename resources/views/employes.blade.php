<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des employés</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Liste des employés</h1>
        <a href="{{ route('employes.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Ajouter
        </a>
    </div>

    <table class="w-full border">
        <thead class="bg-gray-200">
        <tr>
            <th class="border px-3 py-2">Nom</th>
            <th class="border px-3 py-2">Prénom</th>
            <th class="border px-3 py-2">Poste</th>
            <th class="border px-3 py-2">Salaire</th>
            <th class="border px-3 py-2">Date Embauche</th>
            <th class="border px-3 py-2">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($employes as $employe)
            <tr class="text-center hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $employe->nom }}</td>
                <td class="border px-3 py-2">{{ $employe->prenom }}</td>
                <td class="border px-3 py-2">{{ $employe->poste }}</td>
                <td class="border px-3 py-2">{{ $employe->salaire }} DH</td>
                <td class="border px-3 py-2">{{ $employe->date_embauche }} DH</td>
                <td class="px-4 py-2 border text-center">
                    <div class="flex justify-center space-x-2">
                        <!-- Bouton Show -->
                        <a href="{{ route('employes.show', $employe->id) }}"
                        class="px-3 py-1 font-semibold rounded bg-green-500 text-white hover:bg-green-600 flex items-center gap-1">
                        <i class="fa fa-eye"></i> Show
                        </a>

                        <!-- Bouton Modifier -->
                        <a href="{{ route('employes.edit', $employe->id) }}"
                        class="px-3 py-1 font-semibold rounded bg-amber-500 text-white hover:bg-amber-600 flex items-center gap-1">
                        <i class="fa-solid fa-pen-to-square"></i> Modifier
                        </a>

                        <!-- Bouton Supprimer -->
                        <form action="{{ route('employes.destroy', $employe->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1 font-semibold rounded bg-red-500 text-white hover:bg-red-600 flex items-center gap-1"
                                    onclick="return confirm('Supprimer ?')">
                                <i class="fa fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </td>

            </tr>
        @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
