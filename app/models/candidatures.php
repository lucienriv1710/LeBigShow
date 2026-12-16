<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

use App\Models\Database;

header('Content-Type: application/json; charset=utf-8');

$category = $_GET['category'] ?? 'all';
$contract = $_GET['contract'] ?? '';
$level = $_GET['level'] ?? '';

try {
    $sql = 'SELECT
                E.Id_Etudiant,
                E.Prenom,
                E.Nom,
                E.Email,
                E.Telephone,
                E.Description,
                C.Headline,
                C.Competences,
                C.Logiciels,
                C.Photo,
                C.Portfolio_url,
                C.Github_url,
                C.Linkedin_url,
                CO.Intitule AS Contract,
                CL.Intitule AS Level,
                S.Titre_specialite AS Category
            FROM Candidature C
            INNER JOIN Etudiant E ON E.Id_Etudiant = C.Id_Etudiant
            INNER JOIN Contrat CO ON CO.Id_Contrat = C.Id_Contrat
            INNER JOIN Classe CL ON CL.Id_Classe = E.Id_Classe
            INNER JOIN Specialite S ON S.Id_Specialite = E.Id_Specialite';

    $pdo = Database::getInstance()->getConnexion();
    $rows = $pdo->query($sql)->fetchAll();
    $candidates = [];

    foreach ($rows as $row) {
        $categoryKey = 'dev';
        if ($row['Category'] === 'Design') {
            $categoryKey = 'crea';
        } elseif ($row['Category'] === 'Marketing') {
            $categoryKey = 'market';
        }

        $ok = true;
        if ($category !== 'all' && $category !== $categoryKey) {
            $ok = false;
        }
        if ($contract !== '' && $row['Contract'] !== $contract) {
            $ok = false;
        }
        if ($level !== '' && $row['Level'] !== $level) {
            $ok = false;
        }

        if ($ok) {
            $candidates[] = [
                'id' => $row['Id_Etudiant'],
                'name' => trim($row['Prenom'] . ' ' . $row['Nom']) ?: 'Candidat anonyme',
                'email' => $row['Email'],
                'phone' => $row['Telephone'] ?? '',
                'category' => $categoryKey,
                'contract' => $row['Contract'],
                'level' => $row['Level'],
                'headline' => $row['Headline'],
                'skills' => explode(',', $row['Competences']),
                'tools' => $row['Logiciels'] ? explode(',', $row['Logiciels']) : [],
                'photo' => $row['Photo'],
                'description' => $row['Description'] ?? $row['Headline'],
                'portfolio' => $row['Portfolio_url'],
                'github' => $row['Github_url'],
                'linkedin' => $row['Linkedin_url']
            ];
        }
    }

    echo json_encode($candidates, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur de base de données']);
}