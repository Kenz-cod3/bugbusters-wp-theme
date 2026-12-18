<?php

/**
 * Template Name: CV - Kenneth
 * Description: On-site CV of Kenneth Carl Milarpis (styled like the printed CV).
 *
 * Edit the details below to update this CV. The page is created
 * automatically with the slug "kenneth-cv".
 */

$bb_cv_member = array(
    'name'      => 'Kenneth Carl M. Milarpis',
    'role'      => 'Programmer',
    'photo'     => 'member-03.jpg',
    'portfolio' => 'kenneth',
    'languages' => array('English', 'Filipino', 'Bisaya'),
    'contact'   => array(
        array('type' => 'phone', 'text' => '0993 246 0830', 'href' => 'tel:+639932460830'),
        array('type' => 'email', 'text' => 'occ.milarpis.kennethcarl@gmail.com', 'href' => 'mailto:occ.milarpis.kennethcarl@gmail.com'),
        array('type' => 'address', 'text' => 'Zone 5 Sampatulog, Alubijid, Misamis Oriental'),
    ),
    'skills'    => array(
        'Basic Programming',
        'Web Development',
        'Database Management',
        'Mobile App Development',
        'Critical Thinking',
        'Problem Solving',
        'Teamwork and Collaboration',
        'Decision-Making',
    ),
    'education' => array(
        array(
            'level'  => 'Elementary Education',
            'period' => '2016 – 2017',
            'school' => 'Sampatulog Integrated School',
        ),
        array(
            'level'  => 'Secondary Education',
            'period' => '2022 – 2023',
            'school' => 'Alubijid National Comprehensive High School',
            'note'   => 'Information, Communication and Technology',
        ),
        array(
            'level'  => 'Tertiary Education',
            'period' => 'Current',
            'school' => 'Opol Community College',
            'note'   => 'Bachelor of Science in Information Technology',
        ),
    ),
    'projects'  => array(
        'BugBusters Team Portfolio',
        "Lyn Enia's Travelers Inn",
        'Travelers Inn Mobile App',
        'IoT Oil Filtration System',
    ),
);

require get_theme_file_path('/teamprofile/cv-layout.php');
