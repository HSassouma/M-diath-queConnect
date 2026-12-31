<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: ../login.php");
    exit;
}

$prenom = htmlspecialchars($_SESSION["prenom"] ?? "Admin");
$nom = htmlspecialchars($_SESSION["nom"] ?? "");
$role = htmlspecialchars($_SESSION["role"] ?? "admin");

$data = require "recherche_pret.php";

$prets = $data["prets"];
$page = $data["page"];
$totalPages = $data["totalPages"];
$totalPrets = $data["totalPrets"];
$search = $search ?? "";

$messageErreur = "";
$raison = $_GET["raison"] ?? "";
$retour = $_GET["retour"] ?? "";

if ($raison === "adherent") {
    $messageErreur = "Impossible d'enregistrer le prêt : l'adhérent sélectionné n'existe pas.";
} elseif ($raison === "ouvrage") {
    $messageErreur = "Impossible d'enregistrer le prêt : l'ouvrage sélectionné n'existe pas.";
} elseif ($raison === "statut") {
    $messageErreur = "Impossible d'enregistrer le prêt : cet adhérent n'est pas actif.";
} elseif ($raison === "stock") {
    $messageErreur = "Impossible d'enregistrer le prêt : aucun exemplaire disponible pour cet ouvrage.";
} elseif ($raison === "invalide") {
    $messageErreur = "Impossible d'enregistrer le prêt : les informations envoyées sont invalides.";
}

$stmtAdherents = $pdo->prepare("SELECT id_adherent, nom, prenom, statut FROM adherents ORDER BY nom, prenom, id_adherent");
$stmtAdherents->execute();
$adherents = $stmtAdherents->fetchAll();

$stmtOuvrages = $pdo->prepare("SELECT id_ouvrage, titre, auteur FROM ouvrage ORDER BY titre, auteur, id_ouvrage");
$stmtOuvrages->execute();
$ouvrages = $stmtOuvrages->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des prêts | MédiathèqueConnect</title>
    <link rel="stylesheet" href="../assets/css/output.css">
</head>

<body class="min-h-screen bg-[#f6f8f7] text-slate-800">

    <nav class="sticky top-0 z-50 bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-[1600px] mx-auto px-5 lg:px-8 h-20 flex items-center justify-between">

            <a href="../dashboard.php" class="flex items-center gap-3">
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
                <a href="../dashboard.php" class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-[#073d32] font-medium text-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/>
                    </svg>
                    Tableau de bord
                </a>

                <a href="prets.php" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#073d32]/10 text-[#073d32] font-semibold text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5v-12Z"/>
                        <path stroke-width="1.8" stroke-linecap="round" d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M9 7h7"/>
                    </svg>
                    Gestion des prêts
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

                <a href="../logout.php" title="Déconnexion" class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                    </svg>
                </a>
            </div>

        </div>
    </nav>

    <main class="max-w-[1600px] mx-auto px-5 lg:px-8 py-8 space-y-8">

        <?php if (isset($_GET["ajouter"]) && $_GET["ajouter"] === "success"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>Prêt enregistré avec succès.</span>
            </div>
        <?php elseif (isset($_GET["ajouter"]) && $_GET["ajouter"] === "error"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-red-50 px-4 py-3 text-sm font-semibold text-slate-800 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
                <span><?= htmlspecialchars($messageErreur !== "" ? $messageErreur : "Impossible d'enregistrer le prêt. Vérifiez les informations saisies.") ?></span>
            </div>
        <?php endif; ?>

        <?php if ($retour === "success"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 shadow-sm" role="alert">
                <span>Le retour de l'ouvrage a été enregistré avec succès.</span>
            </div>
        <?php elseif ($retour === "error"): ?>
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700 shadow-sm" role="alert">
                <span>Impossible d'effectuer le retour. Ce prêt est introuvable ou déjà retourné.</span>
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
                    Gestion des prêts
                </h2>

                <p class="text-sm md:text-base text-white/70 mt-3 leading-relaxed max-w-xl">
                    Gérez les emprunts et les retours des ouvrages.
                    Consultez les prêts en cours et suivez les délais de restitution.
                </p>

                <a href="#liste-prets" class="inline-flex items-center gap-2 mt-6 bg-[#e8d2a5] text-[#073d32] px-5 py-3 rounded-lg text-sm font-bold hover:bg-[#f3dfb9] transition">
                    Consulter les prêts
                    <span>→</span>
                </a>
            </div>
        </section>

        <section id="liste-prets" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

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

                            <h3 class="text-lg font-bold">Liste des prêts</h3>
                        </div>

                        <p class="text-sm text-slate-500 mt-2">
                            Consultez et gérez les emprunts de la médiathèque.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="open-pret-modal"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#073d32] text-white text-sm font-semibold hover:bg-[#0b5545] transition"
                    >
                        <span>+</span>
                        Nouveau prêt
                    </button>

                </div>

                <form action="prets.php" method="GET" class="mt-5">
                    <div class="relative">
                        <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                            <path stroke-width="1.8" stroke-linecap="round" d="m16 16 4 4"/>
                        </svg>

                        <input
                            type="search"
                            name="search"
                            value="<?= htmlspecialchars($search) ?>"
                            placeholder="Rechercher par nom d'adhérent ou titre d'ouvrage..."
                            class="w-full pl-10 pr-4 py-3 text-sm border border-slate-200 rounded-lg outline-none focus:border-[#0b6b54] focus:ring-2 focus:ring-[#0b6b54]/10"
                        >
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">

                    <thead>
                        <tr class="bg-slate-50 text-slate-500">
                            <th class="px-5 py-4 font-semibold">Adhérent</th>
                            <th class="px-4 py-4 font-semibold">Ouvrage</th>
                            <th class="px-4 py-4 font-semibold">Date de sortie</th>
                            <th class="px-4 py-4 font-semibold">Retour prévu</th>
                            <th class="px-4 py-4 font-semibold">Statut</th>
                            <th class="px-4 py-4 font-semibold text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <?php if (count($prets) > 0): ?>

                            <?php foreach ($prets as $pret): ?>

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

                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-5 py-4 font-semibold">
                                        <?= htmlspecialchars($pret["nom_complet"]) ?>
                                    </td>

                                    <td class="px-4 py-4 text-slate-500">
                                        <?= htmlspecialchars($pret["titre"]) ?>
                                    </td>

                                    <td class="px-4 py-4">
                                        <?= date("d/m/Y", strtotime($pret["date_sortie"])) ?>
                                    </td>

                                    <td class="px-4 py-4">
                                        <?= date("d/m/Y", strtotime($pret["date_retour_prevue"])) ?>
                                    </td>

                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold <?= $couleur ?>">
                                            <?= $statut ?>
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <?php if ($pret["date_retour_reelle"] === null): ?>
                                            <form action="retourner_pret.php" method="POST">
                                                <input type="hidden" name="id_pret" value="<?= $pret["id_pret"] ?>">

                                                <button type="submit" class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100 transition">
                                                    Retourner
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-400">Terminé</span>
                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                    Aucun prêt trouvé.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">

                <p class="text-xs text-slate-500">
                    Page <?= $page ?> sur <?= $totalPages ?>
                    — <?= $totalPrets ?> prêts au total
                </p>

                <div class="flex items-center gap-2">

                    <?php if ($page > 1): ?>
                        <a
                            href="?search=<?= urlencode($search) ?>&page_prets=<?= $page - 1 ?>#liste-prets"
                            class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition"
                        >
                            Précédent
                        </a>
                    <?php else: ?>
                        <span class="px-4 py-2 rounded-lg border border-slate-100 text-sm text-slate-300 cursor-not-allowed">
                            Précédent
                        </span>
                    <?php endif; ?>

                    <?php if ($page < $totalPages): ?>
                        <a
                            href="?search=<?= urlencode($search) ?>&page_prets=<?= $page + 1 ?>#liste-prets"
                            class="px-4 py-2 rounded-lg bg-[#073d32] text-white text-sm font-medium hover:bg-[#0b5545] transition"
                        >
                            Suivant
                        </a>
                    <?php else: ?>
                        <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm cursor-not-allowed">
                            Suivant
                        </span>
                    <?php endif; ?>

                </div>

            </div>

        </section>

        <footer class="border-t border-slate-200 pt-5 pb-2 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <p>© 2026 MédiathèqueConnect. Tous droits réservés.</p>
            <p>Lire • Apprendre • Grandir</p>
        </footer>

    </main>

    <div id="pret-modal">

        <div class="ouvrage-modal-card">

            <div class="ouvrage-modal-header">
                <div>
                    <h3>Nouveau prêt</h3>
                    <p>Remplissez les informations du nouvel emprunt.</p>
                </div>

                <button
                    type="button"
                    id="close-pret-modal"
                    class="ouvrage-modal-close"
                    aria-label="Fermer"
                >
                    ✕
                </button>
            </div>

            <form action="ajouter_prets.php" method="POST" class="ouvrage-modal-form">

                <div class="ouvrage-fields">

                    <div class="ouvrage-field ouvrage-field-full">
                        <label for="id_adherent">Nom de l'adhérent</label>
                        <select
                            id="id_adherent"
                            name="id_adherent"
                            required
                            class="ouvrage-input"
                        >
                            <option value="">Sélectionner un adhérent</option>
                            <?php foreach ($adherents as $adherent): ?>
                                <option value="<?= $adherent["id_adherent"] ?>">
                                    <?= htmlspecialchars($adherent["nom"] . " " . $adherent["prenom"]) ?> (#<?= $adherent["id_adherent"] ?>) — <?= htmlspecialchars($adherent["statut"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="ouvrage-field ouvrage-field-full">
                        <label for="id_ouvrage">Titre de l'ouvrage</label>
                        <select
                            id="id_ouvrage"
                            name="id_ouvrage"
                            required
                            class="ouvrage-input"
                        >
                            <option value="">Sélectionner un ouvrage</option>
                            <?php foreach ($ouvrages as $ouvrage): ?>
                                <option value="<?= $ouvrage["id_ouvrage"] ?>">
                                    <?= htmlspecialchars($ouvrage["titre"]) ?> — <?= htmlspecialchars($ouvrage["auteur"]) ?> (#<?= $ouvrage["id_ouvrage"] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>

                <div class="ouvrage-modal-actions">

                    <button
                        type="button"
                        id="cancel-pret-modal"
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

    <script>
        const pretModal = document.getElementById("pret-modal");
        const openPretButton = document.getElementById("open-pret-modal");
        const closePretButton = document.getElementById("close-pret-modal");
        const cancelPretButton = document.getElementById("cancel-pret-modal");

        function ouvrirPretModal() {
            pretModal.classList.add("flex");
        }

        function fermerPretModal() {
            pretModal.classList.remove("flex");
        }

        openPretButton.addEventListener("click", ouvrirPretModal);
        closePretButton.addEventListener("click", fermerPretModal);
        cancelPretButton.addEventListener("click", fermerPretModal);

        pretModal.addEventListener("click", function(event) {
            if (event.target === pretModal) {
                fermerPretModal();
            }
        });

        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                fermerPretModal();
            }
        });
    </script>

</body>
</html>