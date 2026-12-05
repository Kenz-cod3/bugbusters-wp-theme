<?php
/**
 * 404 template - shown when a page is not found.
 * This page is intentionally minimal: the floating pill navbar is hidden and
 * the footer is not rendered, so the error message stands alone.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('page-404'); ?>>
    <?php wp_body_open(); ?>

    <a class="skip-link" href="#main">Skip to content</a>

    <!-- FLOATING PILL HEADER (links go back to the home page sections) -->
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

            <nav class="main-nav" id="primary-nav" aria-label="Primary">
                <a href="<?php echo esc_url(home_url('/#home')); ?>">Home</a>
                <a href="<?php echo esc_url(home_url('/#about')); ?>">About</a>
                <a href="<?php echo esc_url(home_url('/#skills')); ?>">Our Skill</a>
                <a href="<?php echo esc_url(home_url('/#team')); ?>">Team</a>
                <a href="<?php echo esc_url(home_url('/#projects')); ?>">Projects</a>
                <a href="<?php echo esc_url(bugbusters_contact_url()); ?>" class="nav-button">Contact us</a>
            </nav>

            <div class="nav-actions">
                <span class="nav-divider" aria-hidden="true"></span>

                <button
                    class="theme-toggle"
                    id="theme-toggle"
                    type="button"
                    aria-label="Switch to dark mode"
                    aria-pressed="false"
                    title="Toggle dark mode">
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
                    </svg>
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

        <section class="error-page">
            <div class="container error-content">

                <div class="error-code" aria-hidden="true">404</div>

                <h1>Page not found</h1>

                <p>
                    Sorry, the page you are looking for does not exist or may have been moved.
                    Let's get you back on track.
                </p>

                <div class="hero-buttons">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">Back to home</a>
                    <button type="button" class="btn-secondary" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '<?php echo esc_js(home_url('/')); ?>'; }">Go back</button>
                </div>

            </div>
        </section>

    </main>

    <?php wp_footer(); ?>

</body>

</html>