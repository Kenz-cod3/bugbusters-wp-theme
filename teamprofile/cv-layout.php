<?php

/**
 * Shared layout for the on-site CV pages.
 *
 * Each member file (cv-justine.php, cv-john.php, cv-kenneth.php, cv-angel.php)
 * fills in $bb_cv_member and then loads this layout. The design mirrors the
 * printed CV: a black left sidebar with a circular portrait, languages,
 * contact details and skills, plus a white right column for education and
 * projects.
 */

if (!isset($bb_cv_member) || !is_array($bb_cv_member)) {
    return;
}

$bb_cv_member = wp_parse_args($bb_cv_member, array(
    'name'       => '',
    'role'       => '',
    'photo'      => '',
    'languages'  => array(),
    'contact'    => array(),
    'skills'     => array(),
    'education'  => array(),
    'projects'   => array(),
    'portfolio'  => '',
));

// Initials fallback when no photo is available.
if (!function_exists('bb_cv_initials')) {
    function bb_cv_initials($name)
    {
        $parts = preg_split('/\s+/', trim((string) $name));
        $out   = '';
        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }
            $out .= strtoupper(substr($part, 0, 1));
            if (strlen($out) >= 2) {
                break;
            }
        }
        return $out !== '' ? $out : 'BB';
    }
}

// Photo lookup: theme-relative path or ''.
$bb_cv_photo = '';
if ($bb_cv_member['photo'] !== '') {
    foreach (array('/images/team/', '/images/') as $dir) {
        if (file_exists(get_theme_file_path($dir . $bb_cv_member['photo']))) {
            $bb_cv_photo = $dir . $bb_cv_member['photo'];
            break;
        }
    }
}

// Portfolio page this CV belongs to (for the back link).
$bb_cv_back_url = '';
if ($bb_cv_member['portfolio'] !== '' && function_exists('bugbusters_member_url')) {
    $bb_cv_back_url = bugbusters_member_url($bb_cv_member['portfolio']);
}

$bb_cv_icons = array(
    'phone' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z" /></svg>',
    'email' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2" /><path d="m22 6-10 7L2 6" /></svg>',
    'address' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" /></svg>',
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('page-cv'); ?>>
    <?php wp_body_open(); ?>

    <div class="cv-page">

        <header class="cv-topbar">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="cv-topbar-logo" aria-label="BugBusters home">
                <img src="<?php echo esc_url(get_theme_file_uri('/images/bugbusters-logo.png')); ?>" alt="BugBusters Development Team" class="cv-logo-light">
                <img src="<?php echo esc_url(get_theme_file_uri('/images/bugbusters-logoD.png')); ?>" alt="" class="cv-logo-dark" aria-hidden="true">
            </a>

            <div class="cv-topbar-actions">
                <?php if ($bb_cv_back_url !== '') : ?>
                    <a class="cv-topbar-link" href="<?php echo esc_url($bb_cv_back_url); ?>" aria-label="Back to portfolio" title="Portfolio">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5M11 18l-6-6 6-6" />
                        </svg>
                        <span class="cv-btn-label">Portfolio</span>
                    </a>
                <?php endif; ?>
                <button class="cv-print-btn" type="button" onclick="window.print()" aria-label="Print or save this CV as PDF" title="Print / Save PDF">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <path d="M6 14h12v8H6z" />
                    </svg>
                    <span class="cv-btn-label">Print / Save PDF</span>
                </button>
            </div>
        </header>

        <main class="cv-sheet" id="cv">

            <!-- ================= LEFT: portrait + details ================= -->
            <aside class="cv-side">
                <div class="cv-photo">
                    <?php if ($bb_cv_photo !== '') : ?>
                        <img
                            src="<?php echo esc_url(add_query_arg(
                                        'ver',
                                        filemtime(get_theme_file_path($bb_cv_photo)),
                                        get_theme_file_uri($bb_cv_photo)
                                    )); ?>"
                            alt="<?php echo esc_attr($bb_cv_member['name']); ?>">
                    <?php else : ?>
                        <span class="cv-photo-initials"><?php echo esc_html(bb_cv_initials($bb_cv_member['name'])); ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($bb_cv_member['languages'])) : ?>
                    <section class="cv-block">
                        <h2 class="cv-block-title">Language</h2>
                        <ul class="cv-dots">
                            <?php foreach ($bb_cv_member['languages'] as $language) : ?>
                                <li><?php echo esc_html($language); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if (!empty($bb_cv_member['contact'])) : ?>
                    <section class="cv-block">
                        <h2 class="cv-block-title">Contact</h2>
                        <ul class="cv-contact">
                            <?php foreach ($bb_cv_member['contact'] as $item) :
                                $type = isset($item['type']) ? $item['type'] : 'address';
                                $text = isset($item['text']) ? $item['text'] : '';
                                $href = isset($item['href']) ? $item['href'] : '';
                                $icon = isset($bb_cv_icons[$type]) ? $bb_cv_icons[$type] : $bb_cv_icons['address'];
                            ?>
                                <li>
                                    <span class="cv-contact-icon"><?php echo $icon; // trusted inline SVG ?></span>
                                    <?php if ($href !== '') : ?>
                                        <a href="<?php echo esc_url($href); ?>"><?php echo esc_html($text); ?></a>
                                    <?php else : ?>
                                        <span><?php echo esc_html($text); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if (!empty($bb_cv_member['skills'])) : ?>
                    <section class="cv-block">
                        <h2 class="cv-block-title">Skills</h2>
                        <ul class="cv-dots">
                            <?php foreach ($bb_cv_member['skills'] as $skill) : ?>
                                <li><?php echo esc_html($skill); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>
            </aside>

            <!-- ================= RIGHT: education + projects ================= -->
            <div class="cv-main">
                <div class="cv-rule" aria-hidden="true"></div>

                <header class="cv-main-head">
                    <h1 class="cv-name"><?php echo esc_html($bb_cv_member['name']); ?></h1>
                    <?php if ($bb_cv_member['role'] !== '') : ?>
                        <p class="cv-role"><?php echo esc_html($bb_cv_member['role']); ?></p>
                    <?php endif; ?>
                </header>

                <div class="cv-rule" aria-hidden="true"></div>

                <?php if (!empty($bb_cv_member['education'])) : ?>
                    <section class="cv-section">
                        <h2 class="cv-section-title">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
                                <path d="M12 3 1 8l11 5 9-4.1V15h2V8L12 3zm-7 8.2V15c0 2.2 3.1 4 7 4s7-1.8 7-4v-3.8l-7 3.2-7-3.2z" />
                            </svg>
                            Education
                        </h2>

                        <ol class="cv-timeline">
                            <?php foreach ($bb_cv_member['education'] as $edu) : ?>
                                <li>
                                    <div class="cv-tl-head">
                                        <span class="cv-level"><?php echo esc_html(isset($edu['level']) ? $edu['level'] : ''); ?></span>
                                        <?php if (!empty($edu['period'])) : ?>
                                            <span class="cv-period"><?php echo esc_html($edu['period']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($edu['school'])) : ?>
                                        <h3 class="cv-school"><?php echo esc_html($edu['school']); ?></h3>
                                    <?php endif; ?>
                                    <?php if (!empty($edu['note'])) : ?>
                                        <p class="cv-note"><?php echo esc_html($edu['note']); ?></p>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </section>
                <?php endif; ?>

                <div class="cv-rule" aria-hidden="true"></div>

                <?php if (!empty($bb_cv_member['projects'])) : ?>
                    <section class="cv-section">
                        <h2 class="cv-section-title">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
                                <path d="M12 2a5 5 0 0 1 5 5v2.1a7 7 0 1 1-10 0V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v2.6l-1.2.9a5 5 0 1 0 8.4 0L15 9.6V7a3 3 0 0 0-3-3zm-3 3.5h6V9H9V7.5z" />
                            </svg>
                            Projects
                        </h2>

                        <ul class="cv-projects">
                            <?php foreach ($bb_cv_member['projects'] as $project) : ?>
                                <li><?php echo esc_html($project); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <div class="cv-rule" aria-hidden="true"></div>
            </div>

        </main>

        <p class="cv-footnote">
            BugBusters Development Team &middot; Opol Community College &middot;
            Use <strong>Print / Save PDF</strong> to download this CV.
        </p>
    </div>

    <?php if (isset($_GET['print'])) : ?>
        <script>
            window.addEventListener('load', function() {
                setTimeout(function() {
                    window.print();
                }, 400);
            });
        </script>
    <?php endif; ?>

    <?php wp_footer(); ?>

</body>

</html>
