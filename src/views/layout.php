<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "Roll'n Play" ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/Rollnplay/public/assets/css/style.css">
</head>

<body class="bg-dark text-light">

    <!-- HEADER -->
    <header class="p-3 border-bottom bg-black">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h4 m-0">
                <a href="/Rollnplay" class="text-light text-decoration-none">🎮 Roll’n Play</a>
            </h1>

            <nav>
                <a href="/Rollnplay" class="text-light ms-3">Accueil</a>
                <a href="#" class="text-light ms-3">Connexion</a>
            </nav>
        </div>
    </header>

    <!-- CONTENU DES VUES -->
    <main class="container py-4">
        <?= $content ?>
    </main>

    <!-- FOOTER -->
    <footer class="mt-5 text-center text-secondary pb-3">
        <small>Roll’n Play © <?= date('Y') ?></small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
