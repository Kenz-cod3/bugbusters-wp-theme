<?php

/**
 * Template Name: Portfolio - Justin
 * Description: Portfolio page of Justin Harvey Jaraula. Edit the details below to update the page.
 *
 * The page is created automatically (slug "justin"). If you ever make it by hand:
 * Pages > Add New > title it "Justin Harvey Jaraula" > Template: "Portfolio - Justin".
 */

$bb_member = array(
    'name'      => 'Justin Harvey Jaraula',
    'role'      => 'Technical Writer',
    'location'  => 'Zone 4 Poblacion, Alubijid, Misamis Oriental',
    'initials'  => 'JH',
    'img'       => 'member-04.jpg',
    'img_dark'  => 'member-04glass.jpg',                 // photo in images/ (or images/team/)
    'desc'      => 'Turns complex ideas into clear documentation, reports, and user guides for the team.',
    'bio'       => 'Justin Harvey Jaraula is the Technical Writer of BugBusters and an Information Technology student at Opol Community College. He turns complex systems into clear documentation, user guides, reports, and research papers. He also creates flowcharts, diagrams, and visuals that help explain how each project works.',
    'objective' => 'To become a technical writer who makes complex technology clear, accurate, and easy to use.',
    'areas'     => array('IoT & Hardware', 'Technical Writing'),
    'tags'      => array('PowerPoint', 'Grammarly', 'Zotero', 'Word', 'Canva', 'ChatGPT'),
    'contributions' => array(
        array(
            'title' => 'Technical Documentation',
            'desc'  => 'Writes user guides, manuals, and system documentation that make our projects easy to understand and use.',
        ),
        array(
            'title' => 'Reports & Capstone Paper',
            'desc'  => 'Prepares progress reports, research papers, and presentation content for every project milestone.',
        ),
        array(
            'title' => 'Editing & Formatting',
            'desc'  => 'Proofreads and formats documents for clarity, consistency, and proper citation.',
        ),
        array(
            'title' => 'Diagrams & Visual Aids',
            'desc'  => 'Creates flowcharts, diagrams, and visuals that explain how each system works.',
        ),
    ),
    'achievements' => array(),            // optional: array(array('title' => '...', 'year' => '2025', 'desc' => '...'))
    'projects'  => bugbusters_featured_projects(),
    'profile'   => '#',                  // <- Facebook / LinkedIn / GitHub link ('#' = hidden)
    'portfolio' => '',                   // <- optional link to a full portfolio website
    'cv_page'   => 'justin-cv',          // on-site CV page (created automatically)
);

require get_theme_file_path('/teamprofile/portfolio-layout.php');