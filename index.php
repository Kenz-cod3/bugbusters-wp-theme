<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- LOADING SCREEN -->
    <div class="preloader" id="preloader" role="status" aria-live="polite" aria-label="Loading">
        <div class="preloader-stage" aria-hidden="true">
            <div class="preloader-assembly">
                <span class="preloader-part preloader-part-icon"></span>
                <span class="preloader-part preloader-part-sep"></span>
                <span class="preloader-part preloader-part-text"></span>
            </div>
            <span class="preloader-shine" aria-hidden="true"></span>
        </div>
        <div class="preloader-bar" aria-hidden="true"></div>
    </div>
    <noscript>
        <style>
            .preloader {
                display: none !important
            }

            body:not(.is-loaded) {
                overflow: auto !important
            }
        </style>
    </noscript>

    <a class="skip-link" href="#main">Skip to content</a>

    <!-- FLOATING PILL HEADER -->
    <header class="site-header" id="site-header">
        <div class="nav-container">

            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/images/bugbusters-logo.png')); ?>"
                    alt="BugBusters Development Team"
                    class="logo-image logo-light">
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/images/bugbusters-logoD.png')); ?>"
                    alt=""
                    class="logo-image logo-dark"
                    aria-hidden="true">
            </a>

            <!-- Centered links -->
            <nav class="main-nav" id="primary-nav" aria-label="Primary">
                <a href="#home" class="is-active">Home</a>
                <a href="#about">About</a>
                <a href="#skills">Our Skill</a>
                <a href="#team">Team</a>
                <a href="#projects">Projects</a>
                <!-- Mobile-only (test) copy of the Contact button -->
                <a href="<?php echo esc_url(bugbusters_contact_url()); ?>" class="nav-button">Contact us</a>
            </nav>

            <!-- Right side: Contact (desktop) + dark mode + hamburger (mobile) -->
            <div class="nav-actions">
                <span class="nav-divider" aria-hidden="true"></span>

                <button
                    class="theme-toggle"
                    id="theme-toggle"
                    type="button"
                    aria-label="Switch to dark mode"
                    aria-pressed="false"
                    title="Toggle dark mode">
                    <!-- Moon (shown in light mode) -->
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
                    </svg>
                    <!-- Sun (shown in dark mode) -->
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
                    </svg>
                </button>

                <a href="<?php echo esc_url(bugbusters_contact_url()); ?>" class="nav-button nav-cta">Contact us</a>

                <button
                    class="nav-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="primary-nav"
                    aria-label="Open menu">
                    <span></span>
                    <span></span>
                </button>
            </div>

        </div>
    </header>

    <main id="main">

        <!-- HERO -->
        <?php
        /*
         * Team members.
         * - Photos can be in:  bugbusters-custom/images/        (current setup)
         *                  or  bugbusters-custom/images/team/
         * - 'img'       = the default photo (shown in light mode, and in dark
         *                 mode for members without a dark photo).
         * - 'img_dark'  = OPTIONAL separate dark-mode photo. Only Kenneth has
         *                 one (member-03.jpg). For everyone else, leave it ''
         *                 so the same photo is used in both modes.
         */
        $bb_team = array(
            array(
                'name'     => 'Justin Harvey Jaraula',
                'role'     => 'Technical Writer',
                'initials' => 'JH',
                'img'      => 'member-04.jpg',
                'img_dark' => 'member-04glass.jpg', // no separate dark photo → same in both modes
                'desc'     => 'Turns complex ideas into clear documentation, reports, and user guides for the team.',
                'profile'  => '#',
                'slug'     => 'justin',
            ),
            array(
                'name'     => 'John Micheal Jaranilla',
                'role'     => 'Analyst',
                'initials' => 'JM',
                'img'      => 'member-01.jpg', // light mode
                'img_dark' => 'member-01glass.jpg',      // dark mode
                'desc'     => 'Studies requirements and data to make sure every solution solves the right problem.',
                'profile'  => '#',
                'slug'     => 'john',
            ),
            array(
                'name'     => 'Kenneth Carl Milarpis',
                'role'     => 'Programmer',
                'initials' => 'KC',
                'img'      => 'member-03.jpg', // light mode
                'img_dark' => 'member-03glass.jpg',      // dark mode  <-- only Kenneth has this
                'desc'     => 'Writes and tests the code that brings our designs and ideas to life.',
                'profile'  => '#',
                'slug'     => 'kenneth',
            ),
            array(
                'name'     => 'Angel Grace Salingay',
                'role'     => 'Project Manager',
                'initials' => 'AG',
                'img'      => 'member-02.jpg',
                'img_dark' => 'member-02glass.jpg', // no separate dark photo → same in both modes
                'desc'     => 'Plans the schedule, guides the team, and keeps every project on track.',
                'profile'  => '#',
                'slug'     => 'angel',
            ),
        );

        // Folders to look in, in order
        $bb_img_dirs = array('/images/team/', '/images/');

        // Resolve a member photo file: returns the theme-relative path or ''.
        $bb_find_img = function ($file) use ($bb_img_dirs) {
            if ($file === '') {
                return '';
            }
            foreach ($bb_img_dirs as $dir) {
                if (file_exists(get_theme_file_path($dir . $file))) {
                    return $dir . $file;
                }
            }
            return '';
        };

        // Resolve both photos for a member. Falls back to the light photo for
        // dark mode when no separate dark file exists.
        $bb_member_photos = function ($member) use ($bb_find_img) {
            $light = $bb_find_img($member['img']);

            $dark = '';
            if (!empty($member['img_dark'])) {
                $dark = $bb_find_img($member['img_dark']);
                // Same file as the light photo → not a real separate dark image.
                if ($dark === $light) {
                    $dark = '';
                }
            }

            return array('light' => $light, 'dark' => $dark);
        };
        ?>
        <section class="hero" id="home">
            <div class="container hero-content">

                <div class="hero-text">

                    <p class="hero-label">
                        <span class="status-dot"></span>
                        Student development team
                    </p>

                    <h1>We build ideas into reality.</h1>

                    <p class="hero-lead">
                        We are BugBusters, a team of IT students from
                        Opol Community College (OCC) creating digital
                        solutions through creativity, collaboration,
                        and code.
                    </p>

                    <div class="hero-buttons">
                        <a href="#projects" class="btn-primary">See our projects</a>
                        <a href="#team" class="btn-secondary">Meet the team</a>
                    </div>

                    <!-- AVATARS -->
                    <div class="hero-avatars">
                        <div class="avatar-stack">
                            <?php foreach ($bb_team as $member) :
                                $photo  = $bb_member_photos($member);
                                $has_img = ($photo['light'] !== '');
                                $has_dark = ($photo['dark'] !== '');
                            ?>
                                <span class="avatar<?php echo $has_img ? '' : ' is-fallback'; ?><?php echo $has_dark ? ' has-dark' : ''; ?>" role="img" aria-label="<?php echo esc_attr($member['name']); ?>" title="<?php echo esc_attr($member['name']); ?>">
                                    <?php if ($has_img) : ?>
                                        <img
                                            src="<?php echo esc_url(add_query_arg(
                                                        'ver',
                                                        filemtime(get_theme_file_path($photo['light'])),
                                                        get_theme_file_uri($photo['light'])
                                                    )); ?>"
                                            alt=""
                                            loading="lazy">
                                    <?php endif; ?>
                                    <?php if ($has_dark) : ?>
                                        <img
                                            class="avatar-img-dark"
                                            src="<?php echo esc_url(add_query_arg('ver', filemtime(get_theme_file_path($photo['dark'])), get_theme_file_uri($photo['dark']))); ?>"
                                            alt=""
                                            loading="lazy">
                                    <?php endif; ?>
                                    <span class="avatar-fallback" aria-hidden="true"><?php echo esc_html($member['initials']); ?></span>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <p class="avatar-text"><strong>Meet the builders</strong><br>Individual strengths. Collective progress</p>
                    </div>

                    <!-- STATS ROW -->
                    <?php
                    // Visits come from the visitor log; likes from the bb_likes table.
                    $bb_total_visits = function_exists('bugbusters_visits_total') ? bugbusters_visits_total() : 0;
                    $bb_total_likes  = function_exists('bugbusters_likes_count') ? bugbusters_likes_count() : 0;
                    $bb_liked        = function_exists('bugbusters_likes_has') ? bugbusters_likes_has(bugbusters_likes_visitor_hash()) : false;

                    $bb_stats = array(
                        array('num' => 4, 'label' => 'Featured projects'),
                        array('num' => $bb_total_visits, 'label' => 'Total visits'),
                        array('num' => $bb_total_likes, 'label' => 'Likes', 'like' => true),
                    );
                    ?>
                    <ul class="hero-stats" aria-label="BugBusters at a glance">
                        <?php foreach ($bb_stats as $stat) : ?>
                            <?php if (!empty($stat['like'])) : ?>
                                <li class="hero-stat hero-stat-like">
                                    <button type="button"
                                        class="like-btn<?php echo $bb_liked ? ' is-liked' : ''; ?>"
                                        id="bb-like"
                                        data-liked="<?php echo $bb_liked ? '1' : '0'; ?>"
                                        aria-pressed="<?php echo $bb_liked ? 'true' : 'false'; ?>"
                                        aria-label="Like this page">
                                        <span class="stat-num like-num" id="bb-like-count"><?php echo esc_html(number_format_i18n($stat['num'])); ?></span>
                                        <span class="stat-label">
                                            <svg class="like-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M7 10v12" />
                                                <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
                                            </svg>
                                            <?php echo esc_html($stat['label']); ?>
                                        </span>
                                    </button>
                                </li>
                            <?php else : ?>
                                <li class="hero-stat">
                                    <strong class="stat-num" data-count="<?php echo esc_attr($stat['num']); ?>"><?php echo esc_html(number_format_i18n($stat['num'])); ?></strong>
                                    <span class="stat-label"><?php echo esc_html($stat['label']); ?></span>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>

                </div>

                <div class="hero-visual">

                    <!-- Above the pills -->
                    <div class="visual-heading">
                        <span class="visual-heading-title">Get to know us</span>
                        <span class="visual-heading-count">
                            <span class="online-dot" aria-hidden="true"></span>
                            <?php echo count($bb_team); ?> Team members
                        </span>
                    </div>

                    <!-- 4 vertical pill photos (one per member) -->
                    <div class="pill-row">
                        <?php foreach ($bb_team as $member) :
                            $photo   = $bb_member_photos($member);
                            $p_img   = $photo['light'];
                            $p_dark  = $photo['dark'];
                        ?>
                            <div class="pill-item">
                                <figure class="pill<?php echo $p_img === '' ? ' is-fallback' : ''; ?><?php echo $p_dark !== '' ? ' has-dark' : ''; ?>">
                                    <span class="pill-fallback" aria-hidden="true"><?php echo esc_html($member['initials']); ?></span>
                                    <?php if ($p_img !== '') : ?>
                                        <img
                                            class="pill-img pill-img-light"
                                            src="<?php echo esc_url(add_query_arg(
                                                        'ver',
                                                        filemtime(get_theme_file_path($p_img)),
                                                        get_theme_file_uri($p_img)
                                                    )); ?>"
                                            alt="<?php echo esc_attr($member['name']); ?>"
                                            onerror="this.style.display='none'">
                                    <?php endif; ?>
                                    <?php if ($p_dark !== '') : ?>
                                        <img
                                            class="pill-img pill-img-dark"
                                            src="<?php echo esc_url(add_query_arg(
                                                        'ver',
                                                        filemtime(get_theme_file_path($p_dark)),
                                                        get_theme_file_uri($p_dark)
                                                    )); ?>"
                                            alt="<?php echo esc_attr($member['name']); ?>"
                                            onerror="this.style.display='none'">
                                    <?php endif; ?>

                                    <!-- Whole pill is clickable -->
                                    <a
                                        href="<?php echo esc_url(bugbusters_member_url($member['slug'])); ?>"
                                        class="pill-cover"
                                        tabindex="-1"
                                        aria-hidden="true"></a>
                                    <!-- Arrow link -->
                                    <a
                                        href="<?php echo esc_url(bugbusters_member_url($member['slug'])); ?>"
                                        class="pill-link"
                                        aria-label="View portfolio of <?php echo esc_attr($member['name']); ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 17L17 7M8 7h9v9" />
                                        </svg>
                                    </a>
                                </figure>

                                <!-- Name + role outside the pill -->
                                <div class="pill-info">
                                    <strong><?php echo esc_html(explode(' ', $member['name'])[0]); ?></strong>
                                    <span><?php echo esc_html($member['role']); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Horizontal separator under the pills -->
                    <div class="pill-separator" aria-hidden="true"><span></span></div>

                    <!-- Below the pills -->
                    <div class="visual-caption">
                        <div class="visual-caption-text">
                            <strong>BugBusters</strong>
                            <span>Student development team</span>
                        </div>
                        <span class="visual-caption-icon">&lt;/&gt;</span>
                    </div>

                </div>

            </div>
        </section>

        <!-- TECH MARQUEE -->
        <?php
        $bb_tech = array(
            'HTML5'      => 'html5/html5-original.svg',
            'CSS3'       => 'css3/css3-original.svg',
            'JavaScript' => 'javascript/javascript-original.svg',
            'TypeScript' => 'typescript/typescript-original.svg',
            'Tailwind'   => 'tailwindcss/tailwindcss-original.svg',
            'PHP'        => 'php/php-original.svg',
            'Laravel'    => 'laravel/laravel-original.svg',
            'WordPress'  => 'wordpress/wordpress-plain.svg',
            'MySQL'      => 'mysql/mysql-original.svg',
            'React'      => 'react/react-original.svg',
            'Node.js'    => 'nodejs/nodejs-original.svg',
            'Python'     => 'python/python-original.svg',
            'Java'       => 'java/java-original.svg',

            'Arduino'    => 'arduino/arduino-original.svg',
            'Git'        => 'git/git-original.svg',
            'Figma'      => 'figma/figma-original.svg',
            'Claude Code' => 'https://cdn.simpleicons.org/claude/D97757',
            'ChatGPT'     => 'https://cdn.jsdelivr.net/npm/simple-icons@15/icons/openai.svg',
        );
        $bb_base = 'https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/';
        ?>
        <section class="tech-marquee" aria-label="Technologies we use">
            <p class="tech-marquee-label">Technologies we work with</p>

            <div class="marquee">
                <div class="marquee-track">
                    <?php for ($i = 0; $i < 2; $i++) : ?>
                        <ul class="marquee-group" <?php echo $i === 1 ? 'aria-hidden="true"' : ''; ?>>
                            <?php foreach ($bb_tech as $name => $path) : ?>
                                <li class="tech-item">
                                    <img
                                        src="<?php echo esc_url(preg_match('#^https?://#', $path) ? $path : $bb_base . $path); ?>"
                                        alt="<?php echo $i === 0 ? esc_attr($name) : ''; ?>"
                                        width="36"
                                        height="36"
                                        loading="lazy">
                                    <span><?php echo esc_html($name); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <!-- ABOUT -->
        <section class="about section-padding" id="about">
            <div class="container about-layout">

                <div class="about-main">
                    <div class="section-heading">
                        <h2>More than just coders.</h2>
                        <p>
                            We are an IT student team from Opol Community College.
                            We design, build, and document web, mobile, and IoT
                            systems as one group, from requirements to deployment.
                        </p>
                    </div>

                    <div class="about-grid">

                        <div class="about-item">
                            <h3>Build for real use</h3>
                            <p>We start from the actual requirement, then keep the interface clear and the system easy to maintain.</p>
                        </div>

                        <div class="about-item">
                            <h3>Work as one team</h3>
                            <p>Planning, design, code, data, and documentation overlap, so nothing gets lost between roles.</p>
                        </div>

                        <div class="about-item">
                            <h3>Document and improve</h3>
                            <p>Every project ships with clear documentation, then gets tested, reviewed, and improved.</p>
                        </div>

                    </div>
                </div>

                <aside class="about-facts" aria-label="Team at a glance">
                    <h3 class="about-facts-title">At a glance</h3>
                    <dl class="about-fact-list">
                        <div>
                            <dt>Team</dt>
                            <dd>BugBusters Development Team</dd>
                        </div>
                        <div>
                            <dt>Based in</dt>
                            <dd>Alubijid, Misamis Oriental</dd>
                        </div>
                        <div>
                            <dt>Program</dt>
                            <dd>Information Technology</dd>
                        </div>
                        <div>
                            <dt>School</dt>
                            <dd>Opol Community College</dd>
                        </div>
                        <div>
                            <dt>Focus</dt>
                            <dd>Web, mobile, IoT, documentation</dd>
                        </div>
                    </dl>
                </aside>

            </div>
        </section>

        <!-- OUR SKILL -->
        <?php
        $bb_skills = array(
            array(
                'title'   => 'Web Development',
                'desc'    => 'Responsive, accessible websites and web systems.',
                'icon'    => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
                'tags'    => array('HTML5', 'CSS3', 'JavaScript', 'TypeScript', 'PHP', 'Laravel', 'WordPress', 'Tailwind'),
                'members' => array(2),
            ),
            array(
                'title'   => 'Mobile Development',
                'desc'    => 'Cross-platform apps with a focus on user experience.',
                'icon'    => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
                'tags'    => array('Java', 'React', 'TypeScript'),
                'members' => array(2),
            ),
            array(
                'title'   => 'Backend & Database',
                'desc'    => 'Reliable logic, APIs, and data storage behind the scenes.',
                'icon'    => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>',
                'tags'    => array('PHP', 'Node.js', 'Python', 'MySQL', 'draw.io'),
                'members' => array(1, 2),
            ),
            array(
                'title'   => 'UI/UX Design',
                'desc'    => 'Clean, user-friendly interfaces from wireframe to prototype.',
                'icon'    => '<path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.6 7.6"/><circle cx="11" cy="11" r="2"/>',
                'tags'    => array('Figma', 'Wireframing', 'Prototyping'),
                'members' => array(1, 3),
            ),
            array(
                'title'   => 'IoT & Hardware',
                'desc'    => 'Projects that connect sensors, devices, and software.',
                'icon'    => '<rect x="4" y="4" width="13" height="13" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>',
                'tags'    => array('Arduino', 'Sensors', 'Embedded C'),
                'members' => array(0, 1, 2, 3),
            ),
            array(
                'title'   => 'Tools & Workflow',
                'desc'    => 'Version control and AI-assisted tools for faster teamwork.',
                'icon'    => '<circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><path d="M6 21V9a9 9 0 0 0 9 9"/>',
                'tags'    => array('Git', 'GitHub', 'Claude Code', 'ChatGPT'),
                'members' => array(1, 2, 3),
            ),
            array(
                'title'   => 'Technical Writing',
                'desc'    => 'Clear documentation, user guides, and project reports.',
                'icon'    => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/><path d="M8 13h8M8 17h5"/>',
                'tags'    => array('PowerPoint', 'Grammarly', 'Zotero', 'Word', 'Canva'),
                'members' => array(0),
            ),
            array(
                'title'   => 'Project Management',
                'desc'    => 'Planning, scheduling, and keeping the team on track.',
                'icon'    => '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/><path d="M8 15l2.5 2.5L16 13"/>',
                'tags'    => array('Planning', 'Google Keep', 'Word', 'PowerPoint', 'Google Meet'),
                'members' => array(3),
            ),
        );

        $bb_logos = $bb_tech + array(
            'Wireframing' => $bb_tech['Figma'],
            'Prototyping' => $bb_tech['Figma'],
            'Sensors'     => $bb_tech['Arduino'],
            'Embedded C'  => 'c/c-original.svg',
            'GitHub'      => 'github/github-original.svg',
            'Markdown'    => 'https://cdn.simpleicons.org/markdown/083FA1',
            'Google Docs' => 'https://cdn.simpleicons.org/googledocs/4285F4',
            'Notion'      => 'https://cdn.simpleicons.org/notion/000000',
            'draw.io'     => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 48 48%22 width=%2248%22 height=%2248%22%3E%3Crect x=%224%22 y=%224%22 width=%2240%22 height=%2240%22 rx=%228%22 fill=%22%23F08705%22/%3E%3Crect x=%2219%22 y=%2210%22 width=%2210%22 height=%229%22 rx=%221.5%22 fill=%22%23fff%22/%3E%3Crect x=%229%22 y=%2230%22 width=%2210%22 height=%229%22 rx=%221.5%22 fill=%22%23fff%22/%3E%3Crect x=%2229%22 y=%2230%22 width=%2210%22 height=%229%22 rx=%221.5%22 fill=%22%23fff%22/%3E%3Cpath d=%22M24 19v5M14 30v-6h20v6%22 fill=%22none%22 stroke=%22%23fff%22 stroke-width=%222.4%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22/%3E%3C/svg%3E',
            'PowerPoint'  => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 48 48%22 width=%2248%22 height=%2248%22 xmlns:c2pa=%22http://c2pa.org/manifest%22%3E%3Crect x=%224%22 y=%224%22 width=%2240%22 height=%2240%22 rx=%228%22 fill=%22%23C43E1C%22/%3E%3Cpath d=%22M17 13h8.5c4.4 0 7 2.4 7 6.2s-2.6 6.3-7 6.3H21V35h-4zm4 3.4v5.8h4.2c2 0 3.2-1.1 3.2-2.9s-1.2-2.9-3.2-2.9z%22 fill=%22%23fff%22/%3E%3Cmetadata%3E%3Cc2pa:manifest%3EAAAWgmp1bWIAAAAeanVtZGMycGEAEQAQgAAAqgA4m3EDYzJwYQAAABZcanVtYgAAAEdqdW1kYzJtYQARABCAAACqADibcQN1cm46YzJwYTowYjIwMTk0My04NTBjLTQxMGEtYTQ2Ny1mMjBjZTdmNzkwNTAAAAADl2p1bWIAAAApanVtZGMyYXMAEQAQgAAAqgA4m3EDYzJwYS5hc3NlcnRpb25zAAAAALxqdW1iAAAARGp1bWRjYm9yABEAEIAAAKoAOJtxE2MycGEuaW5ncmVkaWVudC52MwAAAAAYYzJzaFz74KsRiDaZV8oZlufzP30AAABwY2JvcqNpZGM6Zm9ybWF0bWltYWdlL3N2Zyt4bWxqaW5zdGFuY2VJRHgseG1wOmlpZDowYTkyNDUxZC05YTVlLTQ0MzgtODY2Yy02NDllYmFiMTc2MDlscmVsYXRpb25zaGlwaHBhcmVudE9mAAAB4mp1bWIAAABBanVtZGNib3IAEQAQgAAAqgA4m3ETYzJwYS5hY3Rpb25zLnYyAAAAABhjMnNomXDFGYlweDmrXsQwFhM8zwAAAZljYm9yomdhY3Rpb25zgqJmYWN0aW9ua2MycGEub3BlbmVkanBhcmFtZXRlcnOha2luZ3JlZGllbnRzgaJjdXJseC1zZWxmI2p1bWJmPWMycGEuYXNzZXJ0aW9ucy9jMnBhLmluZ3JlZGllbnQudjNkaGFzaFggYMg1wlXILEcaQAk4WBAu8ZQ3xQ0SpSAKg6GIRRB3akmkZmFjdGlvbngdY29tLmFudGhyb3BpYy5jbGF1ZGUucHJvdmlkZWRqcGFyYW1ldGVyc6F4H2NvbS5hbnRocm9waWMub3JpZ2luLWNvbmZpZGVuY2VndW5rbm93bmtkZXNjcmlwdGlvbnhmQ2xhdWRlIHByb3ZpZGVkIHRoaXMgZmlsZSBhdCB0aGUgcmVxdWVzdCBvZiBhIHVzZXIgYW5kIG1heSBoYXZlIGNyZWF0ZWQgb3IgbW9kaWZpZWQgdGhlIGZpbGUgY29udGVudHMubXNvZnR3YXJlQWdlbnShZG5hbWVmQ2xhdWRlcmFsbEFjdGlvbnNJbmNsdWRlZPUAAADIanVtYgAAAEBqdW1kY2JvcgARABCAAACqADibcRNjMnBhLmhhc2guZGF0YQAAAAAYYzJzaHcM2y59S4d4QiJfyVGPRkQAAACAY2JvcqVjYWxnZnNoYTI1NmNwYWRMAAAAAAAAAAAAAAAAZGhhc2hYIMyODBN7IpTbI7RtcrqxjCAUS%2BTGVYrBQT5XH9lU7MvAZG5hbWVuanVtYmYgbWFuaWZlc3RqZXhjbHVzaW9uc4GiZXN0YXJ0GQFTZmxlbmd0aBkeBAAAAj5qdW1iAAAAJ2p1bWRjMmNsABEAEIAAAKoAOJtxA2MycGEuY2xhaW0udjIAAAACD2Nib3KlY2FsZ2ZzaGEyNTZpc2lnbmF0dXJleE1zZWxmI2p1bWJmPS9jMnBhL3VybjpjMnBhOjBiMjAxOTQzLTg1MGMtNDEwYS1hNDY3LWYyMGNlN2Y3OTA1MC9jMnBhLnNpZ25hdHVyZWppbnN0YW5jZUlEeCx4bXA6aWlkOjU2ODg0NGYwLTBhMGYtNDEwYy1iN2FlLWM2OTZlZTEyYTk2ZnJjcmVhdGVkX2Fzc2VydGlvbnODomN1cmx4LXNlbGYjanVtYmY9YzJwYS5hc3NlcnRpb25zL2MycGEuaW5ncmVkaWVudC52M2RoYXNoWCBgyDXCVcgsRxpACThYEC7xlDfFDRKlIAqDoYhFEHdqSaJjdXJseCpzZWxmI2p1bWJmPWMycGEuYXNzZXJ0aW9ucy9jMnBhLmFjdGlvbnMudjJkaGFzaFggmkRSpJDMURNrLdFiscz6XeGIVfIVjeKA2Bnmso88Im6iY3VybHgpc2VsZiNqdW1iZj1jMnBhLmFzc2VydGlvbnMvYzJwYS5oYXNoLmRhdGFkaGFzaFgg8xJh/5F/fch0QIam%2BVj4/JIR0J5Fh2xY8laxAVWjNW50Y2xhaW1fZ2VuZXJhdG9yX2luZm%2BjZG5hbWVvQW50aHJvcGljIEZpbGVzZ3ZlcnNpb25lMS4wLjBrc3BlY1ZlcnNpb25lMi40LjAAABA4anVtYgAAAChqdW1kYzJjcwARABCAAACqADibcQNjMnBhLnNpZ25hdHVyZQAAABAIY2JvctKEWQISogEmGCFZAgowggIGMIIBjaADAgECAhRA5aAK7sI50L64g/oGQgU9Z1UTADAKBggqhkjOPQQDAzBJMRcwFQYDVQQKEw5BbnRocm9waWMsIFBCQzEuMCwGA1UEAxMlQW50aHJvcGljIENvbnRlbnQgQ3JlZGVudGlhbHMgUm9vdCBDQTAeFw0yNjA4MDcxODQzNTZaFw0yODA4MDYxOTQzNTZaMEQxFzAVBgNVBAoTDkFudGhyb3BpYywgUEJDMSkwJwYDVQQDEyBBbnRocm9waWMgQ2xhdWRlIENvbnRlbnQgU2lnbmluZzBZMBMGByqGSM49AgEGCCqGSM49AwEHA0IABJh6CmvLUBgFFNU0vUKlOVtE6djd17L5SuwX0LemFisBM3dkd/3cyjxFA3Qo5S46fX0/ihY0VZ7mfb9KF703t5OjWDBWMA4GA1UdDwEB/wQEAwIHgDAVBgNVHSUEDjAMBgorBgEEAYPoXgIBMAwGA1UdEwEB/wQCMAAwHwYDVR0jBBgwFoAUzlHiBIFOZFsj%2BOPEz5o%2BnMHXXMIwCgYIKoZIzj0EAwMDZwAwZAIwMXMdFJ4BetLLVY7ORuE9noqbbAZOZn/aArXyTwFAZfKrPzxF2vPoJNf1%2BUCdg1XGAjBwX1zd9WGqYkqmL5SFqw1QySjr1zJfpJM9%2B1rdDwSPLMOPOjKuiXjoU/pUUeG9RwmhY3BhZFkNngAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAPZYQEvC2/GLsb9yPPEY0EDIoO%2BZpRGekMDP%2BC2jFSlxZHpcZdI3SEZbUBNfQ67UPUmlPyG%2BfCq6v0ckRofocKbPwT8=%3C/c2pa:manifest%3E%3C/metadata%3E%3C/svg%3E',
            'Grammarly'   => 'https://cdn.simpleicons.org/grammarly/15C39A',
            'Zotero'      => 'https://cdn.simpleicons.org/zotero/CC2936',
            'Word'        => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 48 48%22 width=%2248%22 height=%2248%22 xmlns:c2pa=%22http://c2pa.org/manifest%22%3E%3Crect x=%224%22 y=%224%22 width=%2240%22 height=%2240%22 rx=%228%22 fill=%22%232B579A%22/%3E%3Cpath d=%22M12 15l3.5 18h2.8L24 21.5 29.7 33h2.8L36 15h-3l-2 12-5.2-11h-3.6L17 27l-2-12z%22 fill=%22%23fff%22/%3E%3Cmetadata%3E%3Cc2pa:manifest%3EAAAWgmp1bWIAAAAeanVtZGMycGEAEQAQgAAAqgA4m3EDYzJwYQAAABZcanVtYgAAAEdqdW1kYzJtYQARABCAAACqADibcQN1cm46YzJwYTpkMmQ3NzgzYy03N2MxLTQ4NjEtYmNhOS0xNDM3YTVkZThmNDQAAAADl2p1bWIAAAApanVtZGMyYXMAEQAQgAAAqgA4m3EDYzJwYS5hc3NlcnRpb25zAAAAALxqdW1iAAAARGp1bWRjYm9yABEAEIAAAKoAOJtxE2MycGEuaW5ncmVkaWVudC52MwAAAAAYYzJzaCURcxt2i9e6MWVr48p9jyUAAABwY2JvcqNpZGM6Zm9ybWF0bWltYWdlL3N2Zyt4bWxqaW5zdGFuY2VJRHgseG1wOmlpZDozY2Q5MjczYy00ZDNhLTRmZjctYTcyNi0wYTlhYWI4OGY4OThscmVsYXRpb25zaGlwaHBhcmVudE9mAAAB4mp1bWIAAABBanVtZGNib3IAEQAQgAAAqgA4m3ETYzJwYS5hY3Rpb25zLnYyAAAAABhjMnNoDAIQTIkqhXvbFhdzxU64GQAAAZljYm9yomdhY3Rpb25zgqJmYWN0aW9ua2MycGEub3BlbmVkanBhcmFtZXRlcnOha2luZ3JlZGllbnRzgaJjdXJseC1zZWxmI2p1bWJmPWMycGEuYXNzZXJ0aW9ucy9jMnBhLmluZ3JlZGllbnQudjNkaGFzaFggcJaWYbXRkVQ4CP8jjOiI0ErzOl6QDqV9nGJGgtI0VV6kZmFjdGlvbngdY29tLmFudGhyb3BpYy5jbGF1ZGUucHJvdmlkZWRqcGFyYW1ldGVyc6F4H2NvbS5hbnRocm9waWMub3JpZ2luLWNvbmZpZGVuY2VndW5rbm93bmtkZXNjcmlwdGlvbnhmQ2xhdWRlIHByb3ZpZGVkIHRoaXMgZmlsZSBhdCB0aGUgcmVxdWVzdCBvZiBhIHVzZXIgYW5kIG1heSBoYXZlIGNyZWF0ZWQgb3IgbW9kaWZpZWQgdGhlIGZpbGUgY29udGVudHMubXNvZnR3YXJlQWdlbnShZG5hbWVmQ2xhdWRlcmFsbEFjdGlvbnNJbmNsdWRlZPUAAADIanVtYgAAAEBqdW1kY2JvcgARABCAAACqADibcRNjMnBhLmhhc2guZGF0YQAAAAAYYzJzaMqZCq4q7/DEm%2BIV86%2Ba3tAAAACAY2JvcqVjYWxnZnNoYTI1NmNwYWRMAAAAAAAAAAAAAAAAZGhhc2hYICSmY/5jhKY1Aacm8ePYk1uDr1Sflvz4O2jQqIGx6HyYZG5hbWVuanVtYmYgbWFuaWZlc3RqZXhjbHVzaW9uc4GiZXN0YXJ0GQE3Zmxlbmd0aBkeBAAAAj5qdW1iAAAAJ2p1bWRjMmNsABEAEIAAAKoAOJtxA2MycGEuY2xhaW0udjIAAAACD2Nib3KlY2FsZ2ZzaGEyNTZpc2lnbmF0dXJleE1zZWxmI2p1bWJmPS9jMnBhL3VybjpjMnBhOmQyZDc3ODNjLTc3YzEtNDg2MS1iY2E5LTE0MzdhNWRlOGY0NC9jMnBhLnNpZ25hdHVyZWppbnN0YW5jZUlEeCx4bXA6aWlkOmVlNDIzMzlhLWM3YTUtNDQ2Yi05MGZiLTlmMjRlZmI4YWNkY3JjcmVhdGVkX2Fzc2VydGlvbnODomN1cmx4LXNlbGYjanVtYmY9YzJwYS5hc3NlcnRpb25zL2MycGEuaW5ncmVkaWVudC52M2RoYXNoWCBwlpZhtdGRVDgI/yOM6IjQSvM6XpAOpX2cYkaC0jRVXqJjdXJseCpzZWxmI2p1bWJmPWMycGEuYXNzZXJ0aW9ucy9jMnBhLmFjdGlvbnMudjJkaGFzaFggEsUdQVg2RFXFcRUOlu4gIxD42KOixVnKi/SiyQkKPfOiY3VybHgpc2VsZiNqdW1iZj1jMnBhLmFzc2VydGlvbnMvYzJwYS5oYXNoLmRhdGFkaGFzaFggt1CieCTU%2BBxWZTfa8amKlofLFxiVS3hmRaR7YOUZ%2BoJ0Y2xhaW1fZ2VuZXJhdG9yX2luZm%2BjZG5hbWVvQW50aHJvcGljIEZpbGVzZ3ZlcnNpb25lMS4wLjBrc3BlY1ZlcnNpb25lMi40LjAAABA4anVtYgAAAChqdW1kYzJjcwARABCAAACqADibcQNjMnBhLnNpZ25hdHVyZQAAABAIY2JvctKEWQISogEmGCFZAgowggIGMIIBjaADAgECAhRA5aAK7sI50L64g/oGQgU9Z1UTADAKBggqhkjOPQQDAzBJMRcwFQYDVQQKEw5BbnRocm9waWMsIFBCQzEuMCwGA1UEAxMlQW50aHJvcGljIENvbnRlbnQgQ3JlZGVudGlhbHMgUm9vdCBDQTAeFw0yNjA4MDcxODQzNTZaFw0yODA4MDYxOTQzNTZaMEQxFzAVBgNVBAoTDkFudGhyb3BpYywgUEJDMSkwJwYDVQQDEyBBbnRocm9waWMgQ2xhdWRlIENvbnRlbnQgU2lnbmluZzBZMBMGByqGSM49AgEGCCqGSM49AwEHA0IABJh6CmvLUBgFFNU0vUKlOVtE6djd17L5SuwX0LemFisBM3dkd/3cyjxFA3Qo5S46fX0/ihY0VZ7mfb9KF703t5OjWDBWMA4GA1UdDwEB/wQEAwIHgDAVBgNVHSUEDjAMBgorBgEEAYPoXgIBMAwGA1UdEwEB/wQCMAAwHwYDVR0jBBgwFoAUzlHiBIFOZFsj%2BOPEz5o%2BnMHXXMIwCgYIKoZIzj0EAwMDZwAwZAIwMXMdFJ4BetLLVY7ORuE9noqbbAZOZn/aArXyTwFAZfKrPzxF2vPoJNf1%2BUCdg1XGAjBwX1zd9WGqYkqmL5SFqw1QySjr1zJfpJM9%2B1rdDwSPLMOPOjKuiXjoU/pUUeG9RwmhY3BhZFkNngAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAPZYQM%2BJzNgGyZ2/jJEh1jffZH7pV%2BUqv1yug8VXqEhU%2BaNYWpMLtfgHOAbK/XQIqMmKclNDFKRRIRgV1dJNyJoNK6Q=%3C/c2pa:manifest%3E%3C/metadata%3E%3C/svg%3E',
            'Canva'       => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 48 48%22 width=%2248%22 height=%2248%22 xmlns:c2pa=%22http://c2pa.org/manifest%22%3E%3Cdefs%3E%3ClinearGradient id=%22g%22 x1=%220%22 y1=%220%22 x2=%221%22 y2=%221%22%3E%3Cstop offset=%220%22 stop-color=%22%2300C4CC%22/%3E%3Cstop offset=%221%22 stop-color=%22%237D2AE8%22/%3E%3C/linearGradient%3E%3C/defs%3E%3Ccircle cx=%2224%22 cy=%2224%22 r=%2220%22 fill=%22url(%23g)%22/%3E%3Cpath d=%22M30.5 29.5c-1.6 2.4-4 3.9-6.7 3.9-4 0-6.8-3.3-6.8-7.6 0-5 3.3-9.6 7.7-9.6 2.4 0 4 1.5 4 3.4 0 1.6-1 2.6-2 2.6-.7 0-1.1-.4-1.1-1 0-.5.3-.8.3-1.5 0-.6-.5-1-1.3-1-2.4 0-4.4 3.3-4.4 6.4 0 2.8 1.6 4.7 4 4.7 1.8 0 3.2-1 4.4-2.8z%22 fill=%22%23fff%22/%3E%3Cmetadata%3E%3Cc2pa:manifest%3EAAAWgmp1bWIAAAAeanVtZGMycGEAEQAQgAAAqgA4m3EDYzJwYQAAABZcanVtYgAAAEdqdW1kYzJtYQARABCAAACqADibcQN1cm46YzJwYTplZGMwZWU0Yi01N2Q5LTRkNmYtYjUxZi01MjRlMzNkMTZlZmIAAAADl2p1bWIAAAApanVtZGMyYXMAEQAQgAAAqgA4m3EDYzJwYS5hc3NlcnRpb25zAAAAALxqdW1iAAAARGp1bWRjYm9yABEAEIAAAKoAOJtxE2MycGEuaW5ncmVkaWVudC52MwAAAAAYYzJzaIa2HXUKR1kGkMx36WJndV8AAABwY2JvcqNpZGM6Zm9ybWF0bWltYWdlL3N2Zyt4bWxqaW5zdGFuY2VJRHgseG1wOmlpZDo4NTI2OTJjYy0zMDE2LTRlZjAtYjIxNC01MmYzYmRmZDdlYjZscmVsYXRpb25zaGlwaHBhcmVudE9mAAAB4mp1bWIAAABBanVtZGNib3IAEQAQgAAAqgA4m3ETYzJwYS5hY3Rpb25zLnYyAAAAABhjMnNoNRMC1wUD5Hn1vNyb26xRFAAAAZljYm9yomdhY3Rpb25zgqJmYWN0aW9ua2MycGEub3BlbmVkanBhcmFtZXRlcnOha2luZ3JlZGllbnRzgaJjdXJseC1zZWxmI2p1bWJmPWMycGEuYXNzZXJ0aW9ucy9jMnBhLmluZ3JlZGllbnQudjNkaGFzaFggVcXPrEhFZRWHFH4PmonJx0zg/rEeVo4%2BWahpXuAcDJukZmFjdGlvbngdY29tLmFudGhyb3BpYy5jbGF1ZGUucHJvdmlkZWRqcGFyYW1ldGVyc6F4H2NvbS5hbnRocm9waWMub3JpZ2luLWNvbmZpZGVuY2VndW5rbm93bmtkZXNjcmlwdGlvbnhmQ2xhdWRlIHByb3ZpZGVkIHRoaXMgZmlsZSBhdCB0aGUgcmVxdWVzdCBvZiBhIHVzZXIgYW5kIG1heSBoYXZlIGNyZWF0ZWQgb3IgbW9kaWZpZWQgdGhlIGZpbGUgY29udGVudHMubXNvZnR3YXJlQWdlbnShZG5hbWVmQ2xhdWRlcmFsbEFjdGlvbnNJbmNsdWRlZPUAAADIanVtYgAAAEBqdW1kY2JvcgARABCAAACqADibcRNjMnBhLmhhc2guZGF0YQAAAAAYYzJzaBKeugFRbrO1Z4zQfV/18KsAAACAY2JvcqVjYWxnZnNoYTI1NmNwYWRMAAAAAAAAAAAAAAAAZGhhc2hYIAKMZUK2w/h%2B6VXZ2Z1uhdniBq7/hTBL2t9DdvThPr/aZG5hbWVuanVtYmYgbWFuaWZlc3RqZXhjbHVzaW9uc4GiZXN0YXJ0GQJWZmxlbmd0aBkeBAAAAj5qdW1iAAAAJ2p1bWRjMmNsABEAEIAAAKoAOJtxA2MycGEuY2xhaW0udjIAAAACD2Nib3KlY2FsZ2ZzaGEyNTZpc2lnbmF0dXJleE1zZWxmI2p1bWJmPS9jMnBhL3VybjpjMnBhOmVkYzBlZTRiLTU3ZDktNGQ2Zi1iNTFmLTUyNGUzM2QxNmVmYi9jMnBhLnNpZ25hdHVyZWppbnN0YW5jZUlEeCx4bXA6aWlkOmY4YzQ5ZDc3LWM5NzQtNDdhNS1iMTIzLTNlN2VmMGI2MDlkY3JjcmVhdGVkX2Fzc2VydGlvbnODomN1cmx4LXNlbGYjanVtYmY9YzJwYS5hc3NlcnRpb25zL2MycGEuaW5ncmVkaWVudC52M2RoYXNoWCBVxc%2BsSEVlFYcUfg%2BaicnHTOD%2BsR5Wjj5ZqGle4BwMm6JjdXJseCpzZWxmI2p1bWJmPWMycGEuYXNzZXJ0aW9ucy9jMnBhLmFjdGlvbnMudjJkaGFzaFggvptEfTVuNNjeL34kD0ilCuswS89UTJCOrRYplHUkkjuiY3VybHgpc2VsZiNqdW1iZj1jMnBhLmFzc2VydGlvbnMvYzJwYS5oYXNoLmRhdGFkaGFzaFggNiggRoxLDdDM7k0qqGxU/qyq5Cq%2BpJy1BZlyyEsSUiR0Y2xhaW1fZ2VuZXJhdG9yX2luZm%2BjZG5hbWVvQW50aHJvcGljIEZpbGVzZ3ZlcnNpb25lMS4wLjBrc3BlY1ZlcnNpb25lMi40LjAAABA4anVtYgAAAChqdW1kYzJjcwARABCAAACqADibcQNjMnBhLnNpZ25hdHVyZQAAABAIY2JvctKEWQISogEmGCFZAgowggIGMIIBjaADAgECAhRA5aAK7sI50L64g/oGQgU9Z1UTADAKBggqhkjOPQQDAzBJMRcwFQYDVQQKEw5BbnRocm9waWMsIFBCQzEuMCwGA1UEAxMlQW50aHJvcGljIENvbnRlbnQgQ3JlZGVudGlhbHMgUm9vdCBDQTAeFw0yNjA4MDcxODQzNTZaFw0yODA4MDYxOTQzNTZaMEQxFzAVBgNVBAoTDkFudGhyb3BpYywgUEJDMSkwJwYDVQQDEyBBbnRocm9waWMgQ2xhdWRlIENvbnRlbnQgU2lnbmluZzBZMBMGByqGSM49AgEGCCqGSM49AwEHA0IABJh6CmvLUBgFFNU0vUKlOVtE6djd17L5SuwX0LemFisBM3dkd/3cyjxFA3Qo5S46fX0/ihY0VZ7mfb9KF703t5OjWDBWMA4GA1UdDwEB/wQEAwIHgDAVBgNVHSUEDjAMBgorBgEEAYPoXgIBMAwGA1UdEwEB/wQCMAAwHwYDVR0jBBgwFoAUzlHiBIFOZFsj%2BOPEz5o%2BnMHXXMIwCgYIKoZIzj0EAwMDZwAwZAIwMXMdFJ4BetLLVY7ORuE9noqbbAZOZn/aArXyTwFAZfKrPzxF2vPoJNf1%2BUCdg1XGAjBwX1zd9WGqYkqmL5SFqw1QySjr1zJfpJM9%2B1rdDwSPLMOPOjKuiXjoU/pUUeG9RwmhY3BhZFkNngAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAPZYQF%2BP9apn/itOaChDsynJkqrhOwMcXkCWAUHP8lPr8fX9wSA6NqTqy2QJ3bL6jdx1mx87zSjYTGTzbMFbO8bzKIo=%3C/c2pa:manifest%3E%3C/metadata%3E%3C/svg%3E',
            'Google Keep' => 'https://cdn.simpleicons.org/googlekeep/FFBB00',
            'Google Meet' => 'https://cdn.simpleicons.org/googlemeet/00897B',
            'Trello'      => 'https://cdn.simpleicons.org/trello/0052CC',
            'Jira'        => 'https://cdn.simpleicons.org/jira/0052CC',
        );
        ?>
        <section class="skills section-padding" id="skills">
            <div class="container">

                <div class="section-heading">
                    <h2>Our skills.</h2>
                    <p>The tools and disciplines we use to bring ideas to life.</p>
                </div>

                <div class="skills-list">
                    <?php foreach ($bb_skills as $i => $skill) : ?>
                        <article class="skill-row">
                            <span class="skill-index" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
                            <div class="skill-main">
                                <h3><?php echo esc_html($skill['title']); ?></h3>
                                <p><?php echo esc_html($skill['desc']); ?></p>
                            </div>
                            <div class="skill-side">
                                <ul class="skill-tags" aria-label="Technologies used">
                                    <?php foreach ($skill['tags'] as $tag) :
                                        $logo = isset($bb_logos[$tag])
                                            ? (preg_match('#^(https?://|data:)#', $bb_logos[$tag]) ? $bb_logos[$tag] : $bb_base . $bb_logos[$tag])
                                            : '';
                                    ?>
                                        <li>
                                            <?php if ($logo !== '') : ?>
                                                <img
                                                    src="<?php echo strpos($logo, 'data:image/svg+xml,') === 0 ? esc_attr($logo) : esc_url($logo); ?>"
                                                    alt=""
                                                    width="13"
                                                    height="13"
                                                    loading="lazy"
                                                    onerror="this.style.display='none'">
                                            <?php endif; ?>
                                            <?php echo esc_html($tag); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <?php if (!empty($skill['members'])) : ?>
                                    <div class="skill-members">
                                        <div class="avatar-stack">
                                            <?php foreach ($skill['members'] as $idx) :
                                                if (!isset($bb_team[$idx])) continue;
                                                $m = $bb_team[$idx];
                                                $m_photo = $bb_member_photos($m);
                                                $m_img   = $m_photo['light'];
                                                $m_dark  = $m_photo['dark'];
                                            ?>
                                                <span class="avatar<?php echo $m_img !== '' ? '' : ' is-fallback'; ?><?php echo $m_dark !== '' ? ' has-dark' : ''; ?>" role="img" aria-label="<?php echo esc_attr($m['name']); ?>" title="<?php echo esc_attr($m['name'] . ' – ' . $m['role']); ?>">
                                                    <?php if ($m_img !== '') : ?>
                                                        <img
                                                            src="<?php echo esc_url(add_query_arg(
                                                                        'ver',
                                                                        filemtime(get_theme_file_path($m_img)),
                                                                        get_theme_file_uri($m_img)
                                                                    )); ?>"
                                                            alt=""
                                                            loading="lazy">
                                                    <?php endif; ?>
                                                    <?php if ($m_dark !== '') : ?>
                                                        <img
                                                            class="avatar-img-dark"
                                                            src="<?php echo esc_url(add_query_arg('ver', filemtime(get_theme_file_path($m_dark)), get_theme_file_uri($m_dark))); ?>"
                                                            alt=""
                                                            loading="lazy">
                                                    <?php endif; ?>
                                                    <span class="avatar-fallback" aria-hidden="true"><?php echo esc_html($m['initials']); ?></span>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                        <span class="skill-members-names">
                                            <?php
                                            $names = array();
                                            foreach ($skill['members'] as $idx) {
                                                if (isset($bb_team[$idx])) {
                                                    $names[] = explode(' ', $bb_team[$idx]['name'])[0];
                                                }
                                            }
                                            echo esc_html(implode(', ', $names));
                                            ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>

        <!-- TEAM -->
        <section class="team section-padding" id="team">
            <div class="container">

                <div class="section-heading">
                    <h2>Meet our team.</h2>
                    <p>The people and skills behind BugBusters.</p>
                </div>

                <div class="team-grid">
                    <?php foreach ($bb_team as $member) :
                        $photo  = $bb_member_photos($member);
                        $t_img  = $photo['light'];
                        $t_dark = $photo['dark'];
                    ?>
                        <div class="team-card" tabindex="0">
                            <div class="member-image<?php echo $t_dark !== '' ? ' has-dark' : ''; ?>">
                                <?php if ($t_img !== '') : ?>
                                    <img
                                        class="member-img member-img-light"
                                        src="<?php echo esc_url(add_query_arg(
                                                    'ver',
                                                    filemtime(get_theme_file_path($t_img)),
                                                    get_theme_file_uri($t_img)
                                                )); ?>"
                                        alt="<?php echo esc_attr($member['name']); ?>"
                                        loading="lazy">
                                <?php else : ?>
                                    <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="8" r="4" />
                                        <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" />
                                    </svg>
                                <?php endif; ?>
                                <?php if ($t_dark !== '') : ?>
                                    <img
                                        class="member-img member-img-dark"
                                        src="<?php echo esc_url(add_query_arg(
                                                    'ver',
                                                    filemtime(get_theme_file_path($t_dark)),
                                                    get_theme_file_uri($t_dark)
                                                )); ?>"
                                        alt="<?php echo esc_attr($member['name']); ?>"
                                        loading="lazy">
                                <?php endif; ?>
                            </div>

                            <div class="member-info">
                                <h3><?php echo esc_html($member['name']); ?></h3>
                                <span class="member-role"><?php echo esc_html($member['role']); ?></span>

                                <div class="member-more">
                                    <div class="member-more-inner">
                                        <p class="member-desc"><?php echo esc_html($member['desc']); ?></p>
                                        <a
                                            href="<?php echo esc_url(bugbusters_member_url($member['slug'])); ?>"
                                            class="member-link"
                                            aria-label="View portfolio of <?php echo esc_attr($member['name']); ?>">
                                            View profile
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M5 12h14M13 6l6 6-6 6" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>

        <!-- PROJECTS -->
        <section class="projects section-padding" id="projects">
            <div class="container">

                <div class="projects-carousel" data-projects-carousel>
                    <div class="projects-top">
                        <div class="section-heading">
                            <h2>Featured projects.</h2>
                            <p>Academic projects, experiments, and digital creations.</p>
                        </div>

                        <span class="projects-count" aria-live="polite">
                            <span data-proj-current>1</span><span class="projects-count-slash" aria-hidden="true">/</span><span>4</span>
                        </span>
                    </div>

                    <!-- Project details shown in the "Details" modal.
                         Example values only — edit per project:
                         data-place = where it was made/done
                         data-year  = when it was completed
                         data-role  = your role in the project -->
                    <div class="projects-stage">
                        <button type="button" class="projects-arrow projects-arrow-prev" data-proj-prev aria-label="Previous project">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </button>

                        <div class="projects-track" data-projects-slider tabindex="0" role="region" aria-roledescription="carousel" aria-label="Featured projects">
                            <article class="project-card" data-proj-slide role="group" aria-roledescription="slide" aria-label="1 of 4: Lyn Enia's Travelers Inn"
                                data-subtitle="Full-Stack Web and Mobile Application"
                                data-desc="A hotel booking and management system for handling reservations, guests, rooms, and hotel operations."
                                data-role="Full-Stack Developer"
                                data-type="Capstone Project"
                                data-institution="Opol Community College"
                                data-platforms="Web &amp; Mobile"
                                data-year="2026"
                                data-features="Room and booking management|Guest management|Restaurant POS|Housekeeping management|Dashboard and reports"
                                data-tech="React,TypeScript,Laravel,PHP,MySQL,React Native,Expo">
                                <div class="project-preview preview-one has-image">
                            <img
                                src="<?php echo esc_url(add_query_arg(
                                            'ver',
                                            filemtime(get_theme_file_path('/images/project1.jpg')),
                                            get_theme_file_uri('/images/project1.jpg')
                                        )); ?>"
                                alt="Lyn Enia's Travelers Inn website homepage"
                                loading="lazy">
                        </div>
                        <div class="project-info">
                            <span class="project-category">Web development</span>
                            <h3>Lyn Enia's Travelers Inn</h3>
                            <p>A hotel booking system for managing rooms, reservations, guests, and staff, with a live website guests can use to book online.</p>
                        </div>

                        <div class="project-footer">
                            <ul class="project-stack" aria-label="Technologies used">
                                <li>React</li>
                                <li>TypeScript</li>
                                <li>Laravel</li>
                                <li>MySQL</li>
                            </ul>
                            <div class="project-actions">
                                <button type="button" class="project-btn project-btn-primary" data-project-details aria-haspopup="dialog">Details</button>
                                <a href="https://github.com/Kenz-cod3/capstone-system/tree/main/capstone_backend" class="project-btn" target="_blank" rel="noopener noreferrer">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true">
                                        <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                                    </svg>
                                    GitHub
                                </a>
                                <a href="https://lyneniatravelersinn.com" class="project-btn" target="_blank" rel="noopener noreferrer">
                                    Visit project
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 17L17 7M8 7h9v9" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>

                            <article class="project-card" data-proj-slide role="group" aria-roledescription="slide" aria-label="2 of 4: Travelers Inn Mobile App"
                                data-subtitle="Cross-Platform Mobile Application"
                                data-desc="A mobile app connected to the Travelers Inn website. Guests use it to browse and book rooms and chat with the front desk, while housekeepers use it to monitor room status and know which rooms need cleaning."
                                data-role="Mobile Developer"
                                data-type="Capstone Project"
                                data-institution="Opol Community College"
                                data-platforms="iOS &amp; Android"
                                data-year="2026"
                                data-features="Room browsing and online booking|Guest login and accounts|Real-time chat with the front desk|Housekeeping room status monitoring|Stay details and receipts"
                                data-tech="React Native,Expo,TypeScript,Laravel,PHP,MySQL">
                                <div class="project-preview preview-two has-image">
                            <img
                                src="<?php echo esc_url(add_query_arg(
                                            'ver',
                                            filemtime(get_theme_file_path('/images/project2.jpg')),
                                            get_theme_file_uri('/images/project2.jpg')
                                        )); ?>"
                                alt="Travelers Inn mobile app home screen and sign-in screen"
                                loading="lazy">
                        </div>
                        <div class="project-info">
                            <span class="project-category">Mobile development</span>
                            <h3>Travelers Inn Mobile App</h3>
                            <p>A mobile app connected to the Travelers Inn website. Guests use it to book rooms, while housekeepers use it to monitor room status and know which rooms need cleaning.</p>
                        </div>

                        <div class="project-footer">
                            <ul class="project-stack" aria-label="Technologies used">
                                <li>React Native</li>
                                <li>TypeScript</li>
                                <li>Laravel</li>
                                <li>MySQL</li>
                            </ul>
                            <div class="project-actions">
                                <button type="button" class="project-btn project-btn-primary" data-project-details aria-haspopup="dialog">Details</button>
                                <a href="https://github.com/Kenz-cod3/capstone-system/tree/main/travelers-mobile" class="project-btn" target="_blank" rel="noopener noreferrer">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true">
                                        <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                                    </svg>
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>

                            <article class="project-card" data-proj-slide role="group" aria-roledescription="slide" aria-label="3 of 4: IoT Oil Filtration System"
                                data-subtitle="IoT Hardware and Monitoring System"
                                data-desc="An IoT-based oil filtration system that uses sensors and a microcontroller to monitor oil condition and automate the filtering process, helping extend oil life and reduce waste."
                                data-role="IoT Developer"
                                data-type="Capstone Project"
                                data-institution="Opol Community College"
                                data-platforms="IoT Device &amp; Web Dashboard"
                                data-year="2026"
                                data-features="Real-time oil condition monitoring|Sensor-based quality detection|Automated filtering process|Microcontroller control|Live monitoring dashboard"
                                data-tech="Arduino,Sensors,Embedded C,IoT">
                                <div class="project-preview preview-three has-image">
                            <img
                                src="<?php echo esc_url(add_query_arg(
                                            'ver',
                                            filemtime(get_theme_file_path('/images/project3.jpg')),
                                            get_theme_file_uri('/images/project3.jpg')
                                        )); ?>"
                                alt="Smart Filtration Monitor dashboard for the IoT oil filtration system"
                                loading="lazy">
                        </div>
                        <div class="project-info">
                            <span class="project-category">IoT development</span>
                            <h3>IoT Oil Filtration System</h3>
                            <p>An IoT-based oil filtration system that uses sensors and a microcontroller to monitor oil condition and automate the filtering process, helping extend oil life and reduce waste.</p>
                        </div>

                        <div class="project-footer">
                            <ul class="project-stack" aria-label="Technologies used">
                                <li>Arduino</li>
                                <li>Sensors</li>
                                <li>Embedded C</li>
                                <li>IoT</li>
                            </ul>
                            <div class="project-actions">
                                <button type="button" class="project-btn project-btn-primary" data-project-details aria-haspopup="dialog">Details</button>
                                <a href="<?php echo esc_url('https://marvelous-midnightblue-dotterel-58.hostingersite.com/ui/'); ?>" class="project-btn" target="_blank" rel="noopener noreferrer">
                                    View project
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 17L17 7M8 7h9v9" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>

                            <article class="project-card" data-proj-slide role="group" aria-roledescription="slide" aria-label="4 of 4: BugBusters Team Portfolio"
                                data-subtitle="Custom WordPress Team Website"
                                data-desc="A custom WordPress theme built from scratch to showcase our team, skills, and projects. Features a responsive layout, dark mode, individual member portfolio pages, and a contact form, deployed live with automated updates from GitHub."
                                data-role="Web Developer"
                                data-type="Team Project"
                                data-institution="Opol Community Collegee"
                                data-platforms="Web"
                                data-year="2026"
                                data-features="Responsive layout with dark mode|Individual member portfolio pages|Contact form with email notifications|Chatbot assistant for visitors|Visitor and likes counter"
                                data-tech="WordPress,PHP,JavaScript,CSS3,MySQL,Git,GitHub">
                                <div class="project-preview preview-four has-image">
                            <img
                                src="<?php echo esc_url(add_query_arg(
                                            'ver',
                                            filemtime(get_theme_file_path('/images/project4.jpg')),
                                            get_theme_file_uri('/images/project4.jpg')
                                        )); ?>"
                                alt="BugBusters team portfolio website homepage"
                                loading="lazy">
                        </div>
                        <div class="project-info">
                            <span class="project-category">Web development</span>
                            <h3>BugBusters Team Portfolio</h3>
                            <p>A custom WordPress theme built from scratch to showcase our team, skills, and projects. Features a responsive layout, dark mode, individual member portfolio pages, and a contact form, deployed live with automated updates from GitHub.</p>
                        </div>

                        <div class="project-footer">
                            <ul class="project-stack" aria-label="Technologies used">
                                <li>WordPress</li>
                                <li>PHP</li>
                                <li>JavaScript</li>
                                <li>CSS3</li>
                            </ul>
                            <div class="project-actions">
                                <button type="button" class="project-btn project-btn-primary" data-project-details aria-haspopup="dialog">Details</button>
                                <a href="https://github.com/Kenz-cod3/bugbusters-portfolio" class="project-btn" target="_blank" rel="noopener noreferrer">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true">
                                        <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                                    </svg>
                                    GitHub
                                </a>
                                <a href="https://darkgoldenrod-hare-438191.hostingersite.com" class="project-btn" target="_blank" rel="noopener noreferrer">
                                    Visit project
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 17L17 7M8 7h9v9" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                            </article>
                        </div>

                        <button type="button" class="projects-arrow projects-arrow-next" data-proj-next aria-label="Next project">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </button>
                    </div>

                    <div class="projects-dots" data-proj-dots>
                        <button type="button" class="projects-dot is-active" data-proj-dot="0" aria-label="Show project 1: Lyn Enia's Travelers Inn" aria-current="true"></button>
                        <button type="button" class="projects-dot" data-proj-dot="1" aria-label="Show project 2: Travelers Inn Mobile App"></button>
                        <button type="button" class="projects-dot" data-proj-dot="2" aria-label="Show project 3: IoT Oil Filtration System"></button>
                        <button type="button" class="projects-dot" data-proj-dot="3" aria-label="Show project 4: BugBusters Team Portfolio"></button>
                    </div>
                </div>

            </div>
        </section>

        <!-- CONTACT -->
        <section class="contact section-padding" id="contact">
            <div class="container contact-content">

                <h2>Have an idea? Let's build it.</h2>

                <p>
                    Interested in collaborating or learning more about our
                    projects? We'd love to hear from you.
                </p>

                <a href="<?php echo esc_url(bugbusters_contact_url()); ?>" class="btn-primary btn-light">
                    Send us a message
                </a>

            </div>
        </section>

    </main>

    <!-- PROJECT DETAILS DIALOG -->
    <dialog class="project-modal" id="project-modal" aria-labelledby="project-modal-title">
        <div class="project-modal-inner">
            <button type="button" class="project-modal-close" data-modal-close aria-label="Close project details">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
            <div class="project-modal-media">
                <img id="project-modal-img" src="" alt="">
            </div>
            <div class="project-modal-body">
                <span class="project-category" id="project-modal-category"></span>
                <h3 id="project-modal-title"></h3>
                <p id="project-modal-desc"></p>
                <h4 class="project-modal-heading" id="project-modal-facts-head" hidden>Project Information</h4>
                <dl class="project-facts" id="project-modal-facts" hidden></dl>
                <h4 class="project-modal-heading" id="project-modal-features-head" hidden>Key Features</h4>
                <ul class="project-features" id="project-modal-features" hidden></ul>
                <h4 class="project-modal-heading">Technologies</h4>
                <ul class="project-stack" id="project-modal-stack" aria-label="Technologies used"></ul>
                <div class="project-actions" id="project-modal-actions"></div>
            </div>
        </div>
    </dialog>

    <!-- FOOTER -->
    <?php
    $bb_socials = array(
        array(
            'name' => 'GitHub',
            'url'  => 'https://github.com/Kenz-cod3',
            'path' => 'M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12',
        ),
        array(
            'name' => 'Telegram',
            'url'  => '#',
            'path' => 'M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z',
        ),
        array(
            'name' => 'LinkedIn',
            'url'  => '#',
            'path' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
        ),
    );
    ?>
    <footer class="site-footer">
        <div class="container">

            <div class="footer-top">

                <div class="footer-brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/images/bugbusters-logo.png')); ?>"
                            alt="BugBusters Development Team"
                            class="logo-image logo-light">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/images/bugbusters-logoD.png')); ?>"
                            alt=""
                            class="logo-image logo-dark"
                            aria-hidden="true">
                    </a>

                    <p class="footer-desc">
                        A team of IT students turning ideas into reality through
                        creativity, collaboration, and code.
                    </p>

                    <ul class="footer-social">
                        <?php foreach ($bb_socials as $social) : ?>
                            <li>
                                <a
                                    href="<?php echo esc_url($social['url']); ?>"
                                    aria-label="<?php echo esc_attr($social['name']); ?>"
                                    title="<?php echo esc_attr($social['name']); ?>"
                                    <?php echo ($social['url'] !== '#') ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                                        <path d="<?php echo esc_attr($social['path']); ?>" />
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <nav class="footer-nav" aria-label="Footer">
                    <h4>Navigate</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#skills">Our Skill</a></li>
                        <li><a href="#team">Team</a></li>
                        <li><a href="#projects">Projects</a></li>
                        <li><a href="<?php echo esc_url(bugbusters_contact_url()); ?>">Contact us</a></li>
                    </ul>
                </nav>

            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo esc_html(date('Y')); ?> BugBusters Team. All rights reserved.</p>
                <a href="#home" class="back-top">
                    Back to top
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 19V5M6 11l6-6 6 6" />
                    </svg>
                </a>
            </div>

        </div>
    </footer>

    <?php wp_footer(); ?>

</body>

</html>