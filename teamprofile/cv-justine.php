<?php

/**
 * Template Name: CV - Justin
 * Description: On-site CV of Justin Harvey Jaraula (styled like the printed CV).
 *
 * Edit the details below to update this CV. The page is created
 * automatically with the slug "justin-cv".
 */

$bb_cv_member = array(
    'name'      => 'Justin Harvey M. Jaraula',
    'role'      => 'Technical Writer',
    'photo'     => 'member-04.jpg',
    'portfolio' => 'justin',
    'languages' => array('English', 'Filipino', 'Bisaya'),
    'contact'   => array(
        array('type' => 'phone', 'text' => '0953 108 8641', 'href' => 'tel:+639531088641'),
        array('type' => 'email', 'text' => 'justinmacalaguing@gmail.com', 'href' => 'mailto:justinmacalaguing@gmail.com'),
        array('type' => 'address', 'text' => 'Zone 4 Poblacion, Alubijid, Misamis Oriental'),
    ),
    'skills'    => array(
        'Basic Web Designing',
        'Documenting',
        'Active listening',
        'Adaptability',
        'Collaboration',
        'Basic Microsoft Office Applications',
    ),
    'education' => array(
        array(
            'level'  => 'Elementary Education',
            'period' => '2016 – 2017',
            'school' => 'Alubijid Central School',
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
