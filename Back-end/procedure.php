<?php

require_once('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $type = $_POST['typemodification'];

    try {
        if ($type == "Ajouter_Competences") {
            $title_comp = $_POST['title_comp'];
            $content_comp = $_POST['content _comp'];

            $stmt = $pdo->prepare("CALL Ajouter_Competences(?, ?)");
            $stmt->execute([
                $title_comp,
                $content_comp
            ]);
        } elseif ($type == "Supprimer_Competences") {
            $number_comp = $_POST['number_comp'];
            $stmt = $pdo->prepare("CALL Supprimer_Competences(?)");
            $stmt->execute([$number_comp]);
        } elseif ($type == "Ajouter_Realisations") {
            $theme_real = $_POST['theme_real'];
            $title_real = $_POST['title_real'];
            $contenu_real = $_POST['contenu_real'];

            $stmt = $pdo->prepare("CALL Ajouter_Realisation(?, ?, ?)");
            $stmt->execute([
                $theme_real,
                $title_real,
                $contenu_real
            ]);
        } elseif ($type == "Supprimer_Realisations") {
            $number_real = $_POST['number_real'];
            $stmt = $pdo->prepare("CALL Supprimer_Realisation(?)");
            $stmt->execute([$number_real]);
        } elseif ($type == "Ajouter_Information_Personnelle") {
            $name_info = $_POST['name_info'];
            $position_info = $_POST['position_info'];
            $mail_info = $_POST['mail_info'];
            $github_info = $_POST['github_info'];
            $WhatsApp_info = $_POST['WhatsApp_info'];
            $contenu_info = $_POST['contenu_info'];

            $stmt = $pdo->prepare("CALL Ajouter_Information_Personnelle(?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $name_info,
                $contenu_info,
                $position_info,
                $mail_info,
                $github_info,
                $WhatsApp_info,

            ]);
        } elseif ($type == "Supprimer_Information_Personnelle") {
            $number_info = $_POST['number_info'];
            $stmt = $pdo->prepare("CALL Supprimer_Information_Personnelle(?)");
            $stmt->execute([$number_info]);
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
