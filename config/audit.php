<?php

// Shared data contract: use these exact category keys in audit_scores.category.
return [
    'criteria' => [
        'ui_ux' => [
            'label' => 'User-Friendliness & Usability (UI/UX)',
            'items' => [
                'Intuitive Navigation & Menu Structure',
                'Readability, Typography & Visual Clarity',
                'Ease of Access to Key Student/Public Info (Admissions, Faculties, Contact)',
            ],
        ],
        'mobile' => [
            'label' => 'Mobile Support & Responsiveness',
            'items' => [
                'Mobile Viewport & Layout Adaptation',
                'Touch-Friendly Buttons, Menus & Forms',
                'Mobile Page Stability (No horizontal overflow or broken elements)',
            ],
        ],
        'security' => [
            'label' => 'Security & Trust',
            'items' => [
                'HTTPS / SSL Implementation',
                'Visible Privacy Policy & PDPA / Security Notice',
                'Safe External Links & No Mixed-Content Warnings',
            ],
        ],
        'performance' => [
            'label' => 'Performance & Accessibility',
            'items' => [
                'Page Loading Speed (Desktop & Mobile)',
                'Image Optimization & Alt-Text Availability',
                'Bilingual Support (Bahasa Melayu & English language switcher)',
            ],
        ],
        'content' => [
            'label' => 'Content Quality & Functionality',
            'items' => [
                'Up-to-Date Academic, News & Announcement Content',
                'Working Internal Search Bar & Interactive Forms',
                'Zero Broken Links (No 404 errors on main pages)',
            ],
        ],
    ],
    'scale' => [
        1 => 'Very Poor',
        2 => 'Poor',
        3 => 'Average',
        4 => 'Good',
        5 => 'Excellent',
    ],
    'clusters' => ['Research', 'Comprehensive', 'Focused'],
];
