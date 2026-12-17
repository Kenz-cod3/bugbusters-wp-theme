<?php

/**
 * Template Name: Portfolio - John
 * Description: Portfolio page of John Micheal Jaranilla. Edit the details below to update the page.
 *
 * The page is created automatically (slug "john"). If you ever make it by hand:
 * Pages > Add New > title it "John Micheal Jaranilla" > Template: "Portfolio - John".
 */

$bb_member = array(
    'name'      => 'John Micheal Jaranilla',
    'role'      => 'Analyst',
    'initials'  => 'JM',
    'img'       => 'member-01.png',   // light mode photo
    'img_dark'  => 'member-01glass.png',        // dark mode photo
    'img_hover'      => 'member-01hover.png',   // light mode hover photo 
    'img_hover_dark' => 'member-01hoverD.png',  // dark mode hover photo
    'desc'      => 'Studies requirements and data to make sure every solution solves the right problem.',
    'bio'       => '',                     // <- write a longer "About me" here (empty = uses 'desc')
    'areas'     => array('Backend & Database', 'UI/UX Design'),
    'tags'      => array('PHP', 'Node.js', 'Python', 'MySQL', 'draw.io', 'Figma', 'Wireframing', 'Prototyping'),
    'contributions' => array(
        array(
            'title' => 'Requirements Gathering',
            'desc'  => 'Collects and organizes what each system needs to do, turning client and team input into clear requirements.',
        ),
        array(
            'title' => 'System & Process Analysis',
            'desc'  => 'Maps workflows, data flow, and system logic so the team builds features around real user needs.',
        ),
        array(
            'title' => 'Data Validation & Testing',
            'desc'  => 'Checks data accuracy, validates outputs, and helps prepare test cases to catch issues early.',
        ),
        array(
            'title' => 'Research & Recommendations',
            'desc'  => 'Compares tools, approaches, and best practices, then recommends the best option for each project.',
        ),
    ),
    'projects'  => bugbusters_featured_projects(),
    'profile'   => '#',                    // <- Facebook / LinkedIn / GitHub link ('#' = hidden)
    'portfolio' => '',                     // <- optional link to a full portfolio website
    'cv_page'   => 'john-cv',              // on-site CV page (created automatically)
);

require get_theme_file_path('/teamprofile/portfolio-layout.php');