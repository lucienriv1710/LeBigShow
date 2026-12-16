<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Database;
use PDO;

class CandidatController extends Controller
{
    public function create(): void
    {
        render('Candidat/formulaire', [
            'title' => 'Ajouter un candidat',
            'styles' => ['filtres.css', 'formulaire-candidat.css'],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?url=ajouterCandidat');
        }

        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephoneInput = $_POST['telephone'] ?? '';
        if (!is_string($telephoneInput)) {
            $_SESSION['candidat_erreur'] = 'Veuillez saisir un numéro de téléphone valide.';
            $this->redirect('?url=ajouterCandidat');
        }
        $telephone = trim($telephoneInput);
        $description = trim($_POST['description'] ?? '');
        $niveau = trim($_POST['niveau'] ?? '');
        $contrat = trim($_POST['contrat'] ?? '');
        $pole = trim($_POST['pole'] ?? '');
        $competences = $this->liste($_POST['competences'] ?? '');
        $logiciels = $this->liste($_POST['logiciels'] ?? '');
        $github = trim($_POST['github'] ?? '');
        $linkedin = trim($_POST['linkedin'] ?? '');
        $portfolio = trim($_POST['portfolio'] ?? '');

        foreach ([$github, $linkedin, $portfolio] as $lien) {
            if ($lien !== '' && !preg_match('/^https?:\/\/.+/i', $lien)) {
                $_SESSION['candidat_erreur'] = 'Les liens doivent commencer par https:// ou http://';
                $this->redirect('?url=ajouterCandidat');
            }
        }

        if ($telephone !== '' && !preg_match('/^\+?[0-9\s().-]{6,24}$/', $telephone)) {
            $_SESSION['candidat_erreur'] = 'Veuillez saisir un numéro de téléphone valide.';
            $this->redirect('?url=ajouterCandidat');
        }
        if ($telephone !== '' && ($_POST['telephone_public'] ?? '') !== '1') {
            $_SESSION['candidat_erreur'] = 'Le candidat doit accepter l’affichage public de son numéro.';
            $this->redirect('?url=ajouterCandidat');
        }

        if ($prenom === '' || $nom === '' || $email === '' || $description === ''
            || !in_array($niveau, ['B1', 'B2'], true)
            || !in_array($contrat, ['Stage', 'Alternance', 'Stage + Alternance'], true)
            || !in_array($pole, ['Market', 'Créa', 'Développement'], true)
            || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['candidat_erreur'] = 'Veuillez remplir tous les champs obligatoires.';
            $this->redirect('?url=ajouterCandidat');
        }

        $photo = $this->uploadPhoto();
        if ($photo === false) {
            $_SESSION['candidat_erreur'] = 'Photo invalide. Formats acceptés : JPG, PNG ou WEBP.';
            $this->redirect('?url=ajouterCandidat');
        }

        $pdo = Database::getInstance()->getConnexion();

        try {
            $specialite = $pdo->prepare('SELECT Id_Specialite FROM Specialite WHERE Titre_specialite = :pole LIMIT 1');
            $specialite->execute(['pole' => $pole === 'Créa' ? 'Design' : ($pole === 'Développement' ? 'Développement' : 'Marketing')]);
            $idSpecialite = $specialite->fetchColumn();

            $classe = $pdo->prepare('SELECT Id_Classe FROM Classe WHERE Intitule = :niveau LIMIT 1');
            $classe->execute(['niveau' => $niveau]);
            $idClasse = $classe->fetchColumn();

            $contratStmt = $pdo->prepare('SELECT Id_Contrat FROM Contrat WHERE Intitule = :contrat LIMIT 1');
            $contratStmt->execute(['contrat' => $contrat]);
            $idContrat = $contratStmt->fetchColumn();

            if (!$idSpecialite || !$idClasse || !$idContrat) {
                throw new \RuntimeException('Valeur de référence introuvable.');
            }

            $pdo->beginTransaction();

            $etudiant = $pdo->prepare(
                'INSERT INTO Etudiant (Nom, Prenom, Description, Email, Telephone, Id_Classe, Id_Specialite)
                 VALUES (:nom, :prenom, :description, :email, :telephone, :classe, :specialite)'
            );
            $etudiant->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'description' => $description,
                'email' => $email,
                'telephone' => $telephone !== '' ? $telephone : null,
                'classe' => $idClasse,
                'specialite' => $idSpecialite,
            ]);
            $idEtudiant = (int) $pdo->lastInsertId();

            $candidature = $pdo->prepare(
                'INSERT INTO Candidature
                    (Id_Etudiant, Id_Contrat, Headline, Competences, Logiciels, Photo, Portfolio_url, Github_url, Linkedin_url)
                 VALUES
                    (:etudiant, :contrat, :headline, :competences, :logiciels, :photo, :portfolio, :github, :linkedin)'
            );
            $candidature->execute([
                'etudiant' => $idEtudiant,
                'contrat' => $idContrat,
                'headline' => $description,
                'competences' => implode(',', $competences),
                'logiciels' => implode(',', $logiciels),
                'photo' => $photo,
                'portfolio' => $portfolio !== '' ? $portfolio : '#',
                'github' => $github,
                'linkedin' => $linkedin,
            ]);

            $pdo->commit();
        } catch (\PDOException | \RuntimeException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Unable to save candidate: ' . $exception->getMessage());
            $_SESSION['candidat_erreur'] = $exception instanceof \PDOException
                && $exception->getCode() === '23000'
                    ? 'Un candidat utilise déjà cette adresse e-mail.'
                    : 'Impossible d’ajouter le candidat : vérifiez la base de données et réessayez.';
            $this->redirect('?url=ajouterCandidat');
        }

        $_SESSION['candidat_success'] = $prenom . ' a été ajouté.';
        $this->redirect('?url=pageFiltre');
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?url=pageFiltre');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['candidat_erreur'] = 'Candidat introuvable.';
            $this->redirect('?url=pageFiltre');
        }

        $pdo = Database::getInstance()->getConnexion();

        try {
            $photoStmt = $pdo->prepare(
                'SELECT C.Photo
                 FROM Candidature C
                 INNER JOIN Etudiant E ON E.Id_Etudiant = C.Id_Etudiant
                 WHERE E.Id_Etudiant = :id
                 LIMIT 1'
            );
            $photoStmt->execute(['id' => $id]);
            $photo = $photoStmt->fetchColumn();

            $pdo->beginTransaction();

            $candidature = $pdo->prepare('DELETE FROM Candidature WHERE Id_Etudiant = :id');
            $candidature->execute(['id' => $id]);

            $etudiant = $pdo->prepare('DELETE FROM Etudiant WHERE Id_Etudiant = :id');
            $etudiant->execute(['id' => $id]);

            $pdo->commit();

            if (is_string($photo) && str_starts_with($photo, 'assets/uploads/')) {
                $chemin = __DIR__ . '/../../public/' . $photo;
                if (is_file($chemin)) {
                    unlink($chemin);
                }
            }

            $_SESSION['candidat_success'] = 'Candidat supprimé.';
        } catch (\PDOException | \RuntimeException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Unable to delete candidate: ' . $exception->getMessage());
            $_SESSION['candidat_erreur'] = 'Impossible de supprimer ce candidat.';
        }

        $this->redirect('?url=pageFiltre');
    }

    private function liste(string $texte): array
    {
        $liste = [];
        foreach (preg_split('/\r\n|\r|\n/', $texte) ?: [] as $ligne) {
            $ligne = trim($ligne);
            if ($ligne !== '') {
                $liste[] = $ligne;
            }
        }
        return array_values(array_unique($liste));
    }

    private function uploadPhoto(): string|false
    {
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $tailleMax = 5 * 1024 * 1024;
        if ($_FILES['photo']['size'] > $tailleMax) {
            return false;
        }

        $types = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $type = mime_content_type($_FILES['photo']['tmp_name']);
        if (!isset($types[$type])) {
            return false;
        }

        $dossier = __DIR__ . '/../../public/assets/uploads';
        if (!is_dir($dossier)) {
            mkdir($dossier, 0775, true);
        }

        $nom = 'candidat-' . bin2hex(random_bytes(8)) . '.' . $types[$type];
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dossier . '/' . $nom)) {
            return false;
        }

        return 'assets/uploads/' . $nom;
    }
}
