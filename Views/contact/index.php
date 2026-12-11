<?php
// Titre de l'onglet, récupéré et affiché dans base.php
$title = "Mon portfolio - Contact";
?>

<h1 class="my-4 text-center">Me contacter</h1>

<!-- Introduction -->
<p class="lead">
    Une question, un projet ou une proposition de stage ? N'hésitez pas à m'écrire, je vous répondrai rapidement !
</p>

<div class="row my-4">

    <!-- Colonne gauche : coordonnées -->
    <div class="col-md-5 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title h4 mb-3">Mes coordonnées</h2>

                <!-- Liste des informations de contact -->
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-user me-2"></i>Nicolas Hardy
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        <a href="mailto:nicolas.hardy.dev@outlook.fr">nicolas.hardy.dev@outlook.fr</a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>Juvignac, 34990
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-graduation-cap me-2"></i>En formation Développeur Web et Web Mobile au CEFii
                    </li>
                </ul>

                <!-- Liens vers les réseaux
                rel="noopener noreferrer" : sécurité, la page ouverte n'a pas accès à la nôtre) -->
                <h3 class="h5 mt-4">Retrouvez-moi sur</h3>
                <a href="https://github.com/Nicolas-Hardy-Dev" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark me-2 mb-2">
                    <i class="fab fa-github me-1"></i>GitHub
                </a>
                <a href="À COMPLÉTER (URL LinkedIn)" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary mb-2">
                    <i class="fab fa-linkedin me-1"></i>LinkedIn
                </a>
            </div>
        </div>
    </div>

    <!-- Colonne droite : formulaire de contact -->
    <div class="col-md-7 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title h4 mb-3">Formulaire de contact</h2>

                <?php if (!empty($message)) : ?>
                    <div class="alert alert-success" role="alert"><?= $message ?></div>
                <?php elseif (!empty($erreur)) : ?>
                    <div class="alert alert-warning" role="alert"><?= $erreur ?></div>
                <?php endif; ?>


                <form action="#" method="POST">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom :</label>
                        <input type="text" class="form-control" id="nom" name="nom">
                    </div>
                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom :</label>
                        <input type="text" class="form-control" id="prenom" name="prenom">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email :</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                    <div class="mb-3">

                        <div class="mb-3">
                            <label for="sujet" class="form-label">Sujet :</label>
                            <!-- Liste de sujets prédéfinis : les "value" seront contrôlées côté PHP -->
                            <select class="form-select" id="sujet" name="sujet">
                                <option value="">-- Choisissez un sujet --</option>
                                <option value="stage">Proposition de stage</option>
                                <option value="projet">Projet / collaboration</option>
                                <option value="question">Question</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message :</label>
                        <textarea class="form-control" id="message" name="message" rows="5"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary w-50">Envoyer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

</div>