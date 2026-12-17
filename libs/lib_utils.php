<?php

function randomLettres(int $longueur = 10): string
{
    $lettres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $resultat = '';

    for ($i = 0; $i < $longueur; $i++) {
        $resultat .= $lettres[rand(0, strlen($lettres) - 1)];
    }

    return $resultat;
}