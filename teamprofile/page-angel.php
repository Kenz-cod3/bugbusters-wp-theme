<?php

/**
 * Template Name: Portfolio - Angel
 * Description: Portfolio page of Angel Grace Salingay. Edit the details below to update the page.
 *
 * The page is created automatically (slug "angel"). If you ever make it by hand:
 * Pages > Add New > title it "Angel Grace Salingay" > Template: "Portfolio - Angel".
 */

$bb_member = array(
    'name'      => 'Angel Grace Salingay',
    'role'      => 'Project Manager',
    'location'  => 'Zone 3 Lanao, Alubijid, Misamis Oriental',
    'initials'  => 'AG',
    'img'       => 'member-02.jpg',
    'img_dark'  => 'member-02glass.jpg',                // photo in images/ (or images/team/)
    'desc'      => 'Plans the schedule, guides the team, and keeps every project on track.',
    'bio'       => 'Angel Grace Salingay is the Project Manager of BugBusters and an Information Technology student at Opol Community College. She plans project schedules, assigns tasks, and coordinates the team to keep every milestone on track. She makes sure outputs meet the requirements and are delivered on time.',
    'objective' => 'To pursue a career that allows me to develop my skills, gain new experiences, and expand my knowledge while demonstrating dedication, responsibility, and a willingness to learn. I aim to contribute to the success of the organization while growing professionally.',
    'areas'     => array('UI/UX Design', 'IoT & Hardware', 'Tools & Workflow', 'Project Management'),
    'tags'      => array('Git', 'GitHub', 'Claude Code', 'ChatGPT', 'Planning', 'draw.io', 'Google Keep', 'Word', 'PowerPoint', 'Google Meet'),
    'contributions' => array(
        array(
            'title' => 'Project Planning & Scheduling',
            'desc'  => 'Breaks projects into tasks, sets timelines and milestones, and keeps the team working toward clear deadlines.',
        ),
        array(
            'title' => 'Team Coordination',
            'desc'  => 'Assigns responsibilities, runs check-ins, and makes sure everyone knows what to do next.',
        ),
        array(
            'title' => 'Progress Tracking & Reporting',
            'desc'  => 'Monitors task status and prepares progress reports so the team can spot delays early and adjust.',
        ),
        array(
            'title' => 'Documentation & Delivery',
            'desc'  => 'Reviews deliverables against the requirements and makes sure outputs are complete before submission.',
        ),
    ),
    'achievements' => array(),            // optional: array(array('title' => '...', 'year' => '2025', 'desc' => '...'))
    'projects'  => bugbusters_featured_projects(),
    'profile'   => '#',                  // <- Facebook / LinkedIn / GitHub link ('#' = hidden)
    'portfolio' => '',                   // <- optional link to a full portfolio website
    'cv_page'   => 'angel-cv',           // on-site CV page (created automatically)
);

require get_theme_file_path('/teamprofile/portfolio-layout.php');
