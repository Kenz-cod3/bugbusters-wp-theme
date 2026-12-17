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
    'initials'  => 'AG',
    'img'       => 'member-02.png',
    'img_dark'  => 'member-02glass.png',                // photo in images/ (or images/team/)
    'desc'      => 'Plans the schedule, guides the team, and keeps every project on track.',
    'bio'       => '',                   // <- write a longer "About me" here (empty = uses 'desc')
    'areas'     => array('Tools & Workflow', 'Project Management'),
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
    'projects'  => bugbusters_featured_projects(),
    'profile'   => '#',                  // <- Facebook / LinkedIn / GitHub link ('#' = hidden)
    'portfolio' => '',                   // <- optional link to a full portfolio website
    'cv_page'   => 'angel-cv',           // on-site CV page (created automatically)
);

require get_theme_file_path('/teamprofile/portfolio-layout.php');