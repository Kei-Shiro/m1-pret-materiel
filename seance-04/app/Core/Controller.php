<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    // Exécute une vue avec ses données, puis place son HTML dans la mise en page
    protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        // EXTR_SKIP : une donnée ne peut pas remplacer $gabarit, $donnees ou $titre
        extract($donnees, EXTR_SKIP);

        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();

        $chemin = $this->requete->chemin();
        $confirmation = $this->lireMessage();
        require RACINE . '/app/Views/layout.php';
    }

    // 303 : après un POST, le navigateur poursuit en GET, donc F5 ne renvoie pas le formulaire
    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin), true, 303);
        exit;
    }

    // Publique, car le routeur l'appelle aussi pour les erreurs 404 et 405
    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }

    // Garde un message en session, pour la page affichée après la redirection
    protected function annoncer(string $message): void
    {
        $this->demarrerSession();
        $_SESSION['message'] = $message;
    }

    // Renvoie le message en attente et l'efface : il ne s'affiche qu'une fois
    private function lireMessage(): ?string
    {
        // Sans cookie de session, aucun message n'attend : inutile d'ouvrir une session
        if (!isset($_COOKIE[session_name()])) {
            return null;
        }

        $this->demarrerSession();
        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        return $message;
    }

    private function demarrerSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
        }
    }
}
