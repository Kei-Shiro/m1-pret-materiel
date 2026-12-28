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

// Chemin demandé, sans paramètres ni barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Exécute un gabarit avec ses données, puis place son HTML dans la mise en page
function vue(string $gabarit, array $donnees, string $titre): void
{
    // EXTR_SKIP : une donnée ne peut pas remplacer $gabarit, $donnees ou $titre
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    $confirmation = lire_message();
    require RACINE . '/templates/layout.php';
}

function demarrer_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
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
    if (!isset($_COOKIE[session_name()])) {
        return null;
    }

    demarrer_session();
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}

// 303 : après un POST, le navigateur poursuit en GET, donc F5 ne renvoie pas le formulaire
function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin), true, 303);
    exit;
}

// Envoie le code HTTP, affiche la page d'erreur, puis arrête le traitement
function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}
