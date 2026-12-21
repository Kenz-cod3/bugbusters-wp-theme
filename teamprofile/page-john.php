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
    'location'  => 'Zone 3 Lanao, Alubijid, Misamis Oriental',
    'initials'  => 'JM',
    'img'       => 'member-01.jpg',   // light mode photo
    'img_dark'  => 'member-01glass.jpg',        // dark mode photo
    'img_hover'      => 'member-01hover.jpg',   // light mode hover photo 
    'img_hover_dark' => 'member-01hoverD.jpg',  // dark mode hover photo
    'desc'      => 'Studies requirements and data to make sure every solution solves the right problem.',
    'bio'       => 'John Micheal Jaranilla is the Analyst of BugBusters and an Information Technology student at Opol Community College. He gathers and organizes requirements, maps workflows and data flow, and validates outputs to make sure every solution addresses the real problem. He also researches tools and recommends the best approach for each project.',
    'objective' => 'To obtain an opportunity where I can apply my knowledge and skills, gain new experiences, improve my abilities, and contribute positively to the organization while continuing to grow both personally and professionally.',
    'areas'     => array('Backend & Database', 'UI/UX Design', 'IoT & Hardware', 'Tools & Workflow'),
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
    'achievements' => array(),              // optional: array(array('title' => '...', 'year' => '2025', 'desc' => '...'))
    'projects'  => bugbusters_featured_projects(),
    'profile'   => '#',                    // <- Facebook / LinkedIn / GitHub link ('#' = hidden)
    'portfolio' => '',                     // <- optional link to a full portfolio website
    'cv_page'   => 'john-cv',              // on-site CV page (created automatically)
);

require get_theme_file_path('/teamprofile/portfolio-layout.php');