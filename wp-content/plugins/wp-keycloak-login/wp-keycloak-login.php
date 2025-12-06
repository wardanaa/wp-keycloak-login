<?php
/**
 * Plugin Name: WP Keycloak Login
 * Description: Login ke WordPress via Keycloak (latihan).
 * Version: 0.1
 * Author: Kamu
 */

if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_options_page(
        'Keycloak Login Settings',
        'Keycloak Login',
        'manage_options',
        'wp-keycloak-login',
        'wp_kc_render_settings_page'
    );
});

function wp_kc_render_settings_page() {
    ?>
    <div class="wrap">
        <h1>Keycloak Login Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('wp_kc_settings_group');
            do_settings_sections('wp-keycloak-login');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', function () {
    register_setting('wp_kc_settings_group', 'wp_kc_settings');

    add_settings_section(
        'wp_kc_main_section',
        'Konfigurasi Keycloak',
        function () {
            echo '<p>Isi konfigurasi Keycloak di sini.</p>';
        },
        'wp-keycloak-login'
    );

    add_settings_field(
        'wp_kc_base_url',
        'Keycloak Base URL',
        'wp_kc_base_url_field_cb',
        'wp-keycloak-login',
        'wp_kc_main_section'
    );
});

function wp_kc_base_url_field_cb()
{
    $options = get_option('wp_kc_settings', []);
    $value = isset($options['base_url']) ? esc_attr($options['base_url']) : '';
    echo "<input type='text' name='wp_kc_settings[base_url]' value='{$value}' class='regular-text' />";
}
