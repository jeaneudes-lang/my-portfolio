<?php
session_start();

use function PHPSTORM_META\type;

require_once('../Back-end/config.php');

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $type = $_POST['type_envoi'];
    if ($type == "pourseconnecter") {
        $Email = $_POST['Email'];
        $Motdepasse = $_POST['Motdepasse'];
        if (empty($Email) || empty($Motdepasse)) {
            echo "<script>alert('Veuillez entrer tous les champs !')</script>";
        }

        try {
            $stmt_conn = $pdo->prepare("SELECT Email_admin, Motdepasse_admin FROM admin WHERE Email_admin = ?");
            $stmt_conn->execute([$Email]);
            $admin = $stmt_conn->fetch();
            if ($Email == $admin['Email_admin'] && password_verify($Motdepasse, $admin['Motdepasse_admin'])) {
                $_SESSION['admin_connecte'] = $admin['Email_admin'];
                echo "Bienvenue Jean !";
                header("Location: admin.php");
            } else {
                echo "<script>alert('Mot de passe ou Email incorrecte')</script>";
            }
        } catch (PDOException $e) {
            echo "<script>alert('Erreur de connexion')</script>";
        }
    } else {
        $nom = $_POST['nom'];
        $email = $_POST['email'];
        $titremessages = $_POST['titremessages'];
        $contenue = $_POST['contenue'];
        $number = 1;
        try {
            $stmt = $pdo->prepare("SELECT Id_visiteur FROM visiteur WHERE Email_visiteur = :email");
            $stmt->execute([
                ':email' => $email
            ]);
            $visiteur = $stmt->fetch();
            if ($visiteur) {
                $id_visiteur = $visiteur['Id_visiteur'];
            } else {
                $stmtuser = $pdo->prepare("INSERT INTO visiteur(Nom_visiteur, Email_visiteur, Id_Admin) VALUES(:nom, :email, :Id_Admin)");

                $stmtuser->execute([
                    ':nom' => $nom,
                    ':email' => $email,
                    ':Id_Admin' => $number
                ]);
                $id_visiteur = $pdo->lastInsertId();
            }
            $stmtMsg = $pdo->prepare("INSERT INTO messages(Titre_message, Contenu_message, Id_visiteur) VALUES(:titremessages, :contenue, :id_visiteur)");
            $stmtMsg->execute([
                ':titremessages' => $titremessages,
                ':contenue' => $contenue,
                ':id_visiteur' => $id_visiteur
            ]);
            echo "<script>alert('Votre message a bien ete envoyer')</script>";
        } catch (PDOException $e) {
            echo "<script>alert('Erreur : " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}
//  Pour afficher

try {
    $sql_info = "SELECT * FROM info_perso ORDER BY Id_info DESC LIMIT 1";
    $stmt_info = $pdo->prepare($sql_info);
    $stmt_info->execute();
    $info_personnelle = $stmt_info->fetch();

    $sql_comp = "SELECT * FROM competence ORDER BY Id_competence DESC LIMIT 1";
    $stmt_comp = $pdo->prepare($sql_comp);
    $stmt_comp->execute();
    $competences = $stmt_comp->fetch();

    $sql_real = "SELECT * FROM realisation ORDER BY Id_realisation DESC LIMIT 1";
    $stmt_real = $pdo->prepare($sql_real);
    $stmt_real->execute();
    $realisations = $stmt_real->fetch();
} catch (PDOException $e) {
    echo "Erreur lors du chargement des donnees : " . $e->getMessage();
}




?>






<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koffi Lahoban Jean-Eudes | Portfolio</title>
    <style>
        /* Configuration des couleurs et variables */
        :root {
            --primary-blue: #4d4dff;
            /* Bleu néon assorti à l'image */
            --bg-dark: #090909;
            --text-light: #f8f9fa;
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-dark);

            background-image: url(../img/18220884_v1016-b-09.jpg);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-light);
            line-height: 1.6;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            z-index: -1;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero-title {
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            font-weight: 900;
            text-transform: uppercase;
            background: linear-gradient(to right, #fff, var(--primary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #aaa;
            letter-spacing: 3px;
            margin-bottom: 35px;
        }

        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: var(--primary-blue);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            box-shadow: 0 0 20px rgba(77, 77, 255, 0.4);
            transition: 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(77, 77, 255, 0.6);
        }

        /* --- SECTIONS --- */
        section {
            padding: 100px 0;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 50px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .section-title::after {
            content: "";
            height: 1px;
            flex-grow: 1;
            background: linear-gradient(to right, var(--primary-blue), transparent);
        }

        /* --- PROFIL --- */
        .profile-card {
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            padding: 40px;
            border-radius: 25px;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            align-items: center;
        }

        .profile-text h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            font-size: 1.8rem;
        }

        /* --- SKILLS --- */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .skill-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            transition: 0.3s;
        }

        .skill-item:hover {
            border-color: var(--primary-blue);
            background: rgba(77, 77, 255, 0.08);
            transform: scale(1.02);
        }

        .skill-item strong {
            display: block;
            color: var(--primary-blue);
            margin-bottom: 8px;
            font-size: 1.1rem;
        }

        /* --- PROJETS --- */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            padding: 35px;
            border-radius: 20px;
            transition: 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-12px);
            border-color: var(--primary-blue);
        }

        .tag {
            font-size: 0.7rem;
            background: rgba(77, 77, 255, 0.2);
            color: var(--primary-blue);
            padding: 4px 12px;
            border-radius: 50px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 15px;
            display: inline-block;
        }

        .card h3 {
            margin-bottom: 15px;
        }

        footer {
            text-align: center;
            padding: 80px 0;
            color: #666;
            border-top: 1px solid var(--glass-border);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-card {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-title {
                font-size: 2.8rem;
            }
        }

        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
        }

        .contact-info div {
            margin-bottom: 25px;
        }

        .contact-info h4 {
            color: var(--primary-blue);
            margin-bottom: 5px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            padding: 12px;
            color: white;
            border-radius: 10px;
            margin-bottom: 15px;
            outline: none;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--primary-blue);
        }

        .btn-submit {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-submit:hover {
            box-shadow: 0 0 20px rgba(77, 77, 255, 0.5);

        }

        a {
            text-decoration: none;
            color: white;
        }

        /* page de connexion admin */
        .connection {
            background-color: #090909;
            color: #4d4dff;
            height: 150px;
            width: 300px;
            text-align: center;
            font-size: 30px;
            position: relative;
            left: 50%;
            transform: translate(-50%);
            display: none;
        }

        .conn {
            font-size: 20px;
            padding: 5px;
            border: 1px solid transparent;
        }
    </style>
</head>

<body>

    <header>
        <h1 class="hero-title">Koffi Lahoban J.E.</h1>
        <p class="hero-subtitle">Etudiant Génie Logiciel | Developpeur Web et Mobile</p>
        <a href="#projets" class="btn">Découvrir mes travaux</a>
    </header>

    <div class="container">

        <!-- SECTION : PROFIL -->
        <section id="profil">
            <h2 class="section-title">À propos de moi</h2>
            <!-- <div class="profile-card">
                <div
                    style="background: var(--glass-border); aspect-ratio: 1; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #444;">
                    <img style="height: 100%;width: 100%; border-radius: 20px;" src="../img/IMG_20260321_132759.png"
                        alt="my picture">
                </div>
                <div class="profile-text">
                    <h3>Koffi Lahoban Jean-Eudes</h3>
                    <p>Étudiant en Licence de Génie Logiciel à l'Université Internationale de Yamoussoukro (UIYA). Je
                        me passionne pour le développement d'applications performantes et l'administration des bases
                        de donnees.</p>
                    <p style="margin-top: 10px;">Mon objectif est de concevoir des solutions technologiques innovantes
                        tout en approfondissant mes compétences en programmation structurée et architecture logicielle.
                    </p>
                </div>
            </div> -->
            <?php if (!empty($info_personnelle)): ?>
                <div class="profile-card">
                    <div
                        style="background: var(--glass-border); aspect-ratio: 1; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #444;">
                        <img style="height: 100%;width: 100%; border-radius: 20px;" src="../img/IMG_20260321_132759.png"
                            alt="my picture">
                    </div>
                    <div class="profile-text">
                        <h3>
                            <?php echo htmlspecialchars($info_personnelle['Nom_info']) ?>
                        </h3>
                        <p>
                            <?php echo htmlspecialchars($info_personnelle['Desc_info']) ?>
                        </p>
                        <p style="margin-top: 10px;">Mon objectif est de concevoir des solutions technologiques innovantes
                            tout en approfondissant mes compétences en programmation structurée et architecture logicielle.
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- SECTION : COMPÉTENCES -->
        <section id="competences">
            <h2 class="section-title">Compétences Techniques</h2>
            <div class="skills-grid">
                <div class="skill-item">
                    <strong>Programmation</strong>
                    Langage C, Python, PHP, JavaScript (Node.JS), SQL(MySQL)
                </div>
                <div class="skill-item">
                    <strong>Technologies Web</strong>
                    HTML5, CSS3, JavaScript, SQL
                </div>
                <div class="skill-item">
                    <strong>Systèmes & Réseaux</strong>
                    Cisco Packet Tracer, VMware
                </div>
                <div class="skill-item">
                    <strong>Méthodologie</strong>
                    Modélisation MERISE
                </div>
                <?php if (!empty($competences)): ?>
                    <div class="skill-item">
                        <strong>
                            <?php echo htmlspecialchars($competences['Titre_competence']) ?>
                        </strong>
                        <?php echo htmlspecialchars($competences['Contenu_competence']) ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- SECTION : PROJETS -->
        <section id="projets">
            <h2 class="section-title">Réalisations</h2>
            <div class="projects-grid">
                <!-- Projet 1 -->
                <div class="card">
                    <span class="tag">Langage C</span>
                    <h3>Gestion Scolaire</h3>
                    <p>Développement d'un système complet d'administration scolaire utilisant la gestion dynamique de la
                        mémoire.</p>
                </div>
                <!-- Projet 2 -->
                <div class="card">
                    <span class="tag">Langage C</span>
                    <h3>Calculatrice Scientifique</h3>
                    <p>Programme d'analyse de fonctions mathématiques permettant de déterminer les variations et les
                        racines.</p>
                </div>
                <!-- Projet 3 -->
                <div class="card">
                    <span class="tag">Réseau</span>
                    <h3>Projet APP 1</h3>
                    <p>Étude et configuration d'infrastructures réseaux dans le cadre de projets collaboratifs
                        académiques.</p>
                </div>
                <!-- Projet 4 -->
                <div class="card">
                    <span class="tag">Developpement Web</span>
                    <h3>Projet APP 2</h3>
                    <p>Conception d'une application web de gestion de transactions bancaires avec structures de données
                        complexes avec des outils de
                        programmation(SQL, PHP, HTML5, CSS et JS).</p>
                </div>
                <!-- Projet n -->
                <?php if (!empty($realisations)): ?>
                    <div class="card">
                        <span class="tag">
                            <?php echo htmlspecialchars($realisations['Theme_realisation']) ?>
                        </span>
                        <h3>
                            <?php echo htmlspecialchars($realisations['Titre_realisation']) ?>
                        </h3>
                        <p>
                            <?php echo htmlspecialchars($realisations['Contenu_realisation']) ?>
                        </p>
                    </div>
                <?php endif; ?>

            </div>
        </section>

        <section id="contact">
            <h2 class="section-title">contact</h2>

            <!-- <div class="contact-wrapper">
                <div class="contact-info">
                    <div class="glass-card">
                        <h4>Localisation</h4>
                        <p>Yamoussoukro Cote d'Ivoire</p>
                    </div>
                    <div class="glass-card">
                        <h4>Email Professionnel</h4>
                        <a href="mailto:lahobanjeaneudes@gmail.com">lahobanjeaneudes@gmail.com</a>
                    </div>
                    <div class="glass-card">
                        <h4>Git Hub</h4>
                        <p>lahobanjeaneudes@gmail.com</p>
                    </div>
                    <div class="glass-card">
                        <h4>WhatsApp</h4>
                        <a href="https://wa.me/message/VXMW206XLRNGP1">Envoyer un message via WhatsApp</a>
                    </div>
                    <div class="glass-card">
                        <h4>Bloc-Jean Lahoban</h4>
                        <a href="">Voir mon bloc</a>
                    </div>
                </div>
                <div class="glass-card contact-form">
                    <form action="visiteur.php" method="POST">
                        <input type="text" name="nom" placeholder="Votre Nom" required>
                        <input type="email" name="email" placeholder="Votre Email" required>
                        <input type="text" name="titremessages" placeholder="Subject">
                        <textarea rows="5" name="contenue" placeholder="Votre Message" required></textarea>
                        <button type="submit" class="btn-submit">Envoyer le Message</button>
                    </form>
                </div>
            </div> -->
            <?php if (!empty($info_personnelle)): ?>
                <div class="contact-wrapper">
                    <div class="contact-info">
                        <div class="glass-card">
                            <h4>Localisation</h4>
                            <p>
                                <?php echo htmlspecialchars($info_personnelle['Localisation_info']) ?>
                            </p>
                        </div>
                        <div class="glass-card">
                            <h4>Email Professionnel</h4>
                            <a href="mailto:lahobanjeaneudes@gmail.com">
                                <?php echo htmlspecialchars($info_personnelle['EmailPro_info']) ?>
                            </a>
                        </div>
                        <div class="glass-card">
                            <h4>Git Hub</h4>
                            <p>
                                <?php echo htmlspecialchars($info_personnelle['Github_info']) ?>
                            </p>
                        </div>
                        <div class="glass-card">
                            <h4>WhatsApp</h4>
                            <a href="<?php echo htmlspecialchars($info_personnelle['Whatsapp_info']) ?>">Envoyer un message
                                via WhatsApp</a>
                        </div>
                        <div class="glass-card">
                            <h4>Bloc-Jean Lahoban</h4>
                            <a href="">Voir mon bloc</a>
                        </div>
                    </div>
                    <div class="glass-card contact-form">
                        <form action="visiteur.php" method="POST">
                            <input type="text" name="nom" placeholder="Votre Nom" required>
                            <input type="email" name="email" placeholder="Votre Email" required>
                            <input type="text" name="titremessages" placeholder="Subject">
                            <textarea rows="5" name="contenue" placeholder="Votre Message" required></textarea>
                            <input type="hidden" name="type_envoi" value="pourenvoyerunmessage">
                            <button type="submit" class="btn-submit">Envoyer le Message</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </section>

    </div>

    <footer>
        <p>&copy; 2026 - Portfolio de Koffi Lahoban Jean-Eudes. Tous droits réservés.</p>
        <button class="admin" style="font-size: 15px; padding: 5px; background-color: #090909; color: #4d4dff; border-radius: 5px;">Se
            connecter
            Admin</button>
    </footer>

    <div class="connection">
        <form action="visiteur.php" method="POST">
            <input name="Email" class="conn" type="email" placeholder="Entrez votre Email" require>
            <input name="Motdepasse" class="conn" type="password" placeholder="Entrez votre Mot de passe" require>
            <input type="hidden" name="type_envoi" value="pourseconnecter">
            <button type="submit">connecter</button>
        </form>
    </div>
    <script src="./script.js"></script>

</body>


</html>