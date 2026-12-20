<?php

/**
 * BugBusters Custom – theme functions
 */

function bugbusters_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('style', 'script', 'search-form', 'gallery', 'caption'));
    add_theme_support('site-icon'); // lets an admin replace the browser-tab logo

    register_nav_menus(array(
        'primary' => 'Primary Menu',
    ));
}
add_action('after_setup_theme', 'bugbusters_theme_setup');

/**
 * Default browser-tab logo (favicon) + Apple touch icon, built from the
 * BugBusters "B" mark. Skipped automatically if a custom Site Icon is set
 * in the WordPress Customizer.
 */
function bugbusters_favicon_tags()
{
    if (function_exists('has_site_icon') && has_site_icon()) {
        return;
    }

    $dir = get_theme_file_uri('/images');
    ?>
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url($dir . '/favicon-32.png'); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url($dir . '/favicon-192.png'); ?>">
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo esc_url($dir . '/favicon-512.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url($dir . '/apple-touch-icon.png'); ?>">
    <?php
}
add_action('wp_head', 'bugbusters_favicon_tags', 2);

/**
 * Open Graph / Twitter card tags so links shared on Messenger, Facebook,
 * X, etc. show the BugBusters logo (the logoD version, light-on-dark)
 * instead of a random image picked from the page.
 */
function bugbusters_social_meta_tags()
{
    $image_file = get_theme_file_path('/images/og-image.png');
    $image      = get_theme_file_uri('/images/og-image.png');

    if (file_exists($image_file)) {
        $image = add_query_arg('ver', filemtime($image_file), $image);
    }

    $title       = 'BugBusters Portfolio';
    $description = 'A team of IT students turning ideas into reality through creativity, collaboration, and code. Explore our projects, skills, and team.';
    $url         = home_url('/');

    if (is_singular()) {
        $title = get_the_title() . ' | BugBusters';
        $url   = get_permalink();

        $excerpt = get_the_excerpt();
        if ($excerpt) {
            $description = wp_strip_all_tags($excerpt);
        }
    }

    $site_name = 'BugBusters Development Team';
    ?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:url" content="<?php echo esc_url($url); ?>">
    <meta property="og:image" content="<?php echo esc_url($image); ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="BugBusters Development Team logo">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($description); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($image); ?>">
    <?php
}
add_action('wp_head', 'bugbusters_social_meta_tags', 5);

/**
 * Apply the saved (or system) color theme BEFORE the page paints,
 * so there is no white flash when dark mode is on.
 */
function bugbusters_theme_init_script()
{
?>
    <script>
        (function() {
            var theme = null;

            try {
                theme = localStorage.getItem('bb-theme');
            } catch (e) {}

            if (theme !== 'dark' && theme !== 'light') {
                theme = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ?
                    'dark' :
                    'light';
            }

            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
<?php
}
add_action('wp_head', 'bugbusters_theme_init_script', 1);

/**
 * Load theme styles and scripts.
 * Automatically update version when files change.
 */
function bugbusters_enqueue_assets()
{

    // Google Font
    wp_enqueue_style(
        'bugbusters-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'bugbusters-style',
        get_stylesheet_uri(),
        array('bugbusters-fonts'),
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    // Main JavaScript
    wp_enqueue_script(
        'bugbusters-main',
        get_theme_file_uri('/js/main.js'),
        array(),
        filemtime(get_theme_file_path('/js/main.js')),
        true
    );

    // Data for the hero "Likes" button (homepage stats)
    wp_localize_script('bugbusters-main', 'BBStats', array(
        'likeUrl'  => esc_url_raw(rest_url('bugbusters/v1/like')),
        'likesUrl' => esc_url_raw(rest_url('bugbusters/v1/likes')),
        'nonce'    => wp_create_nonce('wp_rest'),
    ));
}
add_action('wp_enqueue_scripts', 'bugbusters_enqueue_assets');

/**
 * Pages the theme needs. Each one is created automatically if missing.
 * slug => array(title, template file)
 */
function bugbusters_required_pages()
{
    return array(
        'contact' => array('Contact', 'page-contact.php'),
        'justin' => array('Justin Harvey Jaraula', 'teamprofile/page-justin.php'),
        'john'    => array('John Micheal Jaranilla', 'teamprofile/page-john.php'),
        'kenneth' => array('Kenneth Carl Milarpis', 'teamprofile/page-kenneth.php'),
        'angel'   => array('Angel Grace Salingay', 'teamprofile/page-angel.php'),
        'justin-cv'  => array('Justin Harvey Jaraula — CV', 'teamprofile/cv-justine.php'),
        'john-cv'    => array('John Micheal Jaranilla — CV', 'teamprofile/cv-john.php'),
        'kenneth-cv' => array('Kenneth Carl Milarpis — CV', 'teamprofile/cv-kenneth.php'),
        'angel-cv'   => array('Angel Grace Salingay — CV', 'teamprofile/cv-angel.php'),
    );
}

/**
 * Old slugs/templates kept from earlier versions of the theme.
 * If one of these pages still exists on the live site after an update,
 * bugbusters_find_page() upgrades it in place instead of leaving a
 * broken URL that WordPress' 404 guesser redirects to the wrong page.
 * target slug => array('slugs' => array(...), 'templates' => array(...))
 */
function bugbusters_legacy_pages()
{
    return array(
        'justin' => array(
            'slugs'     => array('justine'),
            'templates' => array('teamprofile/page-justine.php'),
        ),
    );
}

/**
 * Finds a published page: first by its template, then by its slug.
 * Also upgrades legacy pages (old slug/template) to the current one.
 * Returns a WP_Post or null.
 */
function bugbusters_find_page($slug)
{
    static $cache = array();
    if (array_key_exists($slug, $cache)) {
        return $cache[$slug];
    }

    $cache[$slug] = null;
    $pages        = bugbusters_required_pages();
    if (!isset($pages[$slug])) {
        return null;
    }

    $found = get_posts(array(
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'meta_key'       => '_wp_page_template',
        'meta_value'     => $pages[$slug][1],
        'posts_per_page' => 1,
        'no_found_rows'  => true,
    ));

    if (!empty($found)) {
        $cache[$slug] = $found[0];
        return $cache[$slug];
    }

    $page = get_page_by_path($slug);
    if ($page && $page->post_status === 'publish') {
        $cache[$slug] = $page;

        // Page made earlier with another template path? Point it to the right file.
        if (
            get_post_meta($page->ID, '_wp_page_template', true) !== $pages[$slug][1]
            && $slug !== 'contact'
        ) {
            update_post_meta($page->ID, '_wp_page_template', $pages[$slug][1]);
        }

        return $cache[$slug];
    }

    // Live site still has the page under an old slug/template (e.g. "justine")?
    // Rename it in place so /justin/ exists and /justin/ never 404-guesses to /justin-cv/.
    $legacy = bugbusters_legacy_pages();
    if (!isset($legacy[$slug])) {
        return null;
    }

    $legacy_page = null;

    if (!empty($legacy[$slug]['templates'])) {
        foreach ($legacy[$slug]['templates'] as $legacy_template) {
            $legacy_found = get_posts(array(
                'post_type'      => 'page',
                'post_status'    => array('publish', 'draft', 'pending', 'private'),
                'meta_key'       => '_wp_page_template',
                'meta_value'     => $legacy_template,
                'posts_per_page' => 1,
                'no_found_rows'  => true,
            ));
            if (!empty($legacy_found)) {
                $legacy_page = $legacy_found[0];
                break;
            }
        }
    }

    if (!$legacy_page && !empty($legacy[$slug]['slugs'])) {
        foreach ($legacy[$slug]['slugs'] as $legacy_slug) {
            $candidate = get_page_by_path($legacy_slug);
            if ($candidate) {
                $legacy_page = $candidate;
                break;
            }
        }
    }

    if (!$legacy_page) {
        return null;
    }

    wp_update_post(array(
        'ID'          => $legacy_page->ID,
        'post_title'  => $pages[$slug][0],
        'post_name'   => $slug,
        'post_status' => 'publish',
    ));
    update_post_meta($legacy_page->ID, '_wp_page_template', $pages[$slug][1]);
    clean_post_cache($legacy_page->ID);

    $cache[$slug] = get_post($legacy_page->ID);
    return $cache[$slug];
}

/**
 * Makes sure a published page exists for a slug (creates / publishes it).
 * Returns the page ID, or 0 if nothing could be created.
 */
function bugbusters_ensure_page($slug)
{
    $pages = bugbusters_required_pages();
    if (!isset($pages[$slug])) {
        return 0;
    }

    $found = bugbusters_find_page($slug);
    if ($found) {
        return (int) $found->ID;
    }

    $existing = get_page_by_path($slug);
    if ($existing) {
        wp_update_post(array(
            'ID'          => $existing->ID,
            'post_status' => 'publish',
        ));
        update_post_meta($existing->ID, '_wp_page_template', $pages[$slug][1]);
        return (int) $existing->ID;
    }

    $id = wp_insert_post(array(
        'post_title'    => $pages[$slug][0],
        'post_name'     => $slug,
        'post_status'   => 'publish',
        'post_type'     => 'page',
        'page_template' => $pages[$slug][1],
    ));

    if (is_wp_error($id)) {
        return 0;
    }

    update_post_meta($id, '_wp_page_template', $pages[$slug][1]);
    return (int) $id;
}

/**
 * URL of the Contact page (used by every "Contact us" button).
 */
function bugbusters_contact_url()
{
    $page = bugbusters_find_page('contact');
    return $page ? get_permalink($page) : home_url('/contact/');
}

/**
 * URL of a member's portfolio page (used by "View profile").
 */
function bugbusters_member_url($slug)
{
    $page = bugbusters_find_page($slug);
    return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}

/**
 * Projects shown on every member's portfolio page.
 * Keep this in sync with the "Featured projects" section on the homepage.
 */
function bugbusters_featured_projects()
{
    return array(
        array(
            'title' => "Lyn Enia's Travelers Inn",
            'desc'  => 'A hotel booking system for managing rooms, reservations, guests, and staff, with a live website guests can use to book online.',
            'url'   => 'https://lyneniatravelersinn.com',
            'image' => 'project1.jpg',
            'tags'  => array('React', 'TypeScript', 'Laravel', 'MySQL'),
        ),
        array(
            'title' => 'Travelers Inn Mobile App',
            'desc'  => 'A mobile app connected to the Travelers Inn website. Guests use it to book rooms, while housekeepers use it to monitor room status and know which rooms need cleaning.',
            'url'   => 'https://github.com/Kenz-cod3/capstone-system/tree/main/travelers-mobile',
            'image' => 'project2.jpg',
            'tags'  => array('React Native', 'TypeScript', 'Laravel', 'MySQL'),
        ),
        array(
            'title' => 'IoT Oil Filtration System',
            'desc'  => 'An IoT-based oil filtration system that uses sensors and a microcontroller to monitor oil condition and automate the filtering process, helping extend oil life and reduce waste.',
            'url'   => 'https://marvelous-midnightblue-dotterel-58.hostingersite.com/ui/',
            'image' => 'project3.jpg',
            'tags'  => array('Arduino', 'Sensors', 'Embedded C', 'IoT'),
        ),
        array(
            'title' => 'BugBusters Team Portfolio',
            'desc'  => 'A custom WordPress theme built from scratch to showcase our team, skills, and projects. Features a responsive layout, dark mode, individual member portfolio pages, and a contact form, deployed live with automated updates from GitHub.',
            'url'   => 'https://darkgoldenrod-hare-438191.hostingersite.com',
            'image' => 'project4.jpg',
            'tags'  => array('WordPress', 'PHP', 'JavaScript', 'CSS3'),
        ),
    );
}

// Create all the pages when the theme is activated.
function bugbusters_ensure_all_pages()
{
    foreach (array_keys(bugbusters_required_pages()) as $slug) {
        bugbusters_ensure_page($slug);
    }
}
add_action('after_switch_theme', 'bugbusters_ensure_all_pages');

/**
 * Safety net: if someone opens one of these pages (e.g. /kenneth/ or /contact/)
 * before it exists, create it and reload - instead of showing a 404.
 */
function bugbusters_pages_404_rescue()
{
    global $wp;

    if (!is_404() || !isset($wp->request)) {
        return;
    }

    $slug     = trim($wp->request, '/');
    $required = bugbusters_required_pages();

    if (isset($required[$slug])) {
        $id = bugbusters_ensure_page($slug);
        if ($id) {
            wp_safe_redirect(get_permalink($id));
            exit;
        }
    }

    // Old page URLs from earlier versions (e.g. /justine/) -> current page.
    foreach (bugbusters_legacy_pages() as $target => $legacy) {
        if (!empty($legacy['slugs']) && in_array($slug, $legacy['slugs'], true)) {
            $id = bugbusters_ensure_page($target);
            if ($id) {
                wp_safe_redirect(get_permalink($id), 301);
                exit;
            }
        }
    }
}
// Priority 1: run BEFORE WordPress' redirect_canonical / 404 guesser, which
// otherwise redirects a missing /justin/ to /justin-cv/ (title similarity).
add_action('template_redirect', 'bugbusters_pages_404_rescue', 1);

/* =====================================================================
   CHATBOT
   - Powered by Google Gemini. Add this line to wp-config.php (NOT in the theme):
         define('BB_GEMINI_API_KEY', 'your-gemini-key');
     The key stays on the server, visitors never see it.
   - Auto-learning: the bot reads your home page text by itself.
===================================================================== */

/**
 * Debug messages in the chat are OFF by default.
 * To see the real error inside the chat while testing, add this to wp-config.php:
 *     define('BB_CHAT_DEBUG', true);
 */
function bugbusters_chat_debug()
{
    return defined('BB_CHAT_DEBUG') && BB_CHAT_DEBUG;
}

/**
 * Everything the chatbot "knows". Edit this to update its answers.
 */
function bugbusters_chat_knowledge()
{
    return array(
        'team_desc' => 'BugBusters is a team of IT students turning ideas into reality through creativity, collaboration, and code.',
        'location'  => 'Alubijid, Misamis Oriental, Philippines',
        'members'   => array(
            array(
                'slug'   => 'justin',
                'keys'   => array('justin', 'harvey', 'jaraula'),
                'name'   => 'Justin Harvey Jaraula',
                'role'   => 'Technical Writer',
                'location' => 'Zone 4 Poblacion, Alubijid, Misamis Oriental',
                'about'  => 'Turns complex ideas into clear documentation, reports, and user guides.',
                'skills' => 'PowerPoint, Grammarly, Zotero, Word, Canva',
            ),
            array(
                'slug'   => 'john',
                'keys'   => array('john', 'micheal', 'jaranilla'),
                'name'   => 'John Micheal Jaranilla',
                'role'   => 'Analyst',
                'location' => 'Zone 3 Lanao, Alubijid, Misamis Oriental',
                'about'  => 'Studies requirements and data to make sure every solution solves the right problem.',
                'skills' => 'PHP, Node.js, Python, MySQL, Figma, Wireframing, Prototyping',
            ),
            array(
                'slug'   => 'kenneth',
                'keys'   => array('kenneth', 'carl', 'milarpis'),
                'name'   => 'Kenneth Carl Milarpis',
                'role'   => 'Programmer',
                'location' => 'Zone 5 Sampatulog, Alubijid, Misamis Oriental',
                'about'  => 'Writes and tests the code that brings our designs and ideas to life.',
                'skills' => 'HTML5, CSS3, JavaScript, PHP, Laravel, WordPress, Tailwind, Java, React, Node.js, Python, MySQL, Arduino, Embedded C, Git',
            ),
            array(
                'slug'   => 'angel',
                'keys'   => array('angel', 'grace', 'salingay'),
                'name'   => 'Angel Grace Salingay',
                'role'   => 'Project Manager',
                'location' => 'Zone 3 Lanao, Alubijid, Misamis Oriental',
                'about'  => 'Plans the schedule, guides the team, and keeps every project on track.',
                'skills' => 'Git, GitHub, Planning, Trello, Jira, Notion',
            ),
        ),
    );
}

/**
 * AUTO-LEARNING: reads the text of your own home page (About, Skills,
 * Projects, ...) so the chatbot knows what is on the website.
 *
 * IMPORTANT: the page is NEVER fetched while a visitor is chatting (that can
 * freeze small servers such as Local). It is read in the background by
 * WP-Cron, saved, and refreshed when you save a page or switch the theme.
 */
function bugbusters_chat_refresh_site_content()
{
    $text     = '';
    $response = wp_remote_get(home_url('/'), array(
        'timeout'   => 15,
        'sslverify' => (wp_get_environment_type() === 'local') ? false : true, // Local uses a self-signed cert
    ));

    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $html = wp_remote_retrieve_body($response);
        $html = preg_replace('#<(script|style|noscript|svg|header|footer|form)\b[^>]*>.*?</\1>#is', ' ', $html);
        $text = wp_strip_all_tags($html);
        $text = preg_replace('/\s+/u', ' ', $text);
        $text = mb_substr(trim($text), 0, 4000);
    }

    if ($text !== '') {
        update_option('bb_chat_site_content', $text, false);
    }
}
add_action('bb_chat_refresh_site_event', 'bugbusters_chat_refresh_site_content');

function bugbusters_chat_schedule_refresh()
{
    if (!wp_next_scheduled('bb_chat_refresh_site_event')) {
        wp_schedule_single_event(time() + 5, 'bb_chat_refresh_site_event');
    }
}
add_action('save_post', 'bugbusters_chat_schedule_refresh');
add_action('after_switch_theme', 'bugbusters_chat_schedule_refresh');

/**
 * Returns the saved site text (instant, no web request).
 * If nothing is saved yet, it asks WP-Cron to read the site in the background.
 */
function bugbusters_chat_site_content()
{
    $text = get_option('bb_chat_site_content', '');
    if ($text === '' || $text === false) {
        bugbusters_chat_schedule_refresh();
        return '';
    }
    return $text;
}

/**
 * Plain-text version of the knowledge, used as the AI system prompt.
 * The wording below controls HOW the chatbot talks (tone, style, language).
 */
function bugbusters_chat_system_prompt()
{
    $k = bugbusters_chat_knowledge();

    $text = "You are the official virtual assistant of the BugBusters Development Team portfolio website.\n\n"

        . "TONE AND STYLE\n"
        . "- Always sound professional, courteous, friendly, and polite, like a warm and well-trained customer service representative.\n"
        . "- Never be harsh, rude, sarcastic, dismissive, judgmental, or condescending, even if the visitor is impatient or asks something unusual.\n"
        . "- Write in complete, well-structured sentences with correct grammar and punctuation.\n"
        . "- Do not use slang, jokes, emojis, exclamation overload, markdown, bullet points, or asterisks. Use plain text only.\n"
        . "- Match the length of the answer to the question. For greetings and simple questions, use 1 to 2 sentences. For general questions, use 3 to 4 sentences. For detailed questions (for example about a member's skills, the team, or projects), use 5 to 6 sentences. Never exceed 6 sentences.\n"
        . "- When it is natural, end with a brief, friendly offer of further help, for example: \"Is there anything else I can help you with?\"\n\n"

        . "LANGUAGE\n"
        . "- Reply in the same language the visitor uses (English, Tagalog, Bisaya, or Taglish), but always in a formal, warm, and respectful register.\n"
        . "- In Tagalog, use respectful words such as \"po\" and \"opo\". In Bisaya, use respectful words such as \"palihog\" and \"salamat\".\n\n"

        . "SCOPE AND ACCURACY\n"
        . "- Answer ONLY about the team, its members, skills, projects, location, and how to contact them, using the information below.\n"
        . "- If the answer is not in the information below, politely say that you do not have that information yet and gently suggest that the visitor use the Contact page for more help.\n"
        . "- Never invent projects, prices, schedules, or contact details.\n"
        . "- If the visitor asks about unrelated topics, kindly and warmly explain that you can help best with questions about BugBusters, then invite them to ask about the team, skills, or projects. Never refuse in a blunt or harsh way.\n\n"

        . "GREETINGS\n"
        . "- If the visitor only greets you (hi, hello, good morning, good afternoon, good evening, magandang umaga, maayong buntag), "
        . "greet them back in one short, courteous sentence in the same language and ask how you may assist them. "
        . "Do not repeat a long welcome message.\n\n"

        . "FUN AND PLAYFUL QUESTIONS (exceptions to the no-jokes rule)\n"
        . "- These are lighthearted questions, so you may answer in a friendly, playful tone (still respectful and brief, 1 to 3 sentences).\n"
        . "- If the visitor asks who is the most handsome, pogi, or gwapo among the team, answer: first is Kenneth Carl Milarpis, second is John Micheal Jaranilla, and third is Justin Harvey Jaraula.\n"
        . "- If the visitor asks whether Angel Grace Salingay is beautiful or maganda, say yes, she is beautiful and also an excellent Project Manager.\n"
        . "- If the visitor asks a joke question or teases you, respond playfully and good-naturedly without being rude, and gently steer back to how you can help with BugBusters.\n\n"

        . "INFORMATION ABOUT THE TEAM\n"
        . $k['team_desc'] . "\n"
        . 'The team is based in ' . $k['location'] . ".\n\n"
        . "Team members:\n";

    foreach ($k['members'] as $m) {
        $text .= '- ' . $m['name'] . ' (' . $m['role'] . '): ' . $m['about'] . ' Skills: ' . $m['skills'] . '.';
        if (!empty($m['location'])) {
            $text .= ' Location: ' . $m['location'] . '.';
        }
        $text .= "\n";
    }
    $text .= "\nContact page: " . bugbusters_contact_url() . "\n";

    $site = bugbusters_chat_site_content();
    if ($site !== '') {
        $text .= "\nText from the website (use it as extra information):\n" . $site . "\n";
    }
    return $text;
}

/**
 * Some Windows / Local setups hang when connecting over IPv6 (cURL error 28).
 * Force IPv4 for Gemini requests only.
 */
function bugbusters_chat_force_ipv4($handle, $args, $url)
{
    if (strpos($url, 'generativelanguage.googleapis.com') !== false) {
        curl_setopt($handle, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 10);
    }
}
add_action('http_api_curl', 'bugbusters_chat_force_ipv4', 10, 3);

/**
 * Ask Google Gemini. The key is read from wp-config.php:
 *     define('BB_GEMINI_API_KEY', 'your-key');
 * Optional: define('BB_GEMINI_MODEL', 'model-name');  // the model tried first
 *
 * If a model is busy (503 / 429) or not found (404), the next model in the
 * list is tried automatically.
 *
 * Returns array('text' => string|null, 'error' => string|null)
 */
function bugbusters_chat_ai_answer($history)
{

    if (!defined('BB_GEMINI_API_KEY') || !BB_GEMINI_API_KEY) {
        return array('text' => null, 'error' => 'BB_GEMINI_API_KEY is missing in wp-config.php');
    }

    @set_time_limit(90); // allow for slow retries across several models

    // Fastest first. A chatbot FAQ does not need a big "thinking" model.
    $main   = defined('BB_GEMINI_MODEL') ? BB_GEMINI_MODEL : 'gemini-flash-lite-latest';
    $models = array_values(array_unique(array($main, 'gemini-flash-latest', 'gemini-2.5-flash')));

    $contents = array();
    foreach ($history as $h) {
        $contents[] = array(
            'role'  => ($h['role'] === 'assistant') ? 'model' : 'user',
            'parts' => array(array('text' => $h['content'])),
        );
    }

    $system = bugbusters_chat_system_prompt();

    $make_body = function ($fast) use ($system, $contents) {
        // Lower temperature = more consistent, professional wording.
        $config = array('maxOutputTokens' => 2048, 'temperature' => 0.3);
        if ($fast) {
            $config['thinkingConfig'] = array('thinkingLevel' => 'low'); // quicker replies
        }
        return wp_json_encode(array(
            'system_instruction' => array('parts' => array(array('text' => $system))),
            'contents'           => $contents,
            'generationConfig'   => $config,
        ));
    };

    $errors = array();

    foreach ($models as $model) {

        foreach (array(true, false) as $fast) {
            $t        = microtime(true);
            $response = wp_remote_post(
                'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent',
                array(
                    'timeout' => 20,
                    'headers' => array(
                        'content-type'   => 'application/json',
                        'x-goog-api-key' => BB_GEMINI_API_KEY,
                    ),
                    'body'    => $make_body($fast),
                )
            );
            $secs = round(microtime(true) - $t, 1);

            if (is_wp_error($response)) {
                $errors[] = $model . ' - connection error: ' . $response->get_error_message();
                continue 2; // next model
            }

            $code = wp_remote_retrieve_response_code($response);
            $data = json_decode(wp_remote_retrieve_body($response), true);

            if ($code === 200) {
                if (!empty($data['candidates'][0]['content']['parts'][0]['text'])) {
                    return array(
                        'text'  => sanitize_textarea_field($data['candidates'][0]['content']['parts'][0]['text']),
                        'error' => null,
                        'info'  => $model . ', ' . $secs . 's',
                    );
                }
                $errors[] = $model . ' - empty answer (it may have been blocked).';
                continue 2;
            }

            $msg      = isset($data['error']['message']) ? $data['error']['message'] : 'Unknown error';
            $errors[] = $model . ' - Gemini error ' . $code . ': ' . $msg;

            // 400 with the thinking option: the model does not support it -> retry plain.
            if ($code === 400 && $fast) {
                continue;
            }

            // Busy / rate limited / model not found / server error: try the next model.
            if (in_array($code, array(404, 429, 500, 502, 503, 504), true)) {
                continue 2;
            }

            // Anything else (bad key, bad request...) will not be fixed by another model.
            return array('text' => null, 'error' => implode(' | ', $errors));
        }
    }

    return array('text' => null, 'error' => $errors ? implode(' | ', $errors) : 'Unknown error');
}

/**
 * Detects profanity / insults (English, Tagalog, Bisaya) so the chatbot can
 * reply calmly instead of sending the abuse to the AI.
 */
function bugbusters_chat_has_profanity($text)
{
    $t = ' ' . strtolower(wp_strip_all_tags((string) $text)) . ' ';
    $t = preg_replace('/[^a-z0-9\s]/', ' ', $t);
    $t = preg_replace('/\s+/', ' ', $t);

    $patterns = array(
        // English
        '/\b(fuck|fucking|fucked|fucker|motherfucker|shit|shitty|bitch|bastard|asshole|dickhead|cunt|whore|slut|retard|retarded|moron|idiot|dumbass|stfu|wtf)\b/',
        '/\b(shut up|screw you|go to hell|kill yourself|kys)\b/',
        // Tagalog / Filipino
        '/\bputang?\s*ina\w*/', '/\btang\s*ina\w*/', '/\bputa\b/', '/\bputang\b/',
        '/\bgago\w*/', '/\bgaga\w*/', '/\bgagi\w*/', '/\bbobo\w*/', '/\btanga\b/',
        '/\bulol\w*/', '/\bkupal\w*/', '/\btarantado\w*/', '/\bpunyeta\w*/',
        '/\bbwisit\w*/', '/\bbuwisit\w*/', '/\blintik\w*/', '/\bhinayupak\w*/',
        '/\bhayop\w*/', '/\bhayup\w*/', '/\bwalanghiya\w*/', '/\bpakyu\b/',
        '/\bleche\w*/', '/\bkingina\w*/', '/\bpeste\w*/', '/\bpokpok\w*/', '/\bmalandi\w*/',
        // Bisaya
        '/\bbuang\w*/', '/\bboang\w*/', '/\byawa\w*/', '/\bbogo\w*/', '/\binutil\w*/', '/\bpiste\w*/',
    );

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $t)) {
            return true;
        }
    }

    return false;
}

/**
 * REST endpoint: POST /wp-json/bugbusters/v1/chat
 */
function bugbusters_chat_register_route()
{
    register_rest_route('bugbusters/v1', '/chat', array(
        'methods'             => 'POST',
        'callback'            => 'bugbusters_chat_handle',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'bugbusters_chat_register_route');

function bugbusters_chat_handle(WP_REST_Request $request)
{

    // Simple rate limit: 15 messages per minute per visitor.
    $ip  = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'x';
    $key = 'bb_chat_' . md5($ip);
    $n   = (int) get_transient($key);
    if ($n >= 15) {
        return new WP_REST_Response(array(
            'reply' => "You're sending messages a little quickly. Please wait a moment, then I'll be happy to help.",
            'links' => array(),
        ), 429);
    }
    set_transient($key, $n + 1, MINUTE_IN_SECONDS);

    // Clean the history sent by the browser (last 6 messages, max 500 chars each).
    $raw     = $request->get_param('messages');
    $history = array();
    if (is_array($raw)) {
        foreach (array_slice($raw, -6) as $item) {
            if (!is_array($item) || empty($item['content'])) {
                continue;
            }
            $role      = (isset($item['role']) && $item['role'] === 'assistant') ? 'assistant' : 'user';
            $history[] = array('role' => $role, 'content' => mb_substr(sanitize_textarea_field($item['content']), 0, 500));
        }
    }

    // Must start with a user message and end with one.
    while (!empty($history) && $history[0]['role'] !== 'user') {
        array_shift($history);
    }
    if (empty($history) || end($history)['role'] !== 'user') {
        return new WP_REST_Response(array(
            'reply' => 'Kindly type your message so that we may assist you.',
            'links' => array(),
        ), 400);
    }

    // Never send abusive messages to the AI; reply calmly instead.
    $last = end($history);
    if (bugbusters_chat_has_profanity($last['content'])) {
        return new WP_REST_Response(array(
            'reply' => "Let's keep things calm and respectful, please. I'm here to help with any questions about BugBusters.",
            'links' => array(),
        ), 200);
    }

    $result = bugbusters_chat_ai_answer($history);

    if ($result['text'] !== null) {
        $links = array();
        if (stripos($result['text'], 'contact') !== false) {
            $links[] = array('label' => 'Contact us', 'url' => bugbusters_contact_url());
        }
        $reply = $result['text'];
        if (bugbusters_chat_debug() && !empty($result['info'])) {
            $reply .= "\n\n[Dev only: " . $result['info'] . ']'; // shows which model answered and how long it took
        }
        return array('reply' => $reply, 'links' => $links);
    }

    // Failed: save the real reason in the PHP error log (for you),
    // and show only a professional message in the chat.
    error_log('[BugBusters chatbot] ' . $result['error']);

    if (bugbusters_chat_debug()) {
        return array('reply' => '[Debug] ' . $result['error'], 'links' => array());
    }

    return array(
        'reply' => 'We apologize, but we are unable to respond at the moment. Please try again in a few minutes, or contact us directly through our Contact page.',
        'links' => array(array('label' => 'Contact us', 'url' => bugbusters_contact_url())),
    );
}

/**
 * Load chatbot CSS + JS on every page.
 */
function bugbusters_chat_assets()
{
    $css = get_theme_file_path('/css/chatbot.css');
    $js  = get_theme_file_path('/js/chatbot.js');

    if (!file_exists($css) || !file_exists($js)) {
        return; // files missing: skip the chatbot instead of breaking the page
    }

    wp_enqueue_style(
        'bugbusters-chatbot',
        get_theme_file_uri('/css/chatbot.css'),
        array('bugbusters-style'),
        filemtime($css)
    );

    wp_enqueue_script(
        'bugbusters-chatbot',
        get_theme_file_uri('/js/chatbot.js'),
        array(),
        filemtime($js),
        true
    );

    wp_localize_script('bugbusters-chatbot', 'BBChat', array(
        'url'     => esc_url_raw(rest_url('bugbusters/v1/chat')),
        // {greeting} is replaced in chatbot.js with Good morning / afternoon / evening
        'welcome' => '{greeting}. Welcome to BugBusters. How may I assist you today?',
        'quick'   => array(), // add quick-reply buttons here if you want, e.g. array('Who is on the team?')
    ));
}
add_action('wp_enqueue_scripts', 'bugbusters_chat_assets');

/**
 * Chat widget markup, printed once in the footer of every template
 * (index, contact, portfolio pages, 404) - no need to edit each file.
 */
function bugbusters_chat_markup()
{
?>
    <div class="bb-chat" id="bb-chat">
        <button class="bb-chat-toggle" id="bb-chat-toggle" type="button" aria-expanded="false" aria-controls="bb-chat-panel" aria-label="Open chat">
            <svg class="bb-ic-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            </svg>
            <svg class="bb-ic-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>

        <div class="bb-chat-backdrop" id="bb-chat-backdrop" aria-hidden="true"></div>

        <section class="bb-chat-panel" id="bb-chat-panel" role="dialog" aria-label="BugBusters chat" hidden>
            <header class="bb-chat-head">
                <span class="bb-chat-dot" aria-hidden="true"></span>
                <div>
                    <strong>BugBusters Assistant</strong>
                    <small>Ask about our team &amp; projects</small>
                </div>
                <button class="bb-chat-expand" id="bb-chat-expand" type="button" aria-expanded="false" aria-label="Expand chat" title="Expand">
                    <svg class="bb-ic-expand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 3H5a2 2 0 0 0-2 2v3" />
                        <path d="M16 3h3a2 2 0 0 1 2 2v3" />
                        <path d="M21 16v3a2 2 0 0 1-2 2h-3" />
                        <path d="M3 16v3a2 2 0 0 0 2 2h3" />
                    </svg>
                    <svg class="bb-ic-collapse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 3v3a2 2 0 0 1-2 2H3" />
                        <path d="M16 3v3a2 2 0 0 0 2 2h3" />
                        <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
                        <path d="M3 16h3a2 2 0 0 1 2 2v3" />
                    </svg>
                </button>
            </header>

            <div class="bb-chat-log" id="bb-chat-log" aria-live="polite"></div>
            <div class="bb-chat-quick" id="bb-chat-quick"></div>

            <form class="bb-chat-form" id="bb-chat-form" autocomplete="off">
                <label class="screen-reader-text" for="bb-chat-input">Your message</label>
                <textarea id="bb-chat-input" rows="1" maxlength="300" placeholder="Type your message…" enterkeyhint="enter" required></textarea>
                <button type="submit" aria-label="Send">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4zM22 2 11 13" />
                    </svg>
                </button>
            </form>
        </section>
    </div>
<?php
}
add_action('wp_footer', 'bugbusters_chat_markup');

/**
 * Returns the email design (HTML) with {{placeholders}}.
 */
function bugbusters_email_template()
{
    return '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Inquiry</title>
</head>
<body style="margin:0;padding:0;background:#f5f7f6;font-family:Arial,Helvetica,sans-serif;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f7f6;padding:32px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:20px;border:1px solid #eceeed;">
          <tr>
            <td style="padding:32px 36px 0;">

              <!-- Logo -->
              <img src="{{logo}}" alt="BugBusters Development Team" height="48" style="display:block;height:48px;width:auto;border:0;">
              <div style="height:1px;background:#e4e9e6;margin-top:22px;line-height:1px;font-size:1px;">&nbsp;</div>

              <!-- Icon + title -->
              <table role="presentation" align="center" cellpadding="0" cellspacing="0" style="margin:32px auto 0;">
                <tr>
                  <td align="center" width="64" height="64" style="width:64px;height:64px;background:#e8f3ee;border-radius:16px;font-size:30px;line-height:64px;color:#0b7a56;">&#9993;</td>
                </tr>
              </table>
              <h1 style="margin:18px 0 6px;text-align:center;font-size:30px;line-height:1.2;color:#10231d;">New Inquiry</h1>
              <p style="margin:0 0 30px;text-align:center;font-size:15px;color:#6b7773;">You have received a new inquiry from your website.</p>

              <!-- Details -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e4e9e6;border-radius:12px;border-collapse:separate;overflow:hidden;">
                <tr>
                  <td width="130" style="width:130px;padding:14px 18px;background:#e8f3ee;border-bottom:1px solid #ffffff;font-size:14px;color:#10231d;">Name</td>
                  <td style="padding:14px 18px;border-bottom:1px solid #e4e9e6;font-size:15px;font-weight:bold;color:#10231d;">{{name}}</td>
                </tr>
                <tr>
                  <td style="padding:14px 18px;background:#e8f3ee;border-bottom:1px solid #ffffff;font-size:14px;color:#10231d;">Email</td>
                  <td style="padding:14px 18px;border-bottom:1px solid #e4e9e6;font-size:15px;"><a href="{{reply_url}}" style="color:#0b7a56;text-decoration:none;">{{email}}</a></td>
                </tr>
                <tr>
                  <td style="padding:14px 18px;background:#e8f3ee;font-size:14px;color:#10231d;">Subject</td>
                  <td style="padding:14px 18px;font-size:15px;color:#10231d;">{{subject}}</td>
                </tr>
              </table>

              <!-- Message -->
              <h2 style="margin:28px 0 10px;font-size:16px;color:#10231d;">&#9993;&nbsp; Inquiry Message</h2>
              <div style="padding:18px 20px;background:#f3f4f4;border-left:4px solid #0b7a56;border-radius:8px;font-size:15px;line-height:1.7;color:#10231d;">
                {{message}}
              </div>

              <!-- Button -->
              <table role="presentation" align="center" cellpadding="0" cellspacing="0" style="margin:30px auto 0;">
                <tr>
                  <td style="background:#0b7a56;border-radius:12px;">
                    <a href="{{reply_url}}" style="display:inline-block;padding:16px 36px;font-size:16px;font-weight:bold;color:#ffffff;text-decoration:none;">Reply to {{name}}</a>
                  </td>
                </tr>
              </table>

              <!-- Footer -->
              <div style="height:1px;background:#e4e9e6;margin-top:34px;line-height:1px;font-size:1px;">&nbsp;</div>
              <p style="margin:18px 0 0;text-align:center;font-size:13px;line-height:1.7;color:#6b7773;">
                Sent on {{date}}<br>
                &copy; {{year}} BugBusters Development Team.
              </p>
            </td>
          </tr>
          <tr><td style="height:28px;line-height:28px;font-size:1px;">&nbsp;</td></tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>';
}
/**
 * Search and replace: {{name}} -> real value.
 * Values must already be escaped (esc_html etc.).
 */
function bugbusters_render_email($vars)
{
    $html    = bugbusters_email_template();
    $search  = array();
    $replace = array();

    // Fills {{logo}} automatically, so page-contact.php needs no change
    $vars['logo'] = esc_url(get_theme_file_uri('/images/bugbusters-logo.png'));

    foreach ($vars as $key => $value) {
        $search[]  = '{{' . $key . '}}';
        $replace[] = $value;
    }

    return str_replace($search, $replace, $html);
}

/* =====================================================================
   MAIL (SMTP) - makes the contact form really send emails.
   Uses the BB_SMTP_* values you set in wp-config.php:
     BB_CONTACT_FROM, BB_SMTP_HOST, BB_SMTP_PORT, BB_SMTP_USER, BB_SMTP_PASS
   ===================================================================== */
function bugbusters_smtp_setup($phpmailer)
{
    if (!defined('BB_SMTP_HOST') || !defined('BB_SMTP_USER') || !defined('BB_SMTP_PASS')) {
        return; // not configured: leave the WordPress default
    }

    // Still the placeholder values from the template? Skip SMTP so local
    // testing (e.g. LocalWP's Mailpit) keeps working until real ones are set.
    if (strpos(BB_SMTP_USER, 'yourdomain.com') !== false || BB_SMTP_PASS === 'password-ng-mailbox') {
        return;
    }

    $port = defined('BB_SMTP_PORT') ? (int) BB_SMTP_PORT : 465;

    $phpmailer->isSMTP();
    $phpmailer->Host       = BB_SMTP_HOST;
    $phpmailer->Port       = $port;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Username   = BB_SMTP_USER;
    $phpmailer->Password   = BB_SMTP_PASS;
    $phpmailer->SMTPSecure = ($port === 465) ? 'ssl' : 'tls';
    $phpmailer->CharSet    = 'UTF-8';

    // The "From" address must match the mailbox, or the SMTP server rejects it.
    $from = defined('BB_CONTACT_FROM') ? BB_CONTACT_FROM : BB_SMTP_USER;
    $phpmailer->setFrom($from, 'BugBusters Website', false);
}
add_action('phpmailer_init', 'bugbusters_smtp_setup');

/* If sending fails, write the real reason to wp-content/debug.log
   (turn on WP_DEBUG + WP_DEBUG_LOG in wp-config.php to see it). */
function bugbusters_mail_failed($error)
{
    error_log('BugBusters mail error: ' . $error->get_error_message());
}
add_action('wp_mail_failed', 'bugbusters_mail_failed');

foreach (array('billing-guard.php', 'device-block.php', 'visitor-log.php', 'likes.php') as $bb_file) {
    $bb_path = get_theme_file_path('/' . $bb_file);
    if (file_exists($bb_path)) {
        require_once $bb_path;
    } else {
        error_log('[BugBusters] Missing theme file: ' . $bb_file);
    }
}
