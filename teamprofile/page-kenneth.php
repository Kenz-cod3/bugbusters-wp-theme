<?php

/**
 * Template Name: Portfolio - Kenneth
 * Description: Portfolio page of Kenneth Carl Milarpis. Edit the details below to update the page.
 *
 * The page is created automatically (slug "kenneth"). If you ever make it by hand:
 * Pages > Add New > title it "Kenneth Carl Milarpis" > Template: "Portfolio - Kenneth".
 */

$bb_member = array(
    'name'           => 'Kenneth Carl Milarpis',
    'role'           => 'Programmer',
    'location'       => 'Zone 5 Sampatulog, Alubijid, Misamis Oriental',
    'initials'       => 'KC',
    'img'            => 'member-03.jpg',   // light mode photo in images/ (or images/team/)
    'img_dark'       => 'member-03glass.jpg',        // dark mode photo (falls back to 'img' if missing)
    'img_hover'      => 'member-03shock1.jpg',   // light mode hover photo (only Kenneth has one)
    'img_hover_dark' => 'member-03shock.jpg',  // dark mode hover photo  (only Kenneth has one)
    'desc'           => 'Writes and tests the code that brings our designs and ideas to life.',
    'bio'            => 'Kenneth Carl Milarpis is the Programmer of BugBusters and an Information Technology student at Opol Community College. He builds responsive web and mobile interfaces, implements APIs and databases, and integrates sensors and microcontrollers for IoT projects. He also tests and deploys features to the live system.',
    'objective'      => 'To grow as a full-stack developer who builds reliable, user-friendly software and connected systems.',
    'areas'          => array('Web Development', 'Mobile Development', 'Backend & Database', 'IoT & Hardware', 'Tools & Workflow'),
    'tags'           => array('HTML5', 'CSS3', 'JavaScript', 'PHP', 'Laravel', 'WordPress', 'Tailwind', 'Flutter', 'Java', 'React', 'Node.js', 'Python', 'MySQL', 'Arduino', 'Sensors', 'Embedded C', 'Git', 'GitHub', 'Claude Code', 'ChatGPT'),
    'contributions'  => array(
        array(
            'title' => 'Frontend Development',
            'desc'  => 'Builds responsive web and mobile interfaces, turning designs into working screens users can interact with.',
        ),
        array(
            'title' => 'Backend & Database',
            'desc'  => 'Implements APIs, data models, and server logic that power bookings, accounts, and other core features.',
        ),
        array(
            'title' => 'IoT & Hardware Integration',
            'desc'  => 'Connects sensors and microcontrollers to the system and handles the data they send.',
        ),
        array(
            'title' => 'Testing & Deployment',
            'desc'  => 'Debugs features, fixes issues found in testing, and deploys updates to the live system.',
        ),
    ),
    'achievements'   => array(),                // optional: array(array('title' => '...', 'year' => '2025', 'desc' => '...'))
    'projects'       => bugbusters_featured_projects(),
    'github'         => 'Kenz-cod3',            // full link or just the username
    'profile'        => '#',                    // <- Facebook / LinkedIn / GitHub link ('#' = hidden)
    'portfolio'      => '',                     // <- optional link to a full portfolio website
    'cv_page'        => 'kenneth-cv',           // on-site CV page (created automatically)
);

require get_theme_file_path('/teamprofile/portfolio-layout.php');
