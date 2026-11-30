<?php
/**
 * Admin class for Content Forge plugin.
 *
 * @package ContentForge
 * @since   1.0.0
 */

namespace ContentForge;

use ContentForge\Traits\ContainerTrait;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Admin {
    use ContainerTrait;

    /**
     * Constructor for Admin class.
     */
    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'wp_ajax_cforge_telemetry_opt_in', [ $this, 'handle_telemetry_opt_in' ] );
        add_action( 'wp_dashboard_setup', [ $this, 'add_dashboard_widget' ] );
    }

    /**
     * Register admin menu and enqueue React app.
     */
    public static function register_menu() {
        $parent_slug = 'cforge';
        $capability  = 'manage_options';
        add_menu_page(
            __( 'Content Forge', 'content-forge' ),
            __( 'Content Forge', 'content-forge' ),
            $capability,
            $parent_slug,
            [ __CLASS__, 'render_dashboard_page' ],
            'dashicons-images-alt',
            56
        );
        add_submenu_page(
            $parent_slug,
            __( 'Dashboard', 'content-forge' ),
            __( 'Dashboard', 'content-forge' ),
            $capability,
            $parent_slug,
            [ __CLASS__, 'render_dashboard_page' ]
        );
        add_submenu_page(
            $parent_slug,
            __( 'Pages/Posts', 'content-forge' ),
            __( 'Pages/Posts', 'content-forge' ),
            $capability,
            'cforge-pages-posts',
            [ __CLASS__, 'render_pages_posts_page' ]
        );
        add_submenu_page(
            $parent_slug,
            __( 'Custom Post Types', 'content-forge' ),
            __( 'Custom Post Types', 'content-forge' ),
            $capability,
            'cforge-cpt',
            [ __CLASS__, 'render_cpt_page' ]
        );
        add_submenu_page(
            $parent_slug,
            __( 'Comments', 'content-forge' ),
            __( 'Comments', 'content-forge' ),
            $capability,
            'cforge-comments',
            [ __CLASS__, 'render_comments_page' ]
        );
        add_submenu_page(
            $parent_slug,
            __( 'Users', 'content-forge' ),
            __( 'Users', 'content-forge' ),
            $capability,
            'cforge-users',
            [ __CLASS__, 'render_users_page' ]
        );
        add_submenu_page(
            $parent_slug,
            __( 'Taxonomies', 'content-forge' ),
            __( 'Taxonomies', 'content-forge' ),
            $capability,
            'cforge-taxonomies',
            [ __CLASS__, 'render_taxonomies_page' ]
        );

        add_submenu_page(
            $parent_slug,
            __( 'Autopilot', 'content-forge' ),
            __( 'Autopilot', 'content-forge' ),
            $capability,
            'cforge-autopilot',
            [ __CLASS__, 'render_autopilot_page' ]
        );

        add_submenu_page(
            $parent_slug,
            __( 'Settings', 'content-forge' ),
            __( 'Settings', 'content-forge' ),
            $capability,
            'cforge-settings',
            [ __CLASS__, 'render_settings_page' ]
        );
    }

    /**
     * Render the Dashboard React app root div.
     */
    public static function render_dashboard_page() {
        echo '<div id="cforge-dashboard-app" style="margin-left: -20px"></div>';
    }

    /**
     * Render the Pages/Posts React app root div.
     */
    public static function render_pages_posts_page() {
        echo '<div id="cforge-pages-posts-app" style="margin-left: -20px"></div>';
    }

    /**
     * Render the Comments React app root div.
     */
    public static function render_comments_page() {
        echo '<div id="cforge-comments-app" style="margin-left: -20px"></div>';
    }

    /**
     * Render the Users React app root div.
     */
    public static function render_users_page() {
        echo '<div id="cforge-users-app" style="margin-left: -20px"></div>';
    }

    /**
     * Render the Taxonomies React app root div.
     */
    public static function render_taxonomies_page() {
        echo '<div id="cforge-taxonomies-app" style="margin-left: -20px"></div>';
    }

    /**
     * Render the Custom Post Types React app root div.
     */
    public static function render_cpt_page() {
        echo '<div id="cforge-cpt-app" style="margin-left: -20px"></div>';
    }

    /**
     * Render the Settings React app root div.
     */
    public static function render_settings_page() {
        echo '<div id="cforge-settings-app" style="margin-left: -20px"></div>';
    }

    /**
     * Render the Autopilot React app root div.
     */
    public static function render_autopilot_page() {
        echo '<div id="cforge-autopilot-app" style="margin-left: -20px"></div>';
    }

    /**
     * Handle telemetry opt-in AJAX request.
     */
    /**
     * Handle telemetry opt-in AJAX request.
     */
    public function handle_telemetry_opt_in() {
        // Ensure autoloader is loaded (important for AJAX context)
        if ( file_exists( CFORGE_PATH . '/vendor/autoload.php' ) ) {
            require_once CFORGE_PATH . '/vendor/autoload.php';
        }
        // Verify nonce
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'cforge_telemetry' ) ) {
            wp_send_json_error( [ 'message' => __( 'Invalid security token.', 'content-forge' ) ] );
        }
        // Check user capability
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( [ 'message' => __( 'Insufficient permissions.', 'content-forge' ) ] );
        }
        // Opt in to telemetry
        try {
            Telemetry_Manager::opt_in();
        } catch ( Exception $e ) {
            wp_send_json_error( [ 'message' => 'Error: ' . $e->getMessage() ] );
        }
        wp_send_json_success(
            [
                'message' => __( 'Telemetry tracking enabled successfully!', 'content-forge' ),
                'enabled' => true,
            ]
        );
    }

    /**
     * Enqueue React app assets on the plugin pages only.
     *
     * @param string $hook The current admin page hook.
     */
    public static function enqueue_assets( $hook ) {
        $page_configs = [
            'toplevel_page_cforge'                  => [
                'script_handle' => 'cforge-dashboard-app',
                'script_file'   => 'dashboard.js',
                'style_handle'  => 'cforge-dashboard-style',
                'style_file'    => 'dashboard.css',
                'localize_data' => [
                    'apiUrl'            => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'        => wp_create_nonce( 'wp_rest' ),
                    'ajax_url'          => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'        => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled' => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'     => CFORGE_VERSION,
                    'featureRequestUrl' => CFORGE_FEATURE_REQUEST_URL,
                    'canInstallPlugins' => current_user_can( 'install_plugins' ) && current_user_can( 'activate_plugins' ),
                    'pages'             => [
                        'pagesPosts' => admin_url( 'admin.php?page=cforge-pages-posts' ),
                        'cpt'        => admin_url( 'admin.php?page=cforge-cpt' ),
                        'users'      => admin_url( 'admin.php?page=cforge-users' ),
                        'comments'   => admin_url( 'admin.php?page=cforge-comments' ),
                        'taxonomies' => admin_url( 'admin.php?page=cforge-taxonomies' ),
                        'autopilot'  => admin_url( 'admin.php?page=cforge-autopilot' ),
                        'settings'   => admin_url( 'admin.php?page=cforge-settings' ),
                    ],
                ],
            ],
            'content-forge_page_cforge-pages-posts' => [
                'script_handle' => 'cforge-admin-app',
                'script_file'   => 'pagesPosts.js',
                'style_handle'  => 'cforge-admin-style',
                'style_file'    => 'pagesPosts.css',
                'localize_data' => [
                    'apiUrl'            => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'        => wp_create_nonce( 'wp_rest' ),
                    'ajax_url'          => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'        => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled' => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'     => CFORGE_VERSION,
                    'featureRequestUrl' => CFORGE_FEATURE_REQUEST_URL,
                    'restUrl'           => rest_url(),
                    'authors'           => self::get_authors_for_select(),
                ],
            ],
            'content-forge_page_cforge-comments'    => [
                'script_handle' => 'cforge-comments-app',
                'script_file'   => 'comments.js',
                'style_handle'  => 'cforge-comments-style',
                'style_file'    => 'comments.css',
                'localize_data' => [
                    'apiUrl'            => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'        => wp_create_nonce( 'wp_rest' ),
                    'post_types'        => get_post_types( [ 'public' => true ] ),
                    'ajax_url'          => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'        => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled' => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'     => CFORGE_VERSION,
                    'featureRequestUrl' => CFORGE_FEATURE_REQUEST_URL,
                ],
            ],
            'content-forge_page_cforge-users'       => [
                'script_handle' => 'cforge-users-app',
                'script_file'   => 'users.js',
                'style_handle'  => 'cforge-users-style',
                'style_file'    => 'users.css',
                'localize_data' => [
                    'apiUrl'            => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'        => wp_create_nonce( 'wp_rest' ),
                    'roles'             => wp_roles()->get_names(),
                    'ajax_url'          => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'        => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled' => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'     => CFORGE_VERSION,
                    'featureRequestUrl' => CFORGE_FEATURE_REQUEST_URL,
                ],
            ],
            'content-forge_page_cforge-taxonomies'  => [
                'script_handle' => 'cforge-taxonomies-app',
                'script_file'   => 'taxonomy.js',
                'style_handle'  => 'cforge-taxonomies-style',
                'style_file'    => 'taxonomy.css',
                'localize_data' => [
                    'apiUrl'            => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'        => wp_create_nonce( 'wp_rest' ),
                    'ajax_url'          => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'        => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled' => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'     => CFORGE_VERSION,
                    'featureRequestUrl' => CFORGE_FEATURE_REQUEST_URL,
                    'taxonomies'        => array_filter(
                        get_taxonomies( [ 'public' => true ], 'objects' ),
                        function ( $taxonomy ) {
                            // Exclude internal WordPress taxonomies that shouldn't have custom terms
                            $excluded = [ 'post_format', 'nav_menu', 'link_category', 'wp_theme', 'wp_template_part_area' ];
                            return ! in_array( $taxonomy->name, $excluded, true );
                        }
                    ),
                ],
            ],
            'content-forge_page_cforge-cpt'         => [
                'script_handle' => 'cforge-cpt-app',
                'script_file'   => 'cpt.js',
                'style_handle'  => 'cforge-cpt-style',
                'style_file'    => 'cpt.css',
                'localize_data' => [
                    'apiUrl'             => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'         => wp_create_nonce( 'wp_rest' ),
                    'ajax_url'           => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'         => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled'  => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'      => CFORGE_VERSION,
                    'featureRequestUrl'  => CFORGE_FEATURE_REQUEST_URL,
                    'post_types'         => self::get_cpt_page_post_types(),
                    'woocommerce_active' => class_exists( 'WooCommerce', false ),
                    'wedocs_active'      => function_exists( 'wedocs' ),
                    'authors'            => self::get_authors_for_select(),
                ],
            ],
            'content-forge_page_cforge-settings'    => [
                'script_handle' => 'cforge-settings-app',
                'script_file'   => 'settings.js',
                'style_handle'  => 'cforge-settings-style',
                'style_file'    => 'settings.css',
                'localize_data' => [
                    'apiUrl'            => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'        => wp_create_nonce( 'wp_rest' ),
                    'ajax_url'          => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'        => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled' => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'     => CFORGE_VERSION,
                    'featureRequestUrl' => CFORGE_FEATURE_REQUEST_URL,
                ],
            ],
            'content-forge_page_cforge-autopilot'   => [
                'script_handle' => 'cforge-autopilot-app',
                'script_file'   => 'autopilot.js',
                'style_handle'  => 'cforge-autopilot-style',
                'style_file'    => 'autopilot.css',
                'localize_data' => [
                    'apiUrl'             => esc_url_raw( rest_url( 'cforge/v1/' ) ),
                    'rest_nonce'         => wp_create_nonce( 'wp_rest' ),
                    'ajax_url'           => admin_url( 'admin-ajax.php' ),
                    'ajax_nonce'         => wp_create_nonce( 'cforge_telemetry' ),
                    'telemetry_enabled'  => Telemetry_Manager::is_tracking_allowed(),
                    'pluginVersion'      => CFORGE_VERSION,
                    'featureRequestUrl'  => CFORGE_FEATURE_REQUEST_URL,
                    'categories'         => self::get_categories_for_select(),
                    'authors'            => self::get_authors_for_select(),
                    'post_types'         => self::get_autopilot_post_types(),
                    'ai_configured'      => \ContentForge\Settings\AI_Settings_Manager::is_configured(),
                    'ai_provider'        => \ContentForge\Settings\AI_Settings_Manager::get_active_provider(),
                    'ai_image_providers' => \ContentForge\Settings\AI_Settings_Manager::get_image_providers(),
                    'site_timezone'      => wp_timezone_string(),
                    'autopilot_enabled'  => \ContentForge\Autopilot\Plugin::is_enabled(),
                    'settings_url'       => admin_url( 'admin.php?page=cforge-settings' ),
                ],
            ],
        ];
        if ( isset( $page_configs[ $hook ] ) ) {
            $config = $page_configs[ $hook ];
            self::enqueue_page_assets( $config );
        }
    }

    /**
     * Get post types available for the Custom Post Types admin page.
     * Only includes post types allowed for content generation (docs, product, download, wpuf_subscription, tribe_events).
     * Filterable via cforge_cpt_page_post_types.
     *
     * @return array Array of arrays with 'name' and 'label' keys.
     */
    public static function get_cpt_page_post_types() {
        $allowed    = \cforge_get_allowed_post_types();
        $post_types = get_post_types(
            [
                'public'  => true,
                'show_ui' => true,
            ],
            'objects'
        );
        $list       = [];
        foreach ( $post_types as $name => $obj ) {
            // post and page have their own dedicated pages
            if ( in_array( $name, [ 'post', 'page' ], true ) ) {
                continue;
            }
            if ( ! in_array( $name, $allowed, true ) ) {
                continue;
            }
            $list[] = [
                'name'  => $obj->name,
                'label' => $obj->labels->singular_name ? $obj->labels->singular_name : $obj->label,
            ];
        }
        return apply_filters( 'cforge_cpt_page_post_types', $list );
    }

    /**
     * Categories formatted for the Autopilot UI select control.
     *
     * @return array<int, array{value:int,label:string}>
     */
    public static function get_categories_for_select() {
        $terms = get_terms(
            [
                'taxonomy'   => 'category',
                'hide_empty' => false,
                'number'     => 200,
            ]
        );
        if ( is_wp_error( $terms ) ) {
            return [];
        }
        return array_map(
            static function ( $term ) {
                return [
                    'value' => (int) $term->term_id,
                    'label' => (string) $term->name,
                ];
            },
            $terms
        );
    }

    /**
     * Authors who can publish posts.
     *
     * @return array<int, array{value:int,label:string}>
     */
    public static function get_authors_for_select() {
        $users = get_users(
            [
                'capability' => 'publish_posts',
                'number'     => 100,
                'fields'     => [ 'ID', 'display_name' ],
            ]
        );
        return array_map(
            static function ( $user ) {
                return [
                    'value' => (int) $user->ID,
                    'label' => (string) $user->display_name,
                ];
            },
            $users
        );
    }

    /**
     * Post types available for autopilot generation (post + supported CPTs).
     *
     * @return array<int, array{value:string,label:string}>
     */
    public static function get_autopilot_post_types() {
        $list = [
            [
                'value' => 'post',
                'label' => __( 'Post', 'content-forge' ),
            ],
        ];
        // CPT support deferred to P3+; only 'post' for now.
        return $list;
    }

    /**
     * Helper method to enqueue scripts and styles for a specific page.
     *
     * @param array $config Configuration array with script/style handles and files.
     */
    private static function enqueue_page_assets( $config ) {
        // Enqueue script
        wp_enqueue_script(
            $config['script_handle'],
            CFORGE_ASSETS_URL . 'js/' . $config['script_file'],
            [ 'wp-element', 'wp-i18n', 'wp-components', 'wp-api-fetch' ],
            CFORGE_VERSION,
            true
        );
        // Enqueue style
        wp_enqueue_style(
            $config['style_handle'],
            CFORGE_ASSETS_URL . 'css/' . $config['style_file'],
            [],
            CFORGE_VERSION
        );
        $config['localize_data']['videos'] = Help_Videos::get();
        // Localize script with data
        wp_localize_script(
            $config['script_handle'],
            'cforge',
            $config['localize_data']
        );
    }

    /**
     * Add dashboard widget.
     */
    public function add_dashboard_widget() {
        wp_add_dashboard_widget(
            'cforge_dashboard_widget',
            __( 'Content Forge Stats', 'content-forge' ),
            [ $this, 'render_dashboard_widget' ]
        );
    }

    /**
     * Render dashboard widget content.
     */
    public function render_dashboard_widget() {
        global $wpdb;
        $table_name = $wpdb->prefix . CFORGE_DBNAME;
        // Check if table exists
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery -- Table name is safe.
        if ( $wpdb->get_var( "SHOW TABLES LIKE '$table_name'" ) !== $table_name ) {
            echo '<p>' . esc_html__( 'No data available yet.', 'content-forge' ) . '</p>';
            return;
        }
        // Get counts
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery -- Table name is safe.
        $stats = $wpdb->get_results( "SELECT data_type, COUNT(*) as count FROM $table_name GROUP BY data_type" );
        if ( empty( $stats ) ) {
            echo '<p>' . esc_html__( 'No content generated yet.', 'content-forge' ) . '</p>';
            return;
        }
        echo '<div class="cforge-stats-widget">';
        echo '<ul style="list-style: none; padding: 0; margin: 0;">';
        foreach ( $stats as $stat ) {
            $label = ucfirst( $stat->data_type ) . 's'; // Simple pluralization
            echo '<li style="margin-bottom: 5px;">';
            echo '<strong>' . esc_html( $label ) . ':</strong> ' . esc_html( $stat->count );
            echo '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }
}
