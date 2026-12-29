<?php
// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Classe Bootstrap de la pastille selon l'état de l'équipement
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

// Adresse interne de l'application, depuis la racine du site
function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

// Chemin demandé, sans paramètres ni barre finale. Pour Flight, « url » contient aussi les paramètres.
function chemin(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Nettoie une valeur reçue. Une adresse comme ?q[]=x envoie un tableau : il est traité comme un champ vide.
function texte(mixed $valeur): string
{
    return is_string($valeur) ? trim($valeur) : '';
}

// Rend la vue dans la variable $contenu, puis la mise en page qui l'affiche
function afficher(string $gabarit, array $donnees, string $titre): void
{
    Flight::render($gabarit, $donnees + ['titre' => $titre], 'contenu');
    Flight::render('layout', [
        'titre'        => $titre,
        'chemin'       => chemin(),
        'confirmation' => lire_message(),
    ]);
}

// Affiche la page d'erreur dans la mise en page, avec son code HTTP, et arrête le traitement
function erreur(int $code, string $message): never
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    Flight::halt($code, ob_get_clean());
    exit;
}

// Note le détail d'une erreur dans data/erreurs.log, pour le développeur seulement
function journaliser(Throwable $exception): void
{
    $ligne = sprintf(
        "[%s] %s %s | %s : %s | %s:%d\n%s\n\n",
        date('Y-m-d H:i:s'),
        Flight::request()->method,
        chemin(),
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine(),
        $exception->getTraceAsString()
    );

    // Si data/ n'est pas accessible en écriture, le message part dans le journal de PHP
    if (!@error_log($ligne, 3, JOURNAL_ERREURS)) {
        error_log($ligne);
    }
}

// Efface la page commencée avant une erreur, pour ne pas l'envoyer avec la page d'erreur
function vider_tampons(): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
}

// Garde un message en session, pour la page affichée après la redirection
function annoncer(string $message): void
{
    demarrer_session();
    $_SESSION['message'] = $message;
}

// Renvoie le message en attente et l'efface : il ne s'affiche qu'une fois
function lire_message(): ?string
{
    // Sans cookie de session, aucun message n'attend : inutile d'ouvrir une session
    if (!isset(Flight::request()->cookies[session_name()])) {
        return null;
    }

    demarrer_session();
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}

function demarrer_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
    }
}
