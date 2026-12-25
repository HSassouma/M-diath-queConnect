<?php
session_start();
require_once "config/database.php";
require_once "ouvrage_prets_pagination.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$prenom = htmlspecialchars($_SESSION["prenom"] ?? "Admin");
$nom = htmlspecialchars($_SESSION["nom"] ?? "");
$role = htmlspecialchars($_SESSION["role"] ?? "admin");

$search = $_GET["search"] ?? "";
$categories = $_GET["categories"] ?? "";

$filter = require __DIR__ . "/ouvrage/filter.php";

$data = get_ouvrage($pdo, $filter["books"], $filter["totalBook"]);
$books = $data["books"];
$page = $data["page"];
$totalePage = $data["totalePage"];

$prets = getPrets($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MédiathèqueConnect</title>
    <link rel="stylesheet" href="assets/css/output.css">

</head>

<body class="min-h-screen bg-[#f6f8f7] text-slate-800">

    <nav class="sticky top-0 z-50 bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-[1600px] mx-auto px-5 lg:px-8 h-20 flex items-center justify-between">

            <a href="dashboard.php" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#073d32] text-white flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" d="M12 6.5C9.5 3.8 5.5 3.5 2.5 4.5v14c3-1 7-.7 9.5 2 2.5-2.7 6.5-3 9.5-2v-14c-3-1-7-.7-9.5 2Z"/>
                        <path stroke-width="1.7" stroke-linecap="round" d="M12 6.5v14"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-[#073d32]">MédiathèqueConnect</h1>
                    <p class="text-xs text-slate-400">Gestion de médiathèque</p>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-2">
                <a href="#dashboard" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#073d32]/10 text-[#073d32] font-semibold text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/>
                    </svg>
                    Tableau de bord
                </a>

                <a href="#ouvrages" class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-[#073d32] font-medium text-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5v-12Z"/>
                        <path stroke-width="1.8" stroke-linecap="round" d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M9 7h7"/>
                    </svg>
                    Ouvrages
                </a>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold"><?= $prenom . " " . $nom ?></p>
                    <p class="text-xs text-slate-400"><?= ucfirst($role) ?></p>
                </div>

                <button type="button" class="w-10 h-10 rounded-full bg-[#073d32] text-white flex items-center justify-center hover:bg-[#0b5545] transition" title="Profil utilisateur">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                    </svg>
                </button>

                <a href="logout.php" title="Déconnexion" class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                    </svg>
                </a>
            </div>

        </div>
    </nav>

    <main id="dashboard" class="max-w-[1600px] mx-auto px-5 lg:px-8 py-8 space-y-8">

        <?php if (isset($_GET["delete"]) && $_GET["delete"] === "success"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>Ouvrage supprimé avec succès.</span>
            </div>
        <?php elseif (isset($_GET["delete"]) && $_GET["delete"] === "error"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-red-50 px-4 py-3 text-sm font-semibold text-slate-800 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
                <span>Impossible de supprimer cet ouvrage : il est associé à un ou plusieurs prêts.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET["modifier"]) && $_GET["modifier"] === "success"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>Ouvrage modifié avec succès.</span>
            </div>
        <?php elseif (isset($_GET["modifier"]) && $_GET["modifier"] === "error"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-red-50 px-4 py-3 text-sm font-semibold text-slate-800 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
                <span>Impossible de modifier cet ouvrage. Vérifiez les informations saisies.</span>
            </div>
        <?php endif; ?>

        <section class="relative overflow-hidden rounded-2xl bg-[#073d32] text-white p-7 md:p-10">
            <div class="absolute -right-10 -top-20 w-72 h-72 rounded-full border-[35px] border-white/5"></div>
            <div class="absolute right-36 -bottom-32 w-64 h-64 rounded-full border-[30px] border-white/5"></div>

            <div class="relative z-10 max-w-2xl">
                <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider uppercase text-[#e8d2a5] bg-white/10 px-3 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                    Espace de gestion
                </span>

                <h2 class="text-2xl md:text-4xl font-bold mt-5 leading-tight">
                    Bienvenue, <?= $prenom ?> !
                </h2>

                <p class="text-sm md:text-base text-white/70 mt-3 leading-relaxed max-w-xl">
                    Gérez votre médiathèque en toute simplicité. Consultez les ouvrages,
                    suivez les emprunts et gardez toutes vos activités organisées au même endroit.
                </p>

                <a href="#ouvrages" class="inline-flex items-center gap-2 mt-6 bg-[#e8d2a5] text-[#073d32] px-5 py-3 rounded-lg text-sm font-bold hover:bg-[#f3dfb9] transition">
                    Consulter les ouvrages
                    <span>→</span>
                </a>
            </div>
        </section>

        

        <section class="grid grid-cols-1 lg:grid-cols-10 gap-5 items-start">

            <div id="ouvrages" class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="p-5 md:p-6 border-b border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#073d32] flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5v-12Z"/>
                                        <path stroke-width="1.8" stroke-linecap="round" d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold">Catalogue des ouvrages</h3>
                            </div>
                            <p class="text-sm text-slate-500 mt-2">Consultez et gérez les ouvrages de la médiathèque.</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                                1 215 ouvrages
                            </span>

                            <button
                                type="button"
                                id="open-modal"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#073d32] text-white text-sm font-semibold hover:bg-[#0b5545] transition"
                            >
                                <span>+</span>
                                Ajouter
                            </button>
                        </div>
                    </div>

                    <form action="dashboard.php" method="get" class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5">

                        <div class="relative">
                            <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                                <path stroke-width="1.8" stroke-linecap="round" d="m16 16 4 4"/>
                            </svg>

                            <input
                                type="search"
                                name="search"
                                value="<?= htmlspecialchars($search) ?>"
                                placeholder="Rechercher par titre ou auteur..."
                                class="w-full pl-10 pr-4 py-3 text-sm border border-slate-200 rounded-lg outline-none focus:border-[#0b6b54] focus:ring-2 focus:ring-[#0b6b54]/10"
                            >
                        </div>

                        <select name="categories" class="w-full px-3 py-3 text-sm border border-slate-200 rounded-lg outline-none focus:border-[#0b6b54] bg-white">
                            <option value="">Toutes les catégories</option>
                            <option value="Roman" <?= $categories === "Roman" ? "selected" : "" ?>>Roman</option>
                            <option value="Science" <?= $categories === "Science" ? "selected" : "" ?>>Science</option>
                            <option value="Histoire" <?= $categories === "Histoire" ? "selected" : "" ?>>Histoire</option>
                            <option value="Informatique" <?= $categories === "Informatique" ? "selected" : "" ?>>Informatique</option>
                            <option value="Jeunesse" <?= $categories === "Jeunesse" ? "selected" : "" ?>>Jeunesse</option>
                            <option value="Policier" <?= $categories === "Policier" ? "selected" : "" ?>>Policier</option>
                            <option value="Biographie" <?= $categories === "Biographie" ? "selected" : "" ?>>Biographie</option>
                            <option value="Philosophie" <?= $categories === "Philosophie" ? "selected" : "" ?>>Philosophie</option>
                        </select>

                        <button type="submit" class="sm:col-span-2 px-4 py-3 rounded-lg bg-[#073d32] text-white text-sm font-semibold hover:bg-[#0b5545] transition">
                            Rechercher / Filtrer
                        </button>

                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500">
                                <th class="px-5 py-4 font-semibold">Ouvrage</th>
                                <th class="px-4 py-4 font-semibold">Auteur</th>
                                <th class="px-4 py-4 font-semibold">Catégorie</th>
                                <th class="px-4 py-4 font-semibold">Année</th>
                                <th class="px-4 py-4 font-semibold">Exemplaires</th>
                                <th class="px-4 py-4 font-semibold text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody id="books-table" class="divide-y divide-slate-100">

                            <?php if (!empty($books)): ?>

                                <?php foreach ($books as $book): ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-5 py-4 font-semibold">
                                            <?= htmlspecialchars($book["titre"]) ?>
                                        </td>

                                        <td class="px-4 py-4 text-slate-500">
                                            <?= htmlspecialchars($book["auteur"]) ?>
                                        </td>

                                        <td class="px-4 py-4">
                                            <span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">
                                                <?= htmlspecialchars($book["categories"] ?? "Non classé") ?>
                                            </span>
                                        </td>

                                        <td class="px-4 py-4">
                                            <?= htmlspecialchars($book["annee_publication"]) ?>
                                        </td>

                                        <td class="px-4 py-4 font-medium">
                                            <?= htmlspecialchars($book["nombre_exemplaires"]) ?>
                                        </td>

                                        <td class="px-4 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button" title="Modifier" aria-label="Modifier"
                                                    class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-slate-100 transition"
                                                    data-id="<?= $book["id_ouvrage"] ?>"
                                                    data-titre="<?= htmlspecialchars($book["titre"]) ?>"
                                                    data-auteur="<?= htmlspecialchars($book["auteur"]) ?>"
                                                    data-annee="<?= htmlspecialchars($book["annee_publication"]) ?>"
                                                    data-exemplaires="<?= htmlspecialchars($book["nombre_exemplaires"]) ?>"
                                                    data-isbn="<?= htmlspecialchars($book["isbn"]) ?>"
                                                    data-categories="<?= htmlspecialchars($book["categories"] ?? "") ?>"
                                                    onclick="ouvrirModifier(this)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 20h9"/>
                                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                                    </svg>
                                                </button>

                                                <form action="ouvrage/delete_ouvrage.php" method="POST"
                                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet ouvrage ?')">

                                                    <input type="hidden" name="id_ouvrage"
                                                        value="<?= $book["id_ouvrage"] ?>">

                                                    <button type="submit" title="Supprimer"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">

                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                        Aucun ouvrage trouvé.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">

                    <p class="text-xs text-slate-500">
                        Page <?= $page ?> sur <?= $totalePage ?>
                    </p>

                    <div class="flex items-center gap-2">

                        <?php if ($page > 1): ?>
                            <a href="?search=<?= urlencode($search) ?>&categories=<?= urlencode($categories) ?>&page=<?= $page - 1 ?>"
                                class="px-4 py-2 rounded-lg border border-slate-200 text-sm hover:bg-slate-50 transition">
                                Précédent
                            </a>
                        <?php endif; ?>

                        <?php if ($page < $totalePage): ?>
                            <a href="?search=<?= urlencode($search) ?>&categories=<?= urlencode($categories) ?>&page=<?= $page + 1 ?>"
                                class="px-4 py-2 rounded-lg bg-[#073d32] text-white text-sm hover:bg-[#0b5545] transition">
                                Suivant
                            </a>
                        <?php endif; ?>

                    </div>
                </div>

            </div>

            <aside class="lg:col-span-3 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="p-5 border-b border-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M17 3 21 7l-4 4M3 7h18M7 21l-4-4 4-4m14 4H3"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold">Prêts récents</h3>
                            </div>
                            <p class="text-sm text-slate-500 mt-2">Dernières opérations</p>
                        </div>
                    </div>
                </div>
               
                <div class="p-5 space-y-4">
 <?php foreach($prets as $pret):?>
    <?php
if ($pret["date_retour_reelle"] !== null) {
    $statut = "Retourné";
    $couleur = "bg-blue-50 text-blue-700";
} elseif ($pret["date_retour_prevue"] < date("Y-m-d")) {
    $statut = "En retard";
    $couleur = "bg-red-50 text-red-600";
} else {
    $statut = "En cours"; 
    $couleur = "bg-emerald-50 text-emerald-700";
}
?>
                <div class="flex items-start gap-3 pb-4 border-b border-slate-100">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs font-bold">FZ</div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold"><?= $pret["nom_complet"]?></p>
                            <p class="text-xs text-slate-500 mt-1"><?= $pret["titre"]?></p>
                            <div class="flex items-center justify-between mt-2 gap-2">
                                <span class="text-xs text-slate-400"><?= $pret["date_sortie"]?></span>
                                <span class="inline-flex items-center rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold whitespace-nowrap <?= $couleur ?>"><?= $statut ?></span>
                            </div>
                        </div>
                    </div>     
                <?php endforeach;?>
                    <a href="prets/prets.php" class="flex items-center justify-center gap-2 w-full mt-2 px-4 py-3 rounded-lg border border-slate-200 text-[#073d32] text-sm font-semibold hover:bg-emerald-50 transition">
                        Voir tous les prêts
                        <span>→</span>
                    </a>

                </div>

            </aside>

        </section>

        <footer class="border-t border-slate-200 pt-5 pb-2 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <p>© 2026 MédiathèqueConnect. Tous droits réservés.</p>
            <p>Lire • Apprendre • Grandir</p>
        </footer>

    </main>

    <div id="ouvrage-modal">
        <div class="ouvrage-modal-card">
            <div class="ouvrage-modal-header">
                <div>
                    <h3>Ajouter un ouvrage</h3>
                    <p>Remplissez les informations du nouvel ouvrage.</p>
                </div>

                <button
                    type="button"
                    id="close-modal"
                    class="ouvrage-modal-close"
                    aria-label="Fermer"
                >
                    ✕
                </button>
            </div>

            <form action="ouvrage/ajouter_ouvrage.php" method="POST" class="ouvrage-modal-form">

                <div class="ouvrage-fields">
                    <div class="ouvrage-field">
                        <label for="titre">Titre</label>
                        <input
                            type="text"
                            id="titre"
                            name="titre"
                            required
                            maxlength="100"
                            placeholder="Titre de l'ouvrage"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field">
                        <label for="auteur">Auteur</label>
                        <input
                            type="text"
                            id="auteur"
                            name="auteur"
                            required
                            maxlength="50"
                            placeholder="Nom de l'auteur"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field">
                        <label for="annee_publication">Année de publication</label>
                        <input
                            type="number"
                            id="annee_publication"
                            name="annee_publication"
                            required
                            min="1000"
                            max="9999"
                            placeholder="2026"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field">
                        <label for="nombre_exemplaires">Nombre d'exemplaires</label>
                        <input
                            type="number"
                            id="nombre_exemplaires"
                            name="nombre_exemplaires"
                            required
                            min="1"
                            placeholder="5"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field ouvrage-field-full">
                        <label for="isbn">ISBN</label>
                        <input
                            type="text"
                            id="isbn"
                            name="isbn"
                            required
                            maxlength="15"
                            placeholder="ISBN de l'ouvrage"
                            class="ouvrage-input"
                        >
                    </div>
                </div>

                <div class="ouvrage-categories">
                    <p class="ouvrage-section-label">Catégories</p>
                    <div class="ouvrage-categories-grid">
                        <?php
                        $listeCategories = [
                            "Roman", "Science", "Histoire", "Informatique",
                            "Jeunesse", "Policier", "Biographie", "Philosophie"
                        ];
                        ?>

                        <?php foreach ($listeCategories as $categorie): ?>
                            <label class="ouvrage-category">
                                <input
                                    type="checkbox"
                                    name="categories[]"
                                    value="<?= htmlspecialchars($categorie) ?>"
                                >
                                <?= htmlspecialchars($categorie) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="ouvrage-modal-actions">
                    <button
                        type="button"
                        id="cancel-modal"
                        class="ouvrage-btn ouvrage-btn-secondary"
                    >
                        Annuler
                    </button>

                    <button
                        type="submit"
                        class="ouvrage-btn ouvrage-btn-primary"
                    >
                        Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>

    <div id="modifier-modal">
        <div class="ouvrage-modal-card">
            <div class="ouvrage-modal-header">
                <div>
                    <h3>Modifier un ouvrage</h3>
                    <p>Modifiez les informations de cet ouvrage.</p>
                </div>

                <button
                    type="button"
                    id="close-modifier"
                    class="ouvrage-modal-close"
                    aria-label="Fermer"
                >
                    ✕
                </button>
            </div>

            <form action="ouvrage/modifier_ouvrage.php" method="POST" class="ouvrage-modal-form">

                <input type="hidden" id="modifier-id" name="id_ouvrage" value="">

                <div class="ouvrage-fields">
                    <div class="ouvrage-field">
                        <label for="modifier-titre">Titre</label>
                        <input
                            type="text"
                            id="modifier-titre"
                            name="titre"
                            required
                            maxlength="100"
                            placeholder="Titre de l'ouvrage"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field">
                        <label for="modifier-auteur">Auteur</label>
                        <input
                            type="text"
                            id="modifier-auteur"
                            name="auteur"
                            required
                            maxlength="50"
                            placeholder="Nom de l'auteur"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field">
                        <label for="modifier-annee">Année de publication</label>
                        <input
                            type="number"
                            id="modifier-annee"
                            name="annee_publication"
                            required
                            min="1000"
                            max="9999"
                            placeholder="2026"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field">
                        <label for="modifier-exemplaires">Nombre d'exemplaires</label>
                        <input
                            type="number"
                            id="modifier-exemplaires"
                            name="nombre_exemplaires"
                            required
                            min="1"
                            placeholder="5"
                            class="ouvrage-input"
                        >
                    </div>

                    <div class="ouvrage-field ouvrage-field-full">
                        <label for="modifier-isbn">ISBN</label>
                        <input
                            type="text"
                            id="modifier-isbn"
                            name="isbn"
                            required
                            maxlength="15"
                            placeholder="ISBN de l'ouvrage"
                            class="ouvrage-input"
                        >
                    </div>
                </div>

                <div class="ouvrage-categories">
                    <p class="ouvrage-section-label">Catégories</p>
                    <div class="ouvrage-categories-grid">
                        <?php foreach ($listeCategories as $categorie): ?>
                            <label class="ouvrage-category">
                                <input
                                    type="checkbox"
                                    name="categories[]"
                                    value="<?= htmlspecialchars($categorie) ?>"
                                >
                                <?= htmlspecialchars($categorie) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="ouvrage-modal-actions">
                    <button
                        type="button"
                        id="cancel-modifier"
                        class="ouvrage-btn ouvrage-btn-secondary"
                    >
                        Annuler
                    </button>

                    <button
                        type="submit"
                        class="ouvrage-btn ouvrage-btn-primary"
                    >
                        Enregistrer les modifications
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("ouvrage-modal");
        const openButton = document.getElementById("open-modal");
        const closeButton = document.getElementById("close-modal");
        const cancelButton = document.getElementById("cancel-modal");

      openButton.addEventListener("click", function () {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
});

        function closeModal() {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        }

        closeButton.addEventListener("click", closeModal);
        cancelButton.addEventListener("click", closeModal);

        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeModal();
            }
        });
        const modifierModal = document.getElementById("modifier-modal");
        const closeModifierButton = document.getElementById("close-modifier");
        const cancelModifierButton = document.getElementById("cancel-modifier");

        function ouvrirModifier(button) {
            document.getElementById("modifier-id").value = button.dataset.id;
            document.getElementById("modifier-titre").value = button.dataset.titre;
            document.getElementById("modifier-auteur").value = button.dataset.auteur;
            document.getElementById("modifier-annee").value = button.dataset.annee;
            document.getElementById("modifier-exemplaires").value = button.dataset.exemplaires;
            document.getElementById("modifier-isbn").value = button.dataset.isbn;

            const categoriesChoisies = button.dataset.categories.split(", ");
            const casesCategories = modifierModal.querySelectorAll('input[name="categories[]"]');

            casesCategories.forEach(function (caseCategorie) {
                caseCategorie.checked = categoriesChoisies.includes(caseCategorie.value);
            });

            modifierModal.classList.add("flex");
        }

        function fermerModifier() {
            modifierModal.classList.remove("flex");
        }

        closeModifierButton.addEventListener("click", fermerModifier);
        cancelModifierButton.addEventListener("click", fermerModifier);

        modifierModal.addEventListener("click", function (event) {
            if (event.target === modifierModal) {
                fermerModifier();
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                fermerModifier();
            }
        });
    </script>

</body>
</html>
