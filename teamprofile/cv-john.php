<?php

/**
 * Template Name: CV - John
 * Description: On-site CV of John Micheal Jaranilla (styled like the printed CV).
 *
 * Edit the details below to update this CV. The page is created
 * automatically with the slug "john-cv".
 */

$bb_cv_member = array(
    'name'      => 'John Micheal C. Jaranilla',
    'role'      => 'Analyst',
    'photo'     => 'member-01.png',
    'portfolio' => 'john',
    'languages' => array('English', 'Filipino', 'Bisaya'),
    'contact'   => array(
        array('type' => 'phone', 'text' => '0955 883 4047', 'href' => 'tel:+639558834047'),
        array('type' => 'email', 'text' => 'occ.jaranilla.johnmichael23@gmail.com', 'href' => 'mailto:occ.jaranilla.johnmichael23@gmail.com'),
        array('type' => 'address', 'text' => 'Zone 3 Lanao, Alubijid, Misamis Oriental'),
    ),
    'skills'    => array(
        'Basic Microsoft Office Applications',
        'Basic Web Designing',
        'Basic Graphic Design',
        'Team Collaboration',
        'Time Management',
        'Adaptability',
        'Willingness to Learn',
    ),
    'education' => array(
        array(
            'level'  => 'Elementary Education',
            'period' => '2016 – 2017',
            'school' => 'Lanao Elementary School',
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
