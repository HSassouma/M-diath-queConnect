
<?php
session_start();

if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$prenom = htmlspecialchars($_SESSION["prenom"] ?? "Admin");
$nom = htmlspecialchars($_SESSION["nom"] ?? "");
$role = htmlspecialchars($_SESSION["role"] ?? "admin");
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

    <!-- Navbar -->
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

        <!-- Hero -->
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

        <!-- KPI cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" d="M12 6.5C9.5 3.8 5.5 3.5 2.5 4.5v14c3-1 7-.7 9.5 2 2.5-2.7 6.5-3 9.5-2v-14c-3-1-7-.7-9.5 2Z"/>
                            <path stroke-width="1.7" stroke-linecap="round" d="M12 6.5v14"/>
                        </svg>
                    </div>
                    <span class="text-xs text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">Catalogue</span>
                </div>
                <p class="text-3xl font-bold mt-4">1 215</p>
                <p class="text-sm text-slate-500 mt-1">Ouvrages</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6"/>
                        </svg>
                    </div>
                    <span class="text-xs text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full">Membres</span>
                </div>
                <p class="text-3xl font-bold mt-4">1 200</p>
                <p class="text-sm text-slate-500 mt-1">Adhérents</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M17 3 21 7l-4 4M3 7h18M7 21l-4-4 4-4m14 4H3"/>
                        </svg>
                    </div>
                    <span class="text-xs text-purple-600 bg-purple-50 px-2.5 py-1 rounded-full">Emprunts</span>
                </div>
                <p class="text-3xl font-bold mt-4">342</p>
                <p class="text-sm text-slate-500 mt-1">Prêts en cours</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/>
                            <path stroke-width="1.8" stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </div>
                    <span class="text-xs text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">Ce mois</span>
                </div>
                <p class="text-3xl font-bold mt-4">128</p>
                <p class="text-sm text-slate-500 mt-1">Retours effectués</p>
            </div>

        </section>

        <!-- Main content: 70% books / 30% loans -->
        <section class="grid grid-cols-1 lg:grid-cols-10 gap-5 items-start">

            <!-- Books: 70% -->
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

                        <span class="text-xs font-medium text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                            1 215 ouvrages
                        </span>
                    </div>

                    <!-- Search and filter -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5">
                        <div class="relative">
                            <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                                <path stroke-width="1.8" stroke-linecap="round" d="m16 16 4 4"/>
                            </svg>
                            <input type="search" placeholder="Rechercher par titre ou auteur..." class="w-full pl-10 pr-4 py-3 text-sm border border-slate-200 rounded-lg outline-none focus:border-[#0b6b54] focus:ring-2 focus:ring-[#0b6b54]/10">
                        </div>

                        <select class="w-full px-3 py-3 text-sm border border-slate-200 rounded-lg outline-none focus:border-[#0b6b54] bg-white">
                            <option value="">Toutes les catégories</option>
                            <option>Roman</option>
                            <option>Science</option>
                            <option>Histoire</option>
                            <option>Informatique</option>
                            <option>Jeunesse</option>
                            <option>Policier</option>
                            <option>Biographie</option>
                            <option>Philosophie</option>
                        </select>
                    </div>
                </div>

                <!-- Books table -->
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

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">Clean Code</td>
                                <td class="px-4 py-4 text-slate-500">Robert C. Martin</td>
                                <td class="px-4 py-4"><span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">Informatique</span></td>
                                <td class="px-4 py-4">2008</td>
                                <td class="px-4 py-4 font-medium">8</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">Dune</td>
                                <td class="px-4 py-4 text-slate-500">Frank Herbert</td>
                                <td class="px-4 py-4"><span class="text-xs bg-purple-50 text-purple-700 px-2.5 py-1 rounded-full">Science</span></td>
                                <td class="px-4 py-4">1965</td>
                                <td class="px-4 py-4 font-medium">5</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">Le Petit Prince</td>
                                <td class="px-4 py-4 text-slate-500">Antoine de Saint-Exupéry</td>
                                <td class="px-4 py-4"><span class="text-xs bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full">Jeunesse</span></td>
                                <td class="px-4 py-4">1943</td>
                                <td class="px-4 py-4 font-medium">12</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">Sapiens</td>
                                <td class="px-4 py-4 text-slate-500">Yuval Noah Harari</td>
                                <td class="px-4 py-4"><span class="text-xs bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full">Histoire</span></td>
                                <td class="px-4 py-4">2011</td>
                                <td class="px-4 py-4 font-medium">6</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">1984</td>
                                <td class="px-4 py-4 text-slate-500">George Orwell</td>
                                <td class="px-4 py-4"><span class="text-xs bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full">Roman</span></td>
                                <td class="px-4 py-4">1949</td>
                                <td class="px-4 py-4 font-medium">9</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">L'Étranger</td>
                                <td class="px-4 py-4 text-slate-500">Albert Camus</td>
                                <td class="px-4 py-4"><span class="text-xs bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full">Roman</span></td>
                                <td class="px-4 py-4">1942</td>
                                <td class="px-4 py-4 font-medium">4</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">Une brève histoire du temps</td>
                                <td class="px-4 py-4 text-slate-500">Stephen Hawking</td>
                                <td class="px-4 py-4"><span class="text-xs bg-purple-50 text-purple-700 px-2.5 py-1 rounded-full">Science</span></td>
                                <td class="px-4 py-4">1988</td>
                                <td class="px-4 py-4 font-medium">7</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">L'Art de la guerre</td>
                                <td class="px-4 py-4 text-slate-500">Sun Tzu</td>
                                <td class="px-4 py-4"><span class="text-xs bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full">Histoire</span></td>
                                <td class="px-4 py-4">500</td>
                                <td class="px-4 py-4 font-medium">3</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">PHP et MySQL</td>
                                <td class="px-4 py-4 text-slate-500">Auteur de démonstration</td>
                                <td class="px-4 py-4"><span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">Informatique</span></td>
                                <td class="px-4 py-4">2022</td>
                                <td class="px-4 py-4 font-medium">5</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-semibold">Les Misérables</td>
                                <td class="px-4 py-4 text-slate-500">Victor Hugo</td>
                                <td class="px-4 py-4"><span class="text-xs bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full">Roman</span></td>
                                <td class="px-4 py-4">1862</td>
                                <td class="px-4 py-4 font-medium">10</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" onclick="removeBook(this)" title="Retirer de la liste" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">
                        Affichage de <span class="font-semibold text-slate-700">1 à 10</span> sur <span class="font-semibold text-slate-700">1 215 ouvrages</span>
                    </p>

                    <div class="flex items-center gap-1">
                        <button type="button" disabled class="w-9 h-9 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">‹</button>
                        <button type="button" class="w-9 h-9 rounded-lg bg-[#073d32] text-white text-sm font-semibold">1</button>
                        <button type="button" class="w-9 h-9 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm">2</button>
                        <button type="button" class="w-9 h-9 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm">3</button>
                        <span class="px-1 text-slate-400">...</span>
                        <button type="button" class="w-9 h-9 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm">122</button>
                        <button type="button" class="w-9 h-9 rounded-lg border border-slate-200 hover:bg-slate-50">›</button>
                    </div>
                </div>

            </div>

            <!-- Loans: 30% -->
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

                    <div class="flex items-start gap-3 pb-4 border-b border-slate-100">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs font-bold">FZ</div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">Fatima Zahra El Idrissi</p>
                            <p class="text-xs text-slate-500 mt-1">Dune</p>
                            <div class="flex items-center justify-between mt-2 gap-2">
                                <span class="text-xs text-slate-400">15/04/2025</span>
                                <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-1 rounded-full">En cours</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 pb-4 border-b border-slate-100">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center text-xs font-bold">AB</div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">Ahmed Benali</p>
                            <p class="text-xs text-slate-500 mt-1">Clean Code</p>
                            <div class="flex items-center justify-between mt-2 gap-2">
                                <span class="text-xs text-slate-400">14/04/2025</span>
                                <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-1 rounded-full">En cours</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 pb-4 border-b border-slate-100">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center text-xs font-bold">SA</div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">Salma El Amrani</p>
                            <p class="text-xs text-slate-500 mt-1">Le Petit Prince</p>
                            <div class="flex items-center justify-between mt-2 gap-2">
                                <span class="text-xs text-slate-400">12/04/2025</span>
                                <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-1 rounded-full">En cours</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-purple-50 text-purple-700 flex items-center justify-center text-xs font-bold">YM</div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">Youssef Mansouri</p>
                            <p class="text-xs text-slate-500 mt-1">Sapiens</p>
                            <div class="flex items-center justify-between mt-2 gap-2">
                                <span class="text-xs text-slate-400">10/04/2025</span>
                                <span class="text-[11px] font-medium text-amber-700 bg-amber-50 px-2 py-1 rounded-full">En retard</span>
                            </div>
                        </div>
                    </div>

                    <a href="prets.php" class="flex items-center justify-center gap-2 w-full mt-2 px-4 py-3 rounded-lg border border-slate-200 text-[#073d32] text-sm font-semibold hover:bg-emerald-50 transition">
                        Voir tous les prêts
                        <span>→</span>
                    </a>

                </div>

            </aside>

        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-200 pt-5 pb-2 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <p>© 2026 MédiathèqueConnect. Tous droits réservés.</p>
            <p>Lire • Apprendre • Grandir</p>
        </footer>

    </main>

    <script>
        function removeBook(button) {
            if (confirm("Voulez-vous retirer cet ouvrage de la liste affichée ?")) {
                button.closest("tr").remove();
            }
        }
    </script>

</body>
</html>
