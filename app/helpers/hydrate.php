<?php

function hydrate(string $class, array $ligne): object
{
    $objet = new $class();

    foreach ($ligne as $colonne => $val) {
        $setter = 'set' . str_replace('_', '', ucfirst($colonne));

        if (method_exists($objet, $setter)) {
            $objet->$setter($val);
        }
    }

    return $objet;
}