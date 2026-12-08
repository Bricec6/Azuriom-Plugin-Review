<?php

return [
    'title' => 'Avis',
    'section' => [
        'title' => 'Avis',
    ],
    'posted' => 'Publié le :date',
    'anonymous' => 'Anonyme',
    'average' => '{0} Aucune note|{1} :count note|[2,*] :count notes',
    'imported' => [
        'via' => 'via :source',
    ],
    'form' => [
        'title' => 'Ajouter un avis',
        'title_field' => 'Titre',
        'rating' => 'Note',
        'content' => 'Votre avis',
        'add_review' => 'Soumettre un avis'
    ],
    'guest' => 'Vous devez être connecté pour ajouter un avis.',
    'delete' => [
        'title' => "Supprimer l'avis",
        'confirm' => 'Êtes-vous sûr de vouloir supprimer cet avis ?'
    ],
    'validation' => [
        'max-reviews' => "Vous ne pouvez ajouter qu'un maximum de :count avis.",
        'cooldown' => "Vous devez attendre le :date avant de publier un nouvel avis.",
    ]
];
