<?php

/**
 * BugBusters - Page likes
 * ------------------------------------------------------------------
 * Stores one like per visitor (hashed IP + browser, never the raw
 * address) in the {prefix}bb_likes table, and exposes two endpoints:
 *
 *   GET  /wp-json/bugbusters/v1/likes  -> { count, liked }
 *   POST /wp-json/bugbusters/v1/like   -> toggle, returns { count, liked }
 *
 * The homepage hero stat reads the total with bugbusters_likes_count().
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BB_LIKES_DB_VERSION', '1');

function bugbusters_likes_table()
{
    global $wpdb;
    return $wpdb->prefix . 'bb_likes';
}

/* ---------- 1. Create / upgrade the table ---------- */
function bugbusters_likes_install()
{
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $table   = bugbusters_likes_table();
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        visitor_hash CHAR(64) NOT NULL DEFAULT '',
        created_at DATETIME NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY visitor_hash (visitor_hash)
    ) $charset;";

    dbDelta($sql);

    update_option('bb_likes_db_version', BB_LIKES_DB_VERSION);
}
add_action('after_switch_theme', 'bugbusters_likes_install');

// Also creates / upgrades the table automatically (no need to re-activate the theme).
function bugbusters_likes_maybe_install()
{
    if (get_option('bb_likes_db_version') !== BB_LIKES_DB_VERSION) {
        bugbusters_likes_install();
    }
}
add_action('init', 'bugbusters_likes_maybe_install');

/* ---------- 2. Visitor identity (never stores the raw IP) ---------- */
function bugbusters_likes_visitor_hash()
{
    static $hash = null;
    if ($hash !== null) {
        return $hash;
    }

    $ip = function_exists('bugbusters_visits_get_ip')
        ? bugbusters_visits_get_ip()
        : (isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '');
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '';

    $hash = hash('sha256', $ip . '|' . $ua . '|' . wp_salt('auth'));
    return $hash;
}

/* ---------- 3. Read helpers ---------- */
function bugbusters_likes_count($fresh = false)
{
    global $wpdb;

    $cache_key = 'bb_likes_count';
    if (!$fresh) {
        $cached = get_transient($cache_key);
        if ($cached !== false) {
            return (int) $cached;
        }
    }

    $table = bugbusters_likes_table();
    $count = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");

    set_transient($cache_key, $count, 5 * MINUTE_IN_SECONDS);
    return $count;
}

function bugbusters_likes_has($hash)
{
    global $wpdb;

    if ($hash === '') {
        return false;
    }

    return (bool) $wpdb->get_var($wpdb->prepare(
        "SELECT 1 FROM " . bugbusters_likes_table() . " WHERE visitor_hash = %s LIMIT 1",
        $hash
    ));
}

/* ---------- 4. REST endpoints ---------- */
function bugbusters_likes_register_routes()
{
    register_rest_route('bugbusters/v1', '/likes', array(
        'methods'             => 'GET',
        'callback'            => 'bugbusters_likes_get',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('bugbusters/v1', '/like', array(
        'methods'             => 'POST',
        'callback'            => 'bugbusters_likes_toggle',
        'permission_callback' => 'bugbusters_likes_permission',
    ));
}
add_action('rest_api_init', 'bugbusters_likes_register_routes');

function bugbusters_likes_permission(WP_REST_Request $request)
{
    $nonce = $request->get_header('x_wp_nonce');
    if (!$nonce) {
        $nonce = $request->get_param('_wpnonce');
    }

    if (!wp_verify_nonce($nonce, 'wp_rest')) {
        return new WP_Error(
            'bb_likes_bad_nonce',
            'Your session expired. Please refresh the page and try again.',
            array('status' => 403)
        );
    }

    // Simple rate limit: 20 like actions per minute per visitor.
    $key = 'bb_likes_rl_' . substr(bugbusters_likes_visitor_hash(), 0, 32);
    $n   = (int) get_transient($key);
    if ($n >= 20) {
        return new WP_Error(
            'bb_likes_rate',
            'Too many requests. Please wait a moment.',
            array('status' => 429)
        );
    }
    set_transient($key, $n + 1, MINUTE_IN_SECONDS);

    return true;
}

function bugbusters_likes_get()
{
    $hash = bugbusters_likes_visitor_hash();

    return array(
        'count' => bugbusters_likes_count(),
        'liked' => bugbusters_likes_has($hash),
    );
}

function bugbusters_likes_toggle()
{
    global $wpdb;

    $table = bugbusters_likes_table();
    $hash  = bugbusters_likes_visitor_hash();
    $liked = bugbusters_likes_has($hash);

    if ($liked) {
        $wpdb->delete($table, array('visitor_hash' => $hash), array('%s'));
    } else {
        $wpdb->insert(
            $table,
            array(
                'visitor_hash' => $hash,
                'created_at'   => current_time('mysql'),
            ),
            array('%s', '%s')
        );
    }

    delete_transient('bb_likes_count');

    return array(
        'count' => bugbusters_likes_count(true),
        'liked' => !$liked,
    );
}

/* ---------- 3. Admin page: WP Admin > Likes ---------- */
function bugbusters_likes_menu()
{
    add_menu_page(
        'Likes',
        'Likes',
        'manage_options',
        'bb-likes',
        'bugbusters_likes_page',
        'dashicons-thumbs-up',
        31
    );
}
add_action('admin_menu', 'bugbusters_likes_menu');

function bugbusters_likes_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    global $wpdb;
    $table = bugbusters_likes_table();

    $total = bugbusters_likes_count(true);

    $today = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table WHERE created_at >= %s",
        current_time('Y-m-d') . ' 00:00:00'
    ));

    $week_since = date('Y-m-d H:i:s', current_time('timestamp') - 7 * DAY_IN_SECONDS);
    $week = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table WHERE created_at >= %s",
        $week_since
    ));

    $recent = $wpdb->get_results("SELECT id, visitor_hash, created_at FROM $table ORDER BY id DESC LIMIT 50");
?>
    <div class="wrap">
        <h1>Likes</h1>

        <p>
            <strong>Total likes:</strong> <?php echo esc_html($total); ?> &nbsp;|&nbsp;
            <strong>Today:</strong> <?php echo esc_html($today); ?> &nbsp;|&nbsp;
            <strong>Last 7 days:</strong> <?php echo esc_html($week); ?>
        </p>

        <p style="max-width:760px;">
            This is the site-wide like count shown in the homepage hero.
            Each visitor (browser) can like once. No personal data is stored —
            only a salted hash of the IP address and browser.
        </p>

        <h2>Recent likes</h2>

        <div style="overflow-x:auto;">
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th style="width:70px;">#</th>
                        <th style="width:220px;">Date &amp; time</th>
                        <th>Visitor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent)) : ?>
                        <tr>
                            <td colspan="3">No likes yet. Open the homepage and click the “Like” button to test.</td>
                        </tr>
                        <?php else : foreach ($recent as $row) :
                            $short = substr((string) $row->visitor_hash, 0, 12);
                        ?>
                            <tr>
                                <td><?php echo esc_html($row->id); ?></td>
                                <td><?php echo esc_html($row->created_at); ?></td>
                                <td><code><?php echo esc_html($short !== '' ? $short . '…' : '(unknown)'); ?></code></td>
                            </tr>
                        <?php endforeach;
                        endif; ?>
                </tbody>
            </table>
        </div>

        <p style="margin-top:16px;">
            <a href="<?php echo esc_url(admin_url('admin.php?page=bb-likes')); ?>" class="button">Refresh</a>
        </p>
    </div>
<?php
}
