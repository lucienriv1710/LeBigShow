<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Database;

class CvthequeController extends Controller
{
    public function index(): void
    {
        $pdo = Database::getInstance()->getConnexion();
        $sql = 'SELECT
                    E.Id_Etudiant,
                    E.Prenom,
                    E.Nom,
                    E.Email,
                    E.Description,
                    CL.Intitule AS Niveau,
                    S.Titre_specialite AS Specialite,
                    C.Headline,
                    C.Competences,
                    C.Logiciels,
                    C.Photo,
                    C.Portfolio_url,
                    C.Github_url,
                    C.Linkedin_url,
                    CO.Intitule AS Contrat
                FROM Etudiant E
                INNER JOIN Classe CL ON CL.Id_Classe = E.Id_Classe
                INNER JOIN Specialite S ON S.Id_Specialite = E.Id_Specialite
                LEFT JOIN Candidature C ON C.Id_Etudiant = E.Id_Etudiant
                LEFT JOIN Contrat CO ON CO.Id_Contrat = C.Id_Contrat
                ORDER BY E.Prenom, E.Nom';

        $students = $pdo->query($sql)->fetchAll();
        $cvRows = $pdo->query(
            'SELECT Id_Etudiant, Lien_pdf FROM CV ORDER BY Id_CV'
        )->fetchAll();
        $cvLinks = [];

        foreach ($cvRows as $cvRow) {
            $cvLinks[(int) $cvRow['Id_Etudiant']][] = $cvRow['Lien_pdf'];
        }

        foreach ($students as &$student) {
            $student['competences'] = $this->splitList($student['Competences'] ?? '');
            $student['logiciels'] = $this->splitList($student['Logiciels'] ?? '');
            $student['cvLinks'] = $cvLinks[(int) $student['Id_Etudiant']] ?? [];
            $student['links'] = [];

            foreach ([
                'Portfolio' => $student['Portfolio_url'],
                'GitHub' => $student['Github_url'],
                'LinkedIn' => $student['Linkedin_url'],
            ] as $label => $url) {
                if ($this->isWebUrl($url)) {
                    $student['links'][$label] = $url;
                }
            }
        }
        unset($student);

        render('Cvtheque/index', [
            'title' => 'CVthèque',
            'styles' => ['cvtheque.css'],
            'showFooter' => false,
            'students' => $students,
        ]);
    }

    private function splitList(?string $items): array
    {
        if ($items === null || trim($items) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $items))));
    }

    private function isWebUrl(?string $url): bool
    {
        if ($url === null || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    }
}
