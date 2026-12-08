<?php

return [
    'title' => 'Reviews',
    'section' => [
        'title' => 'Reviews',
    ],
    'posted' => 'Post at :date',
    'anonymous' => 'Anonymous',
    'average' => '{0} No rating yet|{1} :count rating|[2,*] :count ratings',
    'imported' => [
        'via' => 'via :source',
    ],
    'form' => [
        'title' => 'Add a review',
        'title_field' => 'Title',
        'rating' => 'Rating',
        'content' => 'Your review',
        'add_review' => 'Add a review'
    ],
    'guest' => 'You must be logged in to add a review.',
    'delete' => [
        'title' => 'Delete review',
        'confirm' => 'Are you sure you want to delete this review?'
    ],
    'validation' => [
        'max-reviews' => '{1} You can only add a maximum of :count review.|[2,*] You can only add a maximum of :count reviews.',
        'cooldown' => 'You must wait until :date before posting a new review.',
    ]
];
