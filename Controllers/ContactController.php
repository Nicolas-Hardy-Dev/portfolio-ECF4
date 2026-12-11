<?php

namespace App\Controllers;

use App\Core\Validator;

class ContactController extends Controller
{
    // Affiche la page contact, et vérifie les champs du formulaire
    public function index()
    {
        // On initialise les variables message et erreur pour qu'elles existent toujours et éviter une erreur PHP
        $message = null;
        $erreur = null;
        // Tableau des valeurs de 'sujet' acceptées dans le select
        $selectTrue = ['stage', 'projet', 'question', 'autre'];

        // On vérifie que chaque champ est rempli, que le champ e-mail est au bon format et que le champ select correspond aux choix proposés
        if (Validator::validatePost($_POST, ['nom', 'prenom', 'email', 'sujet', 'message']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) && in_array($_POST['sujet'], $selectTrue)) {
            // Message de succès, affiché dans la vue si tout est correct
            $message = "Merci " . $this->paramPost['prenom'] . ", votre message a bien été envoyé !";
        } else {
            // Message d'erreur, affiché dans la vue en cas d'erreur (si le formulaire a déjà été soumis)
            $erreur = !empty($_POST) ? "Le formulaire n'a pas été correctement rempli" : "";
        }

        // On affiche la vue et on lui transmet les messages
        $this->render('contact/index', ['message' => $message, 'erreur' => $erreur]);
    }
}
