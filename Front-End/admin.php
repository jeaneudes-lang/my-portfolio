<?php
session_start();

if (!isset($_SESSION['admin_connecte'])) {
    header("Location: visiteur.php");
}
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once('../Back-end/config.php');

try {
    $sql = "SELECT m.Id_message, m.Titre_message, m.Contenu_message, m.Id_visiteur, v.Nom_visiteur, v.Email_visiteur FROM messages m INNER JOIN visiteur v ON m.Id_visiteur = v. Id_visiteur ORDER BY m. Id_message DESC";
    $stmtaff = $pdo->prepare($sql);
    $stmtaff->execute();

    $messages = $stmtaff->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur SQL :" . $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panneau d'Administration - Portfolio</title>
    <link rel="stylesheet" href="./admin.css">
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-logo">
            <span>⚡</span> AdminPanel
        </div>

        <div class="sidebar-profile">
            <div class="profile-avatar">K</div>
            <div class="profile-name">Koffi Lahoban J.E</div>
            <div class="profile-role">Développeur Admin</div>
        </div>

        <ul class="sidebar-menu">
            <li class="active"><a href="#competences">📊 Compétences</a></li>
            <li><a href="#realisations">📁 Réalisations</a></li>
            <li><a href="#infos">👤 Infos Personnelles</a></li>
            <li><a href="#messages">✉️ Messages Reçus</a></li>
        </ul>
    </div>

    <div class="main-content">

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-label">Compétences</div>
                <div class="stat-value">6</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Projets Réalisés</div>
                <div class="stat-value">4</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Messages Visiteurs</div>
                <div class="stat-value"></div>
            </div>
        </div>

        <div id="competences" class="dashboard-vertical-wrapper">
            <div class="dashboard-content-header">
                <h2>Gestion des Compétences</h2>
            </div>

            <div class="action-row-box">
                <h3><span class="badge badge-add">Procédure</span> Ajouter_Competences</h3>
                <form action="../Back-end/procedure.php" method="POST">
                    <div class="form-group">
                        <label>Titre de la compétence (Max 20 caractères - VARCHAR(20))</label>
                        <input name="title_comp" type="text" class="form-input" maxlength="20"
                            placeholder="Ex: MySQL / PHP" required>
                    </div>
                    <div class="form-group">
                        <label>Contenu / Description (Max 500 caractères - VARCHAR(500))</label>
                        <textarea name="content_comp" class="form-input" rows="3" maxlength="500"
                            placeholder="Détaillez les aspects techniques maîtrisés..." required></textarea>
                    </div>
                    <input type="hidden" name="typemodification" value="Ajouter_Competences">
                    <button type="submit" class="btn-dashboard btn-dashboard-success">Exécuter l'ajout</button>
                </form>
            </div>

            <div class="action-row-box">
                <h3><span class="badge badge-del">Procédure</span> Supprimer_Competences</h3>
                <form action="../Back-end/procedure.php" method="POST">
                    <div class="form-group">
                        <label>Identifiant de la compétence à détruire (Id_competence)</label>
                        <input name="number_comp" type="number" class="form-input field-id" placeholder="Entrez l'ID"
                            required>
                    </div>
                    <input type="hidden" name="typemodification" value="Supprimer_Competences">
                    <button type="submit" class="btn-dashboard btn-dashboard-danger">Confirmer la suppression</button>
                </form>
            </div>
        </div>

        <div id="realisations" class="dashboard-vertical-wrapper">
            <div class="dashboard-content-header">
                <h2>Gestion des Réalisations</h2>
            </div>

            <div class="action-row-box">
                <h3><span class="badge badge-add">Procédure</span> Ajouter_Realisation</h3>
                <form action="../Back-end/procedure.php" method="POST">
                    <div class="form-grid-2col">
                        <div class="form-group">
                            <label>Thème (Max 20 caractères - VARCHAR(20))</label>
                            <input name="theme_real" type="text" class="form-input" maxlength="20"
                                placeholder="Ex: Informatique" required>
                        </div>
                        <div class="form-group">
                            <label>Titre (Max 20 caractères - VARCHAR(20))</label>
                            <input name="title_real" type="text" class="form-input" maxlength="20" placeholder="Ex: Calculatrice Scientifique C" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Contenu / Détails du projet (Max 500 caractères - VARCHAR(500))</label>
                        <textarea name="contenu_real" class="form-input" rows="3" maxlength="500"
                            placeholder="Objectifs et outils utilisés lors du projet..." required></textarea>
                    </div>
                    <input type="hidden" name="typemodification" value="Ajouter_Realisations">
                    <button type="submit" class="btn-dashboard btn-dashboard-success">Exécuter l'ajout</button>
                </form>
            </div>

            <div class="action-row-box">
                <h3><span class="badge badge-del">Procédure</span> Supprimer_Realisation</h3>
                <form action="../Back-end/procedure.php" method="POST">
                    <div class="form-group">
                        <label>Identifiant de la réalisation à détruire (Id_realisation)</label>
                        <input name="number_real" type="number" class="form-input field-id" placeholder="Entrez l'ID"
                            required>
                    </div>
                    <input type="hidden" name="typemodification" value="Supprimer_Realisations">
                    <button type="submit" class="btn-dashboard btn-dashboard-danger">Confirmer la suppression</button>
                </form>
            </div>
        </div>

        <div id="infos" class="dashboard-vertical-wrapper">
            <div class="dashboard-content-header">
                <h2>Informations Personnelles</h2>
            </div>

            <div class="action-row-box">
                <h3><span class="badge badge-add">Procédure</span> Ajouter_Information_Personnelle</h3>
                <form action="../Back-end/procedure.php" method="POST">
                    <div class="form-grid-2col">
                        <div class="form-group">
                            <label>Nom Complet (Max 50 caractères)</label>
                            <input name="name_info" type="text" class="form-input" maxlength="50"
                                placeholder="Koffi Lahoban Jean-Eudes" required>
                        </div>
                        <div class="form-group">
                            <label>Localisation (Max 100 caractères)</label>
                            <input name="position_info" type="text" class="form-input" maxlength="100"
                                placeholder="Yamoussoukro, Côte d'Ivoire" required>
                        </div>
                        <div class="form-group">
                            <label>Email Professionnel (Max 100 caractères)</label>
                            <input name="mail_info" type="email" class="form-input" maxlength="100"
                                placeholder="lahoban2007@gmail.com" required>
                        </div>
                        <div class="form-group">
                            <label>Lien GitHub (Max 100 caractères)</label>
                            <input name="github_info" type="url" class="form-input" maxlength="100"
                                placeholder="https://github.com/..." required>
                        </div>
                        <div class="form-group full-width">
                            <label>Contact WhatsApp (Max 100 caractères)</label>
                            <input name="WhatsApp_info" type="url" class="form-input" maxlength="100"
                                placeholder="+225 ..." required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description du profil / Biographie (Max 1000 caractères)</label>
                        <textarea name="contenu_info" class="form-input" rows="4" maxlength="1000"
                            placeholder="Présentation générale de ton profil ingénieur logiciel..." required></textarea>
                    </div>
                    <input type="hidden" name="typemodification" value="Ajouter_Information_Personnelle">
                    <button type="submit" class="btn-dashboard btn-dashboard-success">Enregistrer les données</button>
                </form>
            </div>

            <div class="action-row-box">
                <h3><span class="badge badge-del">Procédure</span> Supprimer_Information_Personnelle</h3>
                <form action="../Back-end/procedure.php" method="POST">
                    <div class="form-group">
                        <label>Identifiant de l'information à détruire (Id_info)</label>
                        <input name="number_info" type="number" class="form-input field-id" placeholder="Entrez l'ID"
                            required>
                    </div>
                    <input type="hidden" name="typemodification" value="Supprimer_Information_Personnelle">
                    <button type="submit" class="btn-dashboard btn-dashboard-danger">Confirmer la suppression</button>
                </form>
            </div>
        </div>

        <div id="messages" class="dashboard-vertical-wrapper">
            <div class="dashboard-content-header">
                <h2>Boîte de Réception (Messages Visiteurs)</h2>
            </div>

            <div class="messages-list">
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message-item-card">

                            <div class="message-item-header">
                                <div class="visitor-info">
                                    <h4><?php echo htmlspecialchars($msg['Nom_visiteur']); ?> </h4>
                                    <div class="visitor-email"><?php echo htmlspecialchars($msg['Email_visiteur']); ?> </div>
                                </div>
                                <div class="message-meta">
                                    <span class="message-id-tag">MSG_ID:<?php echo htmlspecialchars($msg['Id_visiteur']); ?> </span>
                                </div>
                            </div>
                            <div class="message-item-body">
                                <div class="message-subject">Sujet:<?php echo htmlspecialchars($msg['Titre_message']); ?></div>
                                <p class="message-text">
                                    <?php echo htmlspecialchars($msg['Contenu_message']); ?>
                                </p>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="message-item-card">
                        <p class="message-text"> Aucun message recu</p>
                    </div>
                <?php endif; ?>


                <!-- <div class="message-item-card">
                    <div class="message-item-header">
                        <div class="visitor-info">
                            <h4>Sadé</h4>
                            <div class="visitor-email">sade@example.com</div>
                        </div>
                        <div class="message-meta">
                            <span class="message-id-tag">MSG_ID: 11</span>
                        </div>
                    </div>
                    <div class="message-item-body">
                        <div class="message-subject">Sujet: Poésie & Code</div>
                        <p class="message-text">
                            Ton site web est magnifique, le design sombre avec la lueur bleue rappelle la profondeur
                            d'un ciel étoilé. Félicitations pour ton travail !
                        </p>
                    </div>
                </div> -->

            </div>
        </div>

    </div>


</body>

</html>