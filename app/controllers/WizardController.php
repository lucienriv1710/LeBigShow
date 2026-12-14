<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Database;
use PDO;
use RuntimeException;

class WizardController extends Controller
{
    private array $steps = [
        1 => [
            'title' => ['De quoi avez-vous', 'besoin ?'],
            'fields' => [
                'besoin' => [
                    'layout' => 'stack',
                    'options' => [
                        'visuels' => ['Des visuels', 'Identité, print, contenus'],
                        'web' => ['Un site web', 'Vitrine, refonte, outil'],
                        'reseaux' => ['Réseaux & campagnes', 'Contenus et publicité'],
                        'global' => ['Un projet global', 'Un peu de tout ça'],
                    ],
                ],
            ],
        ],
        2 => [
            'title' => ['Quel format', 'vous convient ?'],
            'fields' => [
                'contrat' => [
                    'layout' => 'list',
                    'options' => [
                        'stage' => ['Stage', 'Une mission ponctuelle'],
                        'alternance' => ['Alternance', 'Un renfort sur la durée'],
                        'sans_preference' => ['Je ne sais pas', 'La Manu vous conseille'],
                    ],
                ],
            ],
        ],
        3 => [
            'title' => ['Quel niveau', "d'autonomie ?"],
            'fields' => [
                'classe' => [
                    'layout' => 'list',
                    'options' => [
                        'b1' => ['B1', 'Apprend à vos côtés, avec un accompagnement régulier'],
                        'b2' => ['B2', 'Avance en autonomie sur un projet'],
                    ],
                ],
            ],
        ],
    ];

    public function index(): void
    {
        $total = count($this->steps);
        $step = max(1, min($total + 1, (int) ($_SESSION['wizard_step'] ?? 1)));
        $data = is_array($_SESSION['wizard_data'] ?? null) ? $_SESSION['wizard_data'] : [];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['reset'])) {
                unset($_SESSION['wizard_step'], $_SESSION['wizard_data'], $_SESSION['wizard_saved']);
                header('Location: ?url=wizard');
                exit;
            }

            if (isset($_POST['prev'])) {
                $step = max(1, $step - 1);
            } elseif ($step <= $total) {
                foreach ($this->steps[$step]['fields'] as $name => $field) {
                    $value = $_POST[$name] ?? null;
                    if (!is_string($value) || !array_key_exists($value, $field['options'])) {
                        $errors[$name] = 'Choisis une option';
                        continue;
                    }
                    $data[$name] = $value;
                }

                if ($errors === []) {
                    $_SESSION['wizard_data'] = $data;
                    $nextStep = $step + 1;
                    if ($nextStep > $total && empty($_SESSION['wizard_saved'])) {
                        $this->saveAnswers($data);
                        $_SESSION['wizard_saved'] = true;
                    }
                    $step = $nextStep;
                }
            }

            $_SESSION['wizard_step'] = $step;
            $_SESSION['wizard_data'] = $data;
        }

        \render('Wizzard/Wizard', [
            'title' => 'Wizard',
            'styles' => ['wizard.css'],
            'steps' => $this->steps,
            'total' => $total,
            'step' => $step,
            'data' => $data,
            'errors' => $errors,
            'done' => $step > $total,
        ]);
    }

    private function saveAnswers(array $answers): void
    {
        $specialites = [
            'visuels' => 'Design',
            'web' => 'Développement',
            'reseaux' => 'Marketing',
            'global' => 'Global',
        ];
        $classes = [
            'b1' => 'B1',
            'b2' => 'B2',
        ];
        $contrats = [
            'stage' => 'Stage',
            'alternance' => 'Alternance',
        ];

        $pdo = Database::getInstance()->getConnexion();
        $specialiteId = $this->lookupId($pdo, 'Specialite', 'Titre_specialite', $specialites[$answers['besoin']]);
        $classeId = $this->lookupId($pdo, 'Classe', 'Intitule', $classes[$answers['classe']]);
        $contratId = isset($contrats[$answers['contrat']])
            ? $this->lookupId($pdo, 'Contrat', 'Intitule', $contrats[$answers['contrat']])
            : null;

        $statement = $pdo->prepare(
            'INSERT INTO Demande (Id_Contrat, Id_Classe, Id_Specialite)
             VALUES (:contrat, :classe, :specialite)'
        );
        $statement->execute([
            'contrat' => $contratId,
            'classe' => $classeId,
            'specialite' => $specialiteId,
        ]);
    }

    private function lookupId(PDO $pdo, string $table, string $column, string $value): int
    {
        $statement = $pdo->prepare("SELECT Id_{$table} FROM {$table} WHERE {$column} = :value LIMIT 1");
        $statement->execute(['value' => $value]);
        $id = $statement->fetchColumn();

        if ($id === false) {
            throw new RuntimeException("Valeur de référence introuvable pour {$table} : {$value}");
        }

        return (int) $id;
    }
}
