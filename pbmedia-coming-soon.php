<?php
/**
 * Plugin Name: PB MEDIA Coming Soon
 * Plugin URI: https://pbmediaonline.pl
 * Description: Wyświetla stronę Coming Soon dla niezalogowanych użytkowników podczas prac nad witryną.
 * Version: 1.1.0
 * Author: PB MEDIA - Strony, Sklepy, Marketing
 * Author URI: https://pbmediaonline.pl
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * ADMIN: Rejestracja strony ustawień
 */
function safepilot_coming_soon_menu() {
    add_options_page(
        'Ustawienia Coming Soon',
        'Coming Soon',
        'manage_options',
        'safepilot-coming-soon',
        'safepilot_coming_soon_settings_page'
    );
}
add_action('admin_menu', 'safepilot_coming_soon_menu');

/**
 * ADMIN: Rejestracja opcji
 */
function safepilot_coming_soon_register_settings() {
    register_setting('safepilot_coming_soon_options', 'safepilot_coming_soon_enabled');
    register_setting('safepilot_coming_soon_options', 'safepilot_coming_soon_background');
    register_setting('safepilot_coming_soon_options', 'safepilot_coming_soon_send_503'); // nowa opcja
    register_setting(
        'safepilot_coming_soon_options',
        'safepilot_coming_soon_logo',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default'           => plugin_dir_url(__FILE__) . 'assets/logo.jpg',
        )
    );
    register_setting(
        'safepilot_coming_soon_options',
        'safepilot_coming_soon_location',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'SafePilot, ul. Kordiana 50B/65, 30-653 Kraków',
        )
    );
    register_setting(
        'safepilot_coming_soon_options',
        'safepilot_coming_soon_phone',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '+48 726 739 238',
        )
    );
    register_setting(
        'safepilot_coming_soon_options',
        'safepilot_coming_soon_email',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_email',
            'default'           => 'biuro@safepilot.pl',
        )
    );
    register_setting(
        'safepilot_coming_soon_options',
        'safepilot_coming_soon_text',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'www.safepilot.pl',
        )
    );
}
add_action('admin_init', 'safepilot_coming_soon_register_settings');

/**
 * ADMIN: Widok ustawień
 */
function safepilot_coming_soon_settings_page() {
    ?>
    <div class="wrap">
        <h1>PB MEDIA Coming Soon - Ustawienia</h1>
        <form method="post" action="options.php">
            <?php settings_fields('safepilot_coming_soon_options'); ?>
            <?php do_settings_sections('safepilot_coming_soon_options'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">Włącz tryb Coming Soon</th>
                    <td>
                        <label>
                            <input type="checkbox" name="safepilot_coming_soon_enabled" value="1" <?php checked(get_option('safepilot_coming_soon_enabled'), 1); ?> />
                            Aktywuj stronę Coming Soon dla niezalogowanych użytkowników.
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Wyślij nagłówek 503</th>
                    <td>
                        <label>
                            <input type="checkbox" name="safepilot_coming_soon_send_503" value="1" <?php checked(get_option('safepilot_coming_soon_send_503'), 1); ?> />
                            Zaznacz, aby zwracać 503 Service Unavailable (zalecane tylko podczas krótkich prac).
                        </label>
                        <p class="description">Domyślnie wyłączone (zwracane jest 200 OK), aby uniknąć błędów w konsoli.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">URL obrazka tła</th>
                    <td>
                        <input type="text" name="safepilot_coming_soon_background"
                               value="<?php echo esc_attr(get_option('safepilot_coming_soon_background', plugin_dir_url(__FILE__) . 'assets/background.jpg')); ?>"
                               class="regular-text" />
                        <p class="description">Podaj pełny URL obrazka tła. Domyślnie: assets/background.jpg z tej wtyczki.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">URL logo na stronie</th>
                    <td>
                        <input type="text" name="safepilot_coming_soon_logo"
                               value="<?php echo esc_attr(get_option('safepilot_coming_soon_logo', plugin_dir_url(__FILE__) . 'assets/logo.jpg')); ?>"
                               class="regular-text" />
                        <p class="description">Podaj pełny URL logo wyświetlanego na stronie Coming Soon.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Lokalizacja firmy</th>
                    <td>
                        <input type="text" name="safepilot_coming_soon_location"
                               value="<?php echo esc_attr(get_option('safepilot_coming_soon_location', 'SafePilot, ul. Kordiana 50B/65, 30-653 Kraków')); ?>"
                               class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">Numer telefonu</th>
                    <td>
                        <input type="text" name="safepilot_coming_soon_phone"
                               value="<?php echo esc_attr(get_option('safepilot_coming_soon_phone', '+48 726 739 238')); ?>"
                               class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">Adres e-mail</th>
                    <td>
                        <input type="text" name="safepilot_coming_soon_email"
                               value="<?php echo esc_attr(get_option('safepilot_coming_soon_email', 'biuro@safepilot.pl')); ?>"
                               class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">Tekst coming soon</th>
                    <td>
                        <input type="text" name="safepilot_coming_soon_text"
                               value="<?php echo esc_attr(get_option('safepilot_coming_soon_text', 'www.safepilot.pl')); ?>"
                               class="regular-text" />
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * Logika: czy powinniśmy pokazać Coming Soon dla tego żądania
 */
function safepilot_should_show_coming_soon() {
    if (!get_option('safepilot_coming_soon_enabled')) {
        return false;
    }

    // Zalogowani widzą normalnie
    if (is_user_logged_in()) {
        return false;
    }

    // Panel admina, cron, ajax, REST API — pomijamy
    if (is_admin()) return false;
    if (defined('DOING_CRON') && DOING_CRON) return false;
    if (defined('DOING_AJAX') && DOING_AJAX) return false;
    if (defined('REST_REQUEST') && REST_REQUEST) return false;

    // Whitelist dla technicznych endpointów i plików
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';

    // logowanie/admin bezpiecznie pominąć
    if (strpos($uri, '/wp-login.php') !== false || strpos($script, 'wp-login.php') !== false) return false;
    if (strpos($uri, '/wp-admin') === 0) return false;

    // robots, favicon, sitemap, feed, cron
    $whitelist_substrings = array('robots.txt', 'favicon.ico', 'sitemap', '/feed/', 'wp-cron.php', 'index.php?rest_route=');
    foreach ($whitelist_substrings as $needle) {
        if (strpos($uri, $needle) !== false) return false;
    }

    // W przeciwnym razie — pokazujemy Coming Soon
    return true;
}

/**
 * Render strony Coming Soon
 */
function safepilot_render_coming_soon() {
    // Nagłówki
    if (get_option('safepilot_coming_soon_send_503')) {
        status_header(503);
        header('Retry-After: 3600'); // 1 godzina
        nocache_headers();
    } else {
        status_header(200);
        nocache_headers();
    }
    header('Content-Type: text/html; charset=' . get_bloginfo('charset'));

    $background_url = get_option('safepilot_coming_soon_background', plugin_dir_url(__FILE__) . 'assets/background.jpg');
    $logo_url = get_option('safepilot_coming_soon_logo', plugin_dir_url(__FILE__) . 'assets/logo.jpg'); // Upewnij się, że plik istnieje (logo.jpg)
    $location_text = get_option('safepilot_coming_soon_location', 'SafePilot, ul. Kordiana 50B/65, 30-653 Kraków');
    $phone_text    = get_option('safepilot_coming_soon_phone', '+48 726 739 238');
    $email_text    = get_option('safepilot_coming_soon_email', 'biuro@safepilot.pl');
    $coming_soon_text = get_option('safepilot_coming_soon_text', 'www.safepilot.pl');

    $phone_href = preg_replace('/[^0-9+]/', '', $phone_text);
    if (empty($phone_href)) {
        $phone_href = preg_replace('/\s+/', '', $phone_text);
    }

    ?>
    <!DOCTYPE html>
    <html lang="pl">
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php the_title(); ?></title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <!-- AOS Animation Library (stabilna wersja) -->
        <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --primary: #4fb9ad;
                --secondary: #213543;
                --header-bg: #d8d5c8;
                --third-color: #19222a;
                --hover-color: #41857d;
                --white: #ffffff;
                --gradient-overlay: linear-gradient(135deg, rgba(33, 53, 67, 0.85) 0%, rgba(25, 34, 42, 0.85) 100%);
            }
            * { margin: 0; padding: 0; box-sizing: border-box; }
            html, body { height: 100%; font-family: 'Poppins', sans-serif; color: var(--white); overflow-x: hidden; }
            body {
                background: url('<?php echo esc_url($background_url); ?>') no-repeat center center;
                background-size: cover;
                background-attachment: fixed;
                position: relative;
                opacity: 0; /* start dla efektu fade-in */
            }
            body.loaded { opacity: 1; transition: opacity 0.9s ease; } /* POPRAWKA selektora */

            .bg-overlay {
                position: fixed;
                inset: 0;
                background: var(--gradient-overlay);
                z-index: 0;
            }

            .content-wrapper {
                position: relative;
                z-index: 1;
                padding: 2rem;
                border-radius: 15px;
                background: rgba(25, 34, 42, 0.3);
                backdrop-filter: blur(10px);
                box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                border: 1px solid rgba(255,255,255,0.1);
                transition: all 0.4s ease;
            }
            .content-wrapper:hover { box-shadow: 0 15px 40px rgba(0,0,0,0.2); transform: translateY(-5px); }

            .logo-container { margin-bottom: 2.5rem; }
            .logo-img { max-width: 300px; height: auto; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2)); transition: all 0.3s ease; }
            .logo-img:hover { transform: scale(1.05); filter: drop-shadow(0 6px 12px rgba(0,0,0,0.3)); }

            .company-info { margin-bottom: 2rem; }
            .company-info p {
                margin-bottom: 0.7rem;
                font-weight: 300;
                letter-spacing: 0.5px;
                text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
                display: flex; align-items: center; justify-content: center;
                transition: transform 0.3s ease;
            }
            .company-info p:hover { transform: translateY(-2px); }
            .info-icon { color: var(--primary); margin-right: 10px; font-size: 1.1rem; }
            .company-info a { color: var(--white); text-decoration: none; position: relative; transition: all 0.3s ease; }
            .company-info a:hover { color: var(--primary); }
            .company-info a::after {
                content: ''; position: absolute; width: 0; height: 1px; bottom: -2px; left: 50%;
                background-color: var(--primary); transition: all 0.3s ease;
            }
            .company-info a:hover::after { width: 100%; left: 0; }

            .company-id { margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
            .company-id p { margin-bottom: 0.3rem; font-size: 0.9rem; }
            .website { font-weight: 600; letter-spacing: 1px; color: var(--primary); }

            .coming-soon-badge { position: relative; display: inline-block; margin: 1.5rem 0; }
            .coming-soon-badge span {
                display: inline-block; padding: 0.5rem 1.5rem; background: var(--primary); color: var(--white);
                border-radius: 50px; font-weight: 500; text-transform: uppercase; letter-spacing: 2px;
                box-shadow: 0 4px 15px rgba(79,185,173,0.4); transition: all 0.3s ease; animation: pulse 2s infinite;
            }
            .coming-soon-badge span:hover { background: var(--hover-color); transform: translateY(-3px); box-shadow: 0 7px 20px rgba(79,185,173,0.6); animation: none; }

            @keyframes pulse {
                0% { box-shadow: 0 0 0 0 rgba(79,185,173,0.7); }
                70% { box-shadow: 0 0 0 10px rgba(79,185,173,0); }
                100% { box-shadow: 0 0 0 0 rgba(79,185,173,0); }
            }

            .social-icons { margin-top: 2rem; }
            .social-icon {
                display: inline-flex; align-items: center; justify-content: center;
                width: 40px; height: 40px; border-radius: 50%;
                background: rgba(255,255,255,0.1); color: var(--white); margin: 0 10px; font-size: 1.2rem; transition: all 0.3s ease;
            }
            .social-icon:hover { background: var(--primary); color: var(--white); transform: translateY(-5px); box-shadow: 0 5px 15px rgba(79,185,173,0.5); }

            @media (max-width: 767.98px) {
                .content-wrapper { padding: 1.5rem; }
                .logo-img { max-width: 220px; }
                .company-info p { font-size: 0.9rem; }
                .company-id p { font-size: 0.8rem; }
                .coming-soon-badge span { font-size: 0.8rem; padding: 0.4rem 1.2rem; }
            }
            @media (max-width: 575.98px) {
                .content-wrapper { padding: 1rem; }
                .logo-img { max-width: 180px; }
                .company-info p { font-size: 0.8rem; flex-direction: column; }
                .info-icon { margin-right: 0; margin-bottom: 5px; }
                .social-icon { width: 35px; height: 35px; margin: 0 7px; font-size: 1rem; }
            }
            .glow { animation: glow-animation 1s ease-in-out; }
            @keyframes glow-animation {
                0% { box-shadow: 0 0 5px rgba(79,185,173,0.7); }
                50% { box-shadow: 0 0 20px rgba(79,185,173,0.9); }
                100% { box-shadow: 0 0 5px rgba(79,185,173,0.7); }
            }
        </style>
    </head>
    <body>
        <div class="bg-overlay"></div>

        <div class="container min-vh-100 d-flex align-items-center justify-content-center">
            <div class="col-lg-8 col-md-10 text-center content-wrapper">
                <div class="logo-container" data-aos="fade-down" data-aos-duration="1000">
                    <img src="<?php echo esc_url($logo_url); ?>" alt="<?php the_title_attribute(); ?>" class="img-fluid logo-img">
                </div>

                <div class="company-info" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                    <p class="address">
                        <i class="fas fa-map-marker-alt info-icon"></i>
                        <?php echo esc_html($location_text); ?>
                    </p>
                    <p class="phone">
                        <i class="fas nume info-icon"></i>
                        <a href="tel:<?php echo esc_attr($phone_href); ?>"><?php echo esc_html($phone_text); ?></a>
                    </p>
                    <p class="email">
                        <i class="fas fa-envelope info-icon"></i>
                        <a href="mailto:<?php echo esc_attr($email_text); ?>"><?php echo esc_html($email_text); ?></a>
                    </p>

                    <div class="company-id">
                        <p class="website"><?php echo esc_html($coming_soon_text); ?></p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <!-- AOS Animation -->
        <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
        <script>
            // Start animacji po załadowaniu
            window.addEventListener('load', function() {
                document.body.classList.add('loaded'); // POPRAWKA
                AOS.init({
                    once: false,
                    mirror: true,
                    easing: 'ease-out-cubic',
                    duration: 800
                });
            });

            // Subtelny parallax
            document.addEventListener('mousemove', function(e) {
                const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
                const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
                document.body.style.backgroundPosition = `calc(50% + ${moveX}px) calc(50% + ${moveY}px)`;
            });

            // Dynamiczny glow dla badge
            document.addEventListener('DOMContentLoaded', function() {
                const badge = document.querySelector('.coming-soon-badge span');
                if (badge) {
                    setInterval(() => {
                        badge.classList.add('glow');
                        setTimeout(() => { badge.classList.remove('glow'); }, 1000);
                    }, 3000);
                }
            });
        </script>
    </body>
    </html>
    <?php
    exit;
}

/**
 * Hook do wyświetlenia Coming Soon
 */
function safepilot_coming_soon_template() {
    if (safepilot_should_show_coming_soon()) {
        safepilot_render_coming_soon();
    }
}
add_action('template_redirect', 'safepilot_coming_soon_template', 0);

/**
 * Link do ustawień na liście wtyczek
 */
function safepilot_coming_soon_settings_link($links) {
    $settings_link = '<a href="options-general.php?page=safepilot-coming-soon">Ustawienia</a>';
    array_unshift($links, $settings_link);
    return $links;
}
$plugin_basename = plugin_basename(__FILE__);
add_filter("plugin_action_links_$plugin_basename", 'safepilot_coming_soon_settings_link');