<?php
/**
 * Plugin Name: Category Grid Builder — Meta Picker
 * Plugin URI: https://example.com/category-grid-builder
 * Description: Build reusable post grids with tabs, live preview, and a meta field picker that inspects your content. Renders HTML meta and social icons with responsive layouts.
 * Version: 1.3.26
 * Author: Your Name
 * Author URI: https://example.com
 * Text Domain: category-grid-builder
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Network: false
 * Update URI: false
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Prevent conflicts with other versions
if (defined('CGB_VERSION')) {
    // If another version is already loaded, show admin notice and prevent loading
    add_action('admin_notices', function() {
        echo '<div class="notice notice-error"><p><strong>Category Grid Builder:</strong> Multiple versions detected. Please deactivate the older version to prevent conflicts.</p></div>';
    });
    return;
}

// Define plugin constants
define('CGB_VERSION', '1.3.26');
define('CGB_PLUGIN_FILE', __FILE__);
define('CGB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CGB_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CGB_TEXT_DOMAIN', 'category-grid-builder');
define('CGB_PLUGIN_SLUG', 'category-grid-builder-v131'); // Unique identifier

/**
 * Main plugin class for Category Grid Builder
 *
 * @since 1.3.1
 */
if (!class_exists('ZL_Category_Grid_Builder_131')) {
class ZL_Category_Grid_Builder_131 {

    /**
     * Custom post type name
     */
    const CPT = 'zl_catgrid';

    /**
     * Meta key for storing grid configuration
     */
    const META = 'zl_catgrid_meta';

    /**
     * Required capability for managing grids
     */
    const REQUIRED_CAPABILITY = 'edit_posts';

    /**
     * Initialize the plugin
     */
    public function __construct() {
        // Core hooks
        add_action('init', [$this, 'register_cpt']);
        add_action('add_meta_boxes', [$this, 'add_metaboxes']);
        add_action('save_post', [$this, 'save_meta']);

        // Asset hooks
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
        add_action('wp_enqueue_scripts', [$this, 'frontend_assets']);
        add_action('admin_notices', [$this, 'admin_notices']);

        // Shortcode
        add_shortcode('category_grid', [$this, 'shortcode']);

        // Plugin lifecycle hooks
        register_activation_hook(CGB_PLUGIN_FILE, [$this, 'activate']);
        register_deactivation_hook(CGB_PLUGIN_FILE, [$this, 'deactivate']);

        // Admin action for creating sample Team posts
        add_action('admin_action_cgb_create_team_posts', [$this, 'handle_create_team_posts']);

        // Plugin update mechanism
        add_action('admin_init', [$this, 'check_for_updates']);
    }

    /**
     * Check for plugin updates and run update routines
     */
    public function check_for_updates() {
        $installed_version = get_option('cgb_version', '0.0.0');

        if (version_compare($installed_version, CGB_VERSION, '<')) {
            $this->run_update_routines($installed_version, CGB_VERSION);
            update_option('cgb_version', CGB_VERSION);

            // Show update notice
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success is-dismissible">';
                echo '<p><strong>Category Grid Builder:</strong> Successfully updated to version ' . CGB_VERSION . '! ';
                echo 'New features: Fixed button styling and improved social media debugging.</p>';
                echo '</div>';
            });
        }
    }

    /**
     * Run update routines based on version
     */
    private function run_update_routines($from_version, $to_version) {
        // Update routine for 1.3.8
        if (version_compare($from_version, '1.3.8', '<')) {
            // Clear any cached data that might conflict
            wp_cache_flush();

            // Log the update
            error_log("Category Grid Builder updated from {$from_version} to {$to_version}");
        }
    }

    /**
     * Display admin notices
     */
    public function admin_notices() {
        // Check if we're on a relevant admin page
        $screen = get_current_screen();
        if (!$screen || !in_array($screen->id, ['edit-' . self::CPT, self::CPT])) {
            return;
        }

        // Check if sample posts exist
        $sample_posts = get_posts([
            'post_type' => ['post', 'team'],
            'meta_key' => '_cgb_sample_post',
            'meta_value' => '1',
            'posts_per_page' => 1
        ]);

        if (!empty($sample_posts)) {
            $post_type = get_post_type($sample_posts[0]->ID);
            $post_type_obj = get_post_type_object($post_type);
            $post_type_label = $post_type_obj ? $post_type_obj->labels->name : ucfirst($post_type);

            echo '<div class="notice notice-info is-dismissible">';
            echo '<p><strong>Category Grid Builder:</strong> Sample ' . esc_html($post_type_label) . ' with meta fields have been created for testing. ';

            // Show specific guidance based on post type
            if ($post_type === 'team') {
                echo 'Make sure to select <strong>"Team"</strong> as the Post Type in your grid configuration to see the position field and social icons!</p>';
            } else {
                echo 'Make sure to select <strong>"' . esc_html($post_type_label) . '"</strong> as the Post Type in your grid configuration to see the position field and social icons!</p>';
            }
            echo '</div>';
        }

        // Add option to create Team posts if Team post type exists but no sample posts
        if (post_type_exists('team') && empty($sample_posts)) {
            echo '<div class="notice notice-warning is-dismissible">';
            echo '<p><strong>Category Grid Builder:</strong> No sample posts found. ';
            echo '<a href="' . wp_nonce_url(admin_url('admin.php?action=cgb_create_team_posts'), 'cgb_create_team_posts') . '" class="button button-secondary">Create Sample Team Posts</a>';
            echo '</p></div>';
        }

        // Show success/error messages for Team post creation
        if (isset($_GET['cgb_team_created'])) {
            echo '<div class="notice notice-success is-dismissible">';
            echo '<p><strong>Category Grid Builder:</strong> Sample Team posts created successfully! Make sure to select <strong>"Team"</strong> as the Post Type in your grid configuration.</p>';
            echo '</div>';
        }

        if (isset($_GET['cgb_team_error'])) {
            echo '<div class="notice notice-error is-dismissible">';
            echo '<p><strong>Category Grid Builder:</strong> Error creating sample Team posts. Make sure the Team post type is registered.</p>';
            echo '</div>';
        }
    }

    /**
     * Handle admin action to create sample Team posts
     */
    public function handle_create_team_posts() {
        // Verify nonce
        if (!wp_verify_nonce($_GET['_wpnonce'], 'cgb_create_team_posts')) {
            wp_die('Security check failed');
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }

        // Create sample Team posts
        if (cgb_force_create_team_posts()) {
            wp_redirect(admin_url('edit.php?post_type=' . self::CPT . '&cgb_team_created=1'));
        } else {
            wp_redirect(admin_url('edit.php?post_type=' . self::CPT . '&cgb_team_error=1'));
        }
        exit;
    }

    /**
     * Plugin activation hook
     */
    public function activate() {
        $this->register_cpt();
        flush_rewrite_rules();

        // Set version on activation
        update_option('cgb_version', CGB_VERSION);
    }

    /**
     * Plugin deactivation hook
     */
    public function deactivate() {
        flush_rewrite_rules();
    }

    /**
     * Register the custom post type for grid configurations
     */
    public function register_cpt() {
        $labels = [
            'name'               => __('Category Grids', CGB_TEXT_DOMAIN),
            'singular_name'      => __('Category Grid', CGB_TEXT_DOMAIN),
            'menu_name'          => __('Category Grids', CGB_TEXT_DOMAIN),
            'add_new_item'       => __('Add New Grid', CGB_TEXT_DOMAIN),
            'edit_item'          => __('Edit Grid', CGB_TEXT_DOMAIN),
            'new_item'           => __('New Grid', CGB_TEXT_DOMAIN),
            'view_item'          => __('View Grid', CGB_TEXT_DOMAIN),
            'search_items'       => __('Search Grids', CGB_TEXT_DOMAIN),
            'not_found'          => __('No grids found', CGB_TEXT_DOMAIN),
            'not_found_in_trash' => __('No grids found in trash', CGB_TEXT_DOMAIN),
        ];

        $args = [
            'labels'              => $labels,
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'menu_icon'           => 'dashicons-screenoptions',
            'menu_position'       => 25,
            'supports'            => ['title'],
            'capability_type'     => 'post',
            'capabilities'        => [
                'edit_post'          => self::REQUIRED_CAPABILITY,
                'read_post'          => self::REQUIRED_CAPABILITY,
                'delete_post'        => self::REQUIRED_CAPABILITY,
                'edit_posts'         => self::REQUIRED_CAPABILITY,
                'edit_others_posts'  => self::REQUIRED_CAPABILITY,
                'publish_posts'      => self::REQUIRED_CAPABILITY,
                'read_private_posts' => self::REQUIRED_CAPABILITY,
            ],
            'has_archive'         => false,
            'hierarchical'        => false,
            'rewrite'             => false,
            'query_var'           => false,
            'show_in_rest'        => false,
        ];

        register_post_type(self::CPT, $args);
    }

    /**
     * Add meta boxes to the grid edit screen
     */
    public function add_metaboxes() {
        // Check user capabilities
        if (!current_user_can(self::REQUIRED_CAPABILITY)) {
            return;
        }

        add_meta_box(
            'zl_grid_tabs',
            __('Grid Configuration', CGB_TEXT_DOMAIN),
            [$this, 'metabox_tabs'],
            self::CPT,
            'normal',
            'high'
        );

        add_meta_box(
            'zl_grid_shortcode',
            __('Shortcode', CGB_TEXT_DOMAIN),
            [$this, 'metabox_shortcode'],
            self::CPT,
            'side',
            'default'
        );
    }
    /**
     * Enqueue admin assets
     *
     * @param string $hook Current admin page hook
     */
    public function admin_assets($hook) {
        // Only load on our CPT edit screens
        if (($hook === 'post.php' || $hook === 'post-new.php') &&
            get_current_screen() &&
            get_current_screen()->post_type === self::CPT) {

            // WordPress color picker
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');

            // Plugin admin assets
            wp_enqueue_style(
                'zl-grid-admin',
                CGB_PLUGIN_URL . 'assets/css/admin.css',
                [],
                CGB_VERSION
            );

            wp_enqueue_script(
                'zl-grid-admin',
                CGB_PLUGIN_URL . 'assets/js/admin.js',
                ['jquery', 'wp-color-picker'],
                CGB_VERSION,
                true
            );

            // Localize script for translations and AJAX
            wp_localize_script('zl-grid-admin', 'cgbAdmin', [
                'nonce' => wp_create_nonce('cgb_admin_nonce'),
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'strings' => [
                    'error' => __('An error occurred. Please try again.', CGB_TEXT_DOMAIN),
                    'loading' => __('Loading...', CGB_TEXT_DOMAIN),
                ]
            ]);
        }
    }

    /**
     * Enqueue frontend assets
     */
    public function frontend_assets() {
        wp_enqueue_style(
            'zl-grid-front',
            CGB_PLUGIN_URL . 'assets/css/grid.css',
            [],
            CGB_VERSION
        );
    }

    /**
     * Get default configuration values
     *
     * @return array Default settings
     */
    public static function defaults() {
        return [
            // Query settings
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'taxonomy'       => 'category',
            'terms'          => '',
            'posts_per_page' => 12,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_key'       => '',
            'ignore_sticky'  => '1',

            // Field settings
            'fields'         => ['image', 'title', 'position', 'socials'],
            'custom_keys'    => 'position,socials',
            'social_keys'    => 'facebook_url,instagram_url,socials',

            // Layout settings
            'layout_type'    => 'grid',
            'cols_desktop'   => 5,
            'cols_tablet'    => 2,
            'cols_mobile'    => 1,
            'image_size'     => 'large',
            'image_ratio'    => '3/2',
            'target'         => '_self',

            // Style settings
            'gap'            => '20px',
            'radius'         => '18px',
            'shadow'         => '0 10px 30px rgba(0,0,0,.08)',
            'card_bg'        => 'transparent',
            'panel_bg'       => '#ffffff',
            'card_border'    => 'transparent',
            'title_color'    => '#1f4b64',
            'meta_color'     => '#6c7a89',
            'accent'         => '#0ea5e9'
        ];
    }

    /**
     * Get grid configuration meta data
     *
     * @param int $id Post ID
     * @return array Configuration array
     */
    private function get_meta($id) {
        $id = absint($id);
        if (!$id) {
            return self::defaults();
        }

        $saved = get_post_meta($id, self::META, true);
        if (!is_array($saved)) {
            $saved = [];
        }

        // Ensure fields is always an array
        if (isset($saved['fields']) && !is_array($saved['fields'])) {
            $saved['fields'] = array_filter(array_map('trim', explode(',', $saved['fields'])));
        }

        return array_merge(self::defaults(), $saved);
    }

    /**
     * Display shortcode meta box
     *
     * @param WP_Post $post Current post object
     */
    public function metabox_shortcode($post) {
        if (!$post || !$post->ID) {
            echo '<p>' . esc_html__('Save the grid first to get the shortcode.', CGB_TEXT_DOMAIN) . '</p>';
            return;
        }

        echo '<p>' . esc_html__('Copy and paste this shortcode into any page or post:', CGB_TEXT_DOMAIN) . '</p>';
        echo '<div style="background: #f1f1f1; padding: 10px; border-radius: 4px; font-family: monospace; word-break: break-all;">';
        echo '<code>[category_grid id="' . esc_attr($post->ID) . '"]</code>';
        echo '</div>';
        echo '<p class="description">' . esc_html__('You can also use this shortcode in widgets and template files.', CGB_TEXT_DOMAIN) . '</p>';
    }

    public function metabox_tabs($post){
        $o = $this->get_meta($post->ID);
        wp_nonce_field('zl_catgrid_save','zl_catgrid_nonce');

        $pt_objects = get_post_types(['public'=>true,'show_ui'=>true], 'objects');
        $tax_objects = get_object_taxonomies($o['post_type'],'objects');
        if(empty($tax_objects)) $tax_objects = get_taxonomies(['public'=>true],'objects');
        $terms = !empty($o['taxonomy']) ? get_terms(['taxonomy'=>$o['taxonomy'],'hide_empty'=>false]) : [];

        echo '<div class="zl-tabs-wrap"><div class="zl-tabs">';
        foreach (['query'=>'Query Build','layout'=>'Layout Settings','settings'=>'Settings','fields'=>'Field Selection','style'=>'Style'] as $slug=>$label){
            echo '<button type="button" class="zl-tab" data-tab="'.esc_attr($slug).'">'.esc_html($label).'</button>';
        }
        echo '</div><div class="zl-panels">';

        echo '<div class="zl-panel" data-tab="query"><div class="zl-grid2">';
        echo '<label><span>Post Type</span><select name="'.self::META.'[post_type]">';
        foreach($pt_objects as $k=>$obj){ printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($o['post_type'],$k,false), esc_html($obj->labels->singular_name));}
        echo '</select></label>';
        echo '<label><span>Taxonomy</span><select name="'.self::META.'[taxonomy]">';
        foreach($tax_objects as $k=>$obj){ printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($o['taxonomy'],$k,false), esc_html($obj->labels->singular_name));}
        echo '</select></label>';

        $chosen = array_filter(array_map('trim', explode(',', $o['terms'])));
        echo '<div class="zl-colspan2"><span class="zl-label">Terms</span><div class="zl-checks">';
        if(!empty($terms) && !is_wp_error($terms)){ foreach($terms as $t){ $chk=in_array($t->slug,$chosen)?'checked':''; printf('<label><input type="checkbox" name="%s[terms][]" value="%s" %s> %s</label>', self::META, esc_attr($t->slug), $chk, esc_html($t->name)); } }
        else echo '<em>No terms found</em>';
        echo '</div><p class="zl-help">Leave all unchecked to show latest from the post type.</p></div>';

        echo '<label><span>Posts per page</span><input type="number" min="1" name="'.self::META.'[posts_per_page]" value="'.intval($o['posts_per_page']).'"></label>';
        echo '<label><span>Order By</span><select name="'.self::META.'[orderby]">';
        foreach(['date','title','menu_order','meta_value','rand'] as $ob){ printf('<option value="%s" %s>%s</option>',$ob,selected($o['orderby'],$ob,false),ucfirst($ob));}
        echo '</select></label>';
        echo '<label><span>Order</span><select name="'.self::META.'[order]"><option value="DESC" '.selected($o['order'],'DESC',false).'>Descending</option><option value="ASC" '.selected($o['order'],'ASC',false).'>Ascending</option></select></label>';
        echo '<label><span>Meta key (if orderby = meta_value)</span><input type="text" name="'.self::META.'[meta_key]" value="'.esc_attr($o['meta_key']).'"></label>';
        echo '</div>';
        echo '</div>';

        echo '<div class="zl-panel" data-tab="layout">';

        // Layout Type Section
        echo '<div class="zl-field-section">';
        echo '<h3 class="zl-section-title">Layout Type</h3>';
        echo '<p class="zl-help">Choose how your posts are displayed in the grid.</p>';

        $layout_type = isset($o['layout_type']) ? $o['layout_type'] : 'grid';
        echo '<div class="zl-layout-options">';

        $layout_types = [
            'grid' => ['Grid', 'Equal height cards in a responsive grid'],
            'masonry' => ['Masonry', 'Pinterest-style staggered layout'],
            'list' => ['List', 'Horizontal cards with image on the side'],
            'carousel' => ['Carousel', 'Scrollable horizontal layout']
        ];

        foreach ($layout_types as $type => $info) {
            $checked = $layout_type === $type ? 'checked' : '';
            echo '<label class="zl-layout-option">';
            echo '<input type="radio" name="'.self::META.'[layout_type]" value="'.esc_attr($type).'" '.$checked.'>';
            echo '<div class="zl-layout-preview zl-layout-'.esc_attr($type).'">';
            echo '<div class="zl-layout-icon"></div>';
            echo '<div class="zl-layout-info">';
            echo '<strong>'.esc_html($info[0]).'</strong>';
            echo '<span>'.esc_html($info[1]).'</span>';
            echo '</div>';
            echo '</div>';
            echo '</label>';
        }
        echo '</div>';
        echo '</div>';

        // Grid Settings Section
        echo '<div class="zl-field-section">';
        echo '<h3 class="zl-section-title">Grid Settings</h3>';
        echo '<p class="zl-help">Configure the responsive behavior and appearance of your grid.</p>';

        echo '<div class="zl-grid3">';
        echo '<label><span>Columns Desktop</span><input type="number" min="1" max="8" name="'.self::META.'[cols_desktop]" value="'.intval($o['cols_desktop']).'"></label>';
        echo '<label><span>Columns Tablet</span><input type="number" min="1" max="5" name="'.self::META.'[cols_tablet]" value="'.intval($o['cols_tablet']).'"></label>';
        echo '<label><span>Columns Mobile</span><input type="number" min="1" max="3" name="'.self::META.'[cols_mobile]" value="'.intval($o['cols_mobile']).'"></label>';
        echo '<label><span>Image size</span><input type="text" name="'.self::META.'[image_size]" value="'.esc_attr($o['image_size']).'"></label>';
        echo '<label><span>Image aspect ratio</span><input type="text" name="'.self::META.'[image_ratio]" value="'.esc_attr($o['image_ratio']).'"></label>';
        echo '<label><span>Link target</span><select name="'.self::META.'[target]"><option value="_self" '.selected($o['target'],'_self',false).'>Same tab</option><option value="_blank" '.selected($o['target'],'_blank',false).'>New tab</option></select></label>';
        echo '</div>';
        echo '</div>';

        echo '</div>';

        echo '<div class="zl-panel" data-tab="fields">';

        // Core Fields Section
        echo '<div class="zl-field-section">';
        echo '<h3 class="zl-section-title">Core Fields</h3>';
        echo '<p class="zl-help">Select the basic post information to display in your grid.</p>';

        $core_fields = [
            'image' => 'Featured Image',
            'title' => 'Post Title',
            'excerpt' => 'Post Excerpt',
            'date' => 'Publication Date'
        ];

        echo '<div class="zl-checks">';
        foreach($core_fields as $key=>$label){
            $chk = in_array($key,(array)$o['fields']) ? 'checked' : '';
            printf('<label><input type="checkbox" name="%s[fields][]" value="%s" %s> %s</label>',
                self::META, esc_attr($key), $chk, esc_html($label));
        }
        echo '</div>';
        echo '</div>';

        // Custom Meta Fields Section
        $detected = $this->detect_meta_keys($o);
        $categorized_meta = $this->categorize_meta_keys($detected);

        if (!empty($categorized_meta['custom']) || !empty($categorized_meta['contact']) || !empty($categorized_meta['other'])) {
            echo '<div class="zl-field-section">';
            echo '<h3 class="zl-section-title">Custom Fields</h3>';
            echo '<p class="zl-help">Select custom meta fields detected from your posts. These will display in the position area.</p>';

            // Get currently selected custom keys
            $selected_custom = array_filter(array_map('trim', explode(',', $o['custom_keys'])));

            echo '<div class="zl-checks">';

            // Contact/Profile fields first
            if (!empty($categorized_meta['contact'])) {
                foreach($categorized_meta['contact'] as $key) {
                    $chk = in_array($key, $selected_custom) ? 'checked' : '';
                    printf('<label><input type="checkbox" name="%s[custom_meta][]" value="%s" %s> %s <span class="zl-field-type">Contact</span></label>',
                        self::META, esc_attr($key), $chk, esc_html($key));
                }
            }

            // Other custom fields
            $other_fields = array_merge($categorized_meta['custom'], $categorized_meta['other']);
            if (!empty($other_fields)) {
                foreach($other_fields as $key) {
                    $chk = in_array($key, $selected_custom) ? 'checked' : '';
                    printf('<label><input type="checkbox" name="%s[custom_meta][]" value="%s" %s> %s</label>',
                        self::META, esc_attr($key), $chk, esc_html($key));
                }
            }

            echo '</div>';
            echo '</div>';
        }

        // Social Media Fields Section
        if (!empty($categorized_meta['social'])) {
            echo '<div class="zl-field-section">';
            echo '<h3 class="zl-section-title">Social Media Links</h3>';
            echo '<p class="zl-help">Select social media fields to display as icons with links.</p>';

            // Get currently selected social keys
            $selected_social = array_filter(array_map('trim', explode(',', $o['social_keys'])));

            echo '<div class="zl-checks">';
            foreach($categorized_meta['social'] as $key) {
                $chk = in_array($key, $selected_social) ? 'checked' : '';
                $social_type = $this->detect_social_type($key, '');
                $icon_label = $social_type ? ucfirst($social_type) : 'Social Link';
                printf('<label><input type="checkbox" name="%s[social_meta][]" value="%s" %s> %s <span class="zl-field-type">%s</span></label>',
                    self::META, esc_attr($key), $chk, esc_html($key), esc_html($icon_label));
            }
            echo '</div>';
            echo '</div>';
        }

        // Legacy fields for backward compatibility (hidden inputs)
        echo '<input type="hidden" name="'.self::META.'[custom_keys]" value="'.esc_attr($o['custom_keys']).'" id="zl-custom-keys-hidden">';
        echo '<input type="hidden" name="'.self::META.'[social_keys]" value="'.esc_attr($o['social_keys']).'" id="zl-social-keys-hidden">';

        echo '</div>';

        echo '<div class="zl-panel" data-tab="settings"><div class="zl-grid2">';
        echo '<label><span>' . esc_html__('Gap between cards', CGB_TEXT_DOMAIN) . '</span><input type="text" name="'.self::META.'[gap]" value="'.esc_attr($o['gap']).'" placeholder="20px"></label>';
        echo '<label><span>' . esc_html__('Border radius', CGB_TEXT_DOMAIN) . '</span><input type="text" name="'.self::META.'[radius]" value="'.esc_attr($o['radius']).'" placeholder="18px"></label>';
        echo '<label><span>' . esc_html__('Card shadow', CGB_TEXT_DOMAIN) . '</span><input type="text" name="'.self::META.'[shadow]" value="'.esc_attr($o['shadow']).'" placeholder="0 10px 30px rgba(0,0,0,.08)"></label>';
        echo '<label><span>' . esc_html__('Card background', CGB_TEXT_DOMAIN) . '</span><input type="text" class="zl-color" name="'.self::META.'[card_bg]" value="'.esc_attr($o['card_bg']).'"></label>';
        echo '<label><span>' . esc_html__('Card border color', CGB_TEXT_DOMAIN) . '</span><input type="text" class="zl-color" name="'.self::META.'[card_border]" value="'.esc_attr($o['card_border']).'"></label>';
        echo '<label><span>' . esc_html__('Ignore sticky posts', CGB_TEXT_DOMAIN) . '</span><select name="'.self::META.'[ignore_sticky]"><option value="1" '.selected($o['ignore_sticky'],'1',false).'>' . esc_html__('Yes', CGB_TEXT_DOMAIN) . '</option><option value="0" '.selected($o['ignore_sticky'],'0',false).'>' . esc_html__('No', CGB_TEXT_DOMAIN) . '</option></select></label>';
        echo '</div>';
        echo '<div class="zl-help">' . esc_html__('Advanced settings for fine-tuning your grid appearance and behavior.', CGB_TEXT_DOMAIN) . '</div>';
        echo '</div>';

        echo '<div class="zl-panel" data-tab="style"><div class="zl-grid3">';
        echo '<label><span>' . esc_html__('Panel background', CGB_TEXT_DOMAIN) . '</span><input type="text" class="zl-color" name="'.self::META.'[panel_bg]" value="'.esc_attr($o['panel_bg']).'"></label>';
        echo '<label><span>' . esc_html__('Title color', CGB_TEXT_DOMAIN) . '</span><input type="text" class="zl-color" name="'.self::META.'[title_color]" value="'.esc_attr($o['title_color']).'"></label>';
        echo '<label><span>' . esc_html__('Meta color', CGB_TEXT_DOMAIN) . '</span><input type="text" class="zl-color" name="'.self::META.'[meta_color]" value="'.esc_attr($o['meta_color']).'"></label>';
        echo '<label><span>' . esc_html__('Accent color', CGB_TEXT_DOMAIN) . '</span><input type="text" class="zl-color" name="'.self::META.'[accent]" value="'.esc_attr($o['accent']).'"></label>';
        echo '</div>';
        echo '<div class="zl-help">' . esc_html__('Customize the colors used throughout your grid design.', CGB_TEXT_DOMAIN) . '</div>';
        echo '</div>';

        echo '</div></div>';

        // Add preview outside tabs so it's always visible
        echo '<div class="postbox" style="margin-top: 20px;"><div class="postbox-header"><h2>' . esc_html__('Live Preview', CGB_TEXT_DOMAIN) . '</h2></div><div class="inside">';
        echo $this->render_preview($o);
        echo '</div></div>';
    }

    /**
     * Detect available meta keys from sample posts
     *
     * @param array $options Grid configuration options
     * @return array Array of detected meta keys
     */
    private function detect_meta_keys($options) {
        $args = $this->build_query_args($options);
        $args['posts_per_page'] = 5; // Sample more posts for better detection

        $query = new WP_Query($args);
        $keys = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_meta = get_post_meta(get_the_ID());

                foreach ($post_meta as $key => $values) {
                    // Skip private meta keys (starting with _)
                    if (strpos($key, '_') === 0) {
                        continue;
                    }

                    // Skip empty values
                    if (empty($values[0])) {
                        continue;
                    }

                    $keys[$key] = 1;
                }
            }
            wp_reset_postdata();
        }

        // Return up to 50 keys, sorted alphabetically
        $detected_keys = array_keys($keys);
        sort($detected_keys);
        return array_slice($detected_keys, 0, 50);
    }

    /**
     * Categorize meta keys into logical groups
     *
     * @param array $meta_keys Array of detected meta keys
     * @return array Categorized meta keys
     */
    private function categorize_meta_keys($meta_keys) {
        $categories = [
            'social' => [],
            'contact' => [],
            'custom' => [],
            'other' => []
        ];

        foreach ($meta_keys as $key) {
            $key_lower = strtolower($key);

            // Social media patterns
            if (preg_match('/(?:social|facebook|instagram|twitter|linkedin|youtube|tiktok|snapchat|pinterest|whatsapp)/', $key_lower)) {
                $categories['social'][] = $key;
            }
            // Contact/profile patterns
            elseif (preg_match('/(?:phone|email|address|contact|website|url|bio|description|position|title|company|job)/', $key_lower)) {
                $categories['contact'][] = $key;
            }
            // Common custom field patterns
            elseif (preg_match('/(?:custom|meta|field|data|info|details)/', $key_lower)) {
                $categories['custom'][] = $key;
            }
            // Everything else
            else {
                $categories['other'][] = $key;
            }
        }

        // Sort each category
        foreach ($categories as &$category) {
            sort($category);
        }

        return $categories;
    }

    /**
     * Render preview of the grid in admin
     *
     * @param array $options Grid configuration options
     * @return string Preview HTML
     */
    private function render_preview($options) {
        $args = $this->build_query_args($options);
        $args['posts_per_page'] = 3;

        $query = new WP_Query($args);

        ob_start();
        echo '<div class="zl-grid" style="--zl-cols-desktop:3;--zl-cols-tablet:2;--zl-cols-mobile:1;--zl-gap:20px;">';

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                echo '<article class="zl-card">';

                if (has_post_thumbnail()) {
                    echo '<a class="zl-media">' . get_the_post_thumbnail(get_the_ID(), 'large') . '</a>';
                }

                echo '<div class="zl-body">';
                echo '<h3 class="zl-title">' . esc_html(get_the_title()) . '</h3>';
                echo '<div class="zl-meta">' . esc_html(get_post_type_object(get_post_type())->labels->singular_name) . '</div>';
                echo '</div>';
                echo '</article>';
            }
            wp_reset_postdata();
        } else {
            echo '<div class="zl-meta">' . esc_html__('No items found for current settings.', CGB_TEXT_DOMAIN) . '</div>';
        }

        echo '</div>';
        return ob_get_clean();
    }

    /**
     * Save grid configuration meta data
     *
     * @param int $post_id Post ID
     */
    public function save_meta($post_id) {
        // Security checks
        if (!isset($_POST['zl_catgrid_nonce']) ||
            !wp_verify_nonce($_POST['zl_catgrid_nonce'], 'zl_catgrid_save')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can(self::REQUIRED_CAPABILITY, $post_id)) {
            return;
        }

        // Check if this is our post type
        if (get_post_type($post_id) !== self::CPT) {
            return;
        }

        if (!isset($_POST[self::META]) || !is_array($_POST[self::META])) {
            return;
        }

        $defaults = self::defaults();
        $raw_data = $_POST[self::META];
        $sanitized_data = [];

        // Sanitize each field according to its type
        foreach ($defaults as $key => $default_value) {
            if (!isset($raw_data[$key])) {
                continue;
            }

            switch ($key) {
                case 'fields':
                    $sanitized_data[$key] = isset($raw_data[$key]) && is_array($raw_data[$key])
                        ? array_map('sanitize_text_field', $raw_data[$key])
                        : [];
                    break;

                case 'terms':
                    $sanitized_data[$key] = isset($raw_data[$key]) && is_array($raw_data[$key])
                        ? implode(',', array_map('sanitize_title', $raw_data[$key]))
                        : '';
                    break;

                case 'posts_per_page':
                case 'cols_desktop':
                case 'cols_tablet':
                case 'cols_mobile':
                    $sanitized_data[$key] = absint($raw_data[$key]);
                    break;

                case 'post_type':
                case 'taxonomy':
                case 'orderby':
                case 'meta_key':
                    $sanitized_data[$key] = sanitize_key($raw_data[$key]);
                    break;

                case 'order':
                    $sanitized_data[$key] = strtoupper($raw_data[$key]) === 'ASC' ? 'ASC' : 'DESC';
                    break;

                case 'target':
                    $sanitized_data[$key] = $raw_data[$key] === '_blank' ? '_blank' : '_self';
                    break;

                case 'panel_bg':
                case 'title_color':
                case 'meta_color':
                case 'accent':
                case 'card_border':
                    $sanitized_data[$key] = sanitize_hex_color($raw_data[$key]) ?: $default_value;
                    break;

                default:
                    if (is_array($raw_data[$key])) {
                        $sanitized_data[$key] = implode(',', array_map('sanitize_text_field', $raw_data[$key]));
                    } else {
                        $sanitized_data[$key] = sanitize_text_field($raw_data[$key]);
                    }
                    break;
            }
        }

        // Handle new checkbox-based meta field selections
        if (isset($raw_data['custom_meta']) && is_array($raw_data['custom_meta'])) {
            $custom_keys = array_map('sanitize_text_field', $raw_data['custom_meta']);
            $sanitized_data['custom_keys'] = implode(',', $custom_keys);
        }

        if (isset($raw_data['social_meta']) && is_array($raw_data['social_meta'])) {
            $social_keys = array_map('sanitize_text_field', $raw_data['social_meta']);
            $sanitized_data['social_keys'] = implode(',', $social_keys);
        }

        // Update the meta data
        update_post_meta($post_id, self::META, $sanitized_data);
    }

    /**
     * Build WP_Query arguments from grid configuration
     *
     * @param array $options Grid configuration options
     * @return array WP_Query arguments
     */
    private function build_query_args($options) {
        $args = [
            'post_type'           => sanitize_key($options['post_type']),
            'post_status'         => sanitize_key($options['post_status']),
            'posts_per_page'      => absint($options['posts_per_page']),
            'orderby'             => sanitize_key($options['orderby']),
            'order'               => strtoupper($options['order']) === 'ASC' ? 'ASC' : 'DESC',
            'ignore_sticky_posts' => ($options['ignore_sticky'] === '1'),
            'no_found_rows'       => true, // Performance optimization
            'update_post_meta_cache' => false, // We'll get meta manually
            'update_post_term_cache' => false, // We don't need term cache
        ];

        // Handle taxonomy filtering
        $terms = array_filter(array_map('trim', explode(',', $options['terms'])));
        if (!empty($options['taxonomy']) && !empty($terms)) {
            $args['tax_query'] = [[
                'taxonomy' => sanitize_key($options['taxonomy']),
                'field'    => 'slug',
                'terms'    => array_map('sanitize_title', $terms),
                'operator' => 'IN'
            ]];
        }

        // Handle meta key ordering
        if ($options['orderby'] === 'meta_value' && !empty($options['meta_key'])) {
            $args['meta_key'] = sanitize_key($options['meta_key']);
        }

        return $args;
    }

    /**
     * Get SVG icon for social media platforms
     *
     * @param string $name Icon name (facebook, instagram, twitter, linkedin, etc.)
     * @return string SVG markup
     */
    private function svg($name) {
        $icons = [
            'facebook' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M13.5 9H16V6h-2.5C10.6 6 10 8 10 9.8V12H8v3h2v7h3v-7h2.2l.8-3H13v-1.8c0-.6.4-1.2 1.2-1.2z"/></svg>',
            'instagram' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M12 7a5 5 0 105 5 5 5 0 00-5-5zm0 8.2A3.2 3.2 0 1115.2 12 3.2 3.2 0 0112 15.2z"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/><path fill="currentColor" d="M16.5 2h-9A5.5 5.5 0 002 7.5v9A5.5 5.5 0 007.5 22h9a5.5 5.5 0 005.5-5.5v-9A5.5 5.5 0 0016.5 2zm3.5 14.5A3.5 3.5 0 0116.5 20h-9A3.5 3.5 0 014 16.5v-9A3.5 3.5 0 017.5 4h9A3.5 3.5 0 0120 7.5z"/></svg>',
            'twitter' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>',
            'linkedin' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2" fill="currentColor"/></svg>',
            'youtube' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M23 12s0-3.85-.46-5.58A2.9 2.9 0 0020.5 4.38C18.77 4 12 4 12 4s-6.77 0-8.5.38A2.9 2.9 0 001.46 6.42C1 8.15 1 12 1 12s0 3.85.46 5.58A2.9 2.9 0 003.5 19.62C5.23 20 12 20 12 20s6.77 0 8.5-.38a2.9 2.9 0 002.04-2.04C23 15.85 23 12 23 12zM10 15.5v-7L16 12l-6 3.5z"/></svg>',
            'tiktok' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-.88-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>'
        ];

        return isset($icons[$name]) ? $icons[$name] : '';
    }

    /**
     * Handle the category_grid shortcode
     *
     * @param array $atts Shortcode attributes
     * @return string Grid HTML output
     */
    public function shortcode($atts) {
        $attributes = shortcode_atts(['id' => ''], $atts);
        $grid_id = absint($attributes['id']);

        if (!$grid_id) {
            return '<div class="zl-grid-error">' . esc_html__('Grid ID is required.', CGB_TEXT_DOMAIN) . '</div>';
        }

        // Check if grid exists and is published
        $grid_post = get_post($grid_id);
        if (!$grid_post || $grid_post->post_type !== self::CPT || $grid_post->post_status !== 'publish') {
            return '<div class="zl-grid-error">' . esc_html__('Grid not found or not published.', CGB_TEXT_DOMAIN) . '</div>';
        }

        $options = $this->get_meta($grid_id);
        $query = new WP_Query($this->build_query_args($options));

        if (!$query->have_posts()) {
            wp_reset_postdata();
            return '<div class="zl-grid-empty">' . esc_html__('No items found.', CGB_TEXT_DOMAIN) . '</div>';
        }

        $fields = (array) $options['fields'];
        $custom_keys = array_filter(array_map('trim', explode(',', $options['custom_keys'])));
        $social_keys = array_filter(array_map('trim', explode(',', $options['social_keys'])));

        // Debug: Add HTML comment with field information for troubleshooting
        $debug_info = '<!-- ===== CATEGORY GRID BUILDER DEBUG START ===== -->';
        $debug_info .= '<!-- Plugin Version: ' . CGB_VERSION . ' -->';
        $debug_info .= '<!-- CGB Debug: Fields=' . implode(',', $fields) . ' | Custom Keys=' . implode(',', $custom_keys) . ' | Social Keys=' . implode(',', $social_keys) . ' | Post Type=' . $options['post_type'] . ' | Posts Found=' . $query->found_posts . ' -->';
        $debug_info .= '<!-- ===== CATEGORY GRID BUILDER DEBUG END ===== -->';
        $output = $debug_info . "\n";

        // Build CSS custom properties
        $css_vars = [
            '--zl-cols-desktop' => absint($options['cols_desktop']),
            '--zl-cols-tablet'  => absint($options['cols_tablet']),
            '--zl-cols-mobile'  => absint($options['cols_mobile']),
            '--zl-gap'          => esc_attr($options['gap']),
            '--zl-radius'       => esc_attr($options['radius']),
            '--zl-shadow'       => esc_attr($options['shadow']),
            '--zl-panel-bg'     => esc_attr($options['panel_bg']),
            '--zl-title'        => esc_attr($options['title_color']),
            '--zl-meta'         => esc_attr($options['meta_color']),
            '--zl-accent'       => esc_attr($options['accent']),
            '--zl-image-ratio'  => esc_attr($options['image_ratio'])
        ];

        $style_string = '';
        foreach ($css_vars as $property => $value) {
            $style_string .= $property . ':' . $value . ';';
        }

        // Add essential inline CSS to ensure grid works even if external CSS doesn't load
        $inline_css = 'display:grid;grid-template-columns:repeat(var(--zl-cols-desktop,3),1fr);gap:var(--zl-gap,20px);';

        // Add button fix CSS with responsive grid fixes
        $button_css = '<style>
        /* Responsive Grid Fix - Override inline styles */
        @media (max-width: 900px) {
            .zl-grid {
                grid-template-columns: repeat(var(--zl-cols-tablet), minmax(0, 1fr)) !important;
            }
        }
        @media (max-width: 600px) {
            .zl-grid {
                grid-template-columns: repeat(var(--zl-cols-mobile), minmax(0, 1fr)) !important;
            }
        }

        .zl-position .zl-button {
            display: inline-block;
            margin: 5px 0;
            padding: 0;
            border: none;
            background: none;
        }
        .zl-position .zl-button a {
            display: inline-block;
            padding: 12px 24px;
            background: #1e90ff;
            color: white !important;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            text-align: center;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .zl-position .zl-button a:hover {
            background: #0066cc !important;
            color: white !important;
            text-decoration: none;
        }
        .zl-position {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
            line-height: 1.4;
        }

        /* Booking Button Styles - Match Design Colors */
        .zl-position button.booking.bk-large {
            background: #F4D03F !important;
            color: #1c6893 !important;
            border: none !important;
            padding: 0.75rem 1.5rem !important;
            border-radius: 25px !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 12px rgba(244, 208, 63, 0.3) !important;
        }
        .zl-position button.booking.bk-large:hover {
            background: #F7DC6F !important;
            color: #1c6893 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px rgba(244, 208, 63, 0.4) !important;
        }
        .zl-position button.booking.bk-large2 {
            background: #E74C3C !important;
            color: white !important;
            border: none !important;
            padding: 0.75rem 1.5rem !important;
            border-radius: 25px !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3) !important;
        }
        .zl-position button.booking.bk-large2:hover {
            background: #C0392B !important;
            color: white !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px rgba(231, 76, 60, 0.4) !important;
        }

        /* Social Media Icons */
        .fusion-social-networks-wrapper {
            display: flex !important;
            align-items: center;
            gap: 28px !important;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .fusion-social-networks-wrapper a {
            display: inline-block !important;
            width: 28px !important;
            height: 28px !important;
            background-color: #2c5282 !important;
            border-radius: 6px !important;
            text-decoration: none !important;
            transition: all 0.3s ease !important;
            position: relative !important;
            margin: 0 !important;
        }

        .fusion-social-networks-wrapper a:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(44, 82, 130, 0.3) !important;
            opacity: 0.9 !important;
        }

        .fusion-social-networks-wrapper a svg {
            width: 16px !important;
            height: 16px !important;
            fill: white !important;
            color: white !important;
            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
        }

        .fusion-social-networks-wrapper a span {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 16px !important;
            height: 16px !important;
            color: white !important;
            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
        }
        </style>';

        $output .= $button_css . '<div class="zl-grid" style="' . $style_string . $inline_css . '">';

        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $permalink = get_permalink();
            $title = get_the_title();
            $target = $options['target'] === '_blank' ? '_blank' : '_self';

            $output .= '<article class="zl-card" style="border:1px solid #ddd;padding:15px;margin-bottom:15px;">';

            // Debug: Add post-specific debug info
            $position_meta = get_post_meta($post_id, 'position', true);
            $socials_meta = get_post_meta($post_id, 'socials', true);
            $output .= '<!-- Post ' . $post_id . ': Position=' . esc_html($position_meta) . ' | Socials=' . esc_html($socials_meta) . ' -->';

            // Featured image
            if (in_array('image', $fields)) {
                if (has_post_thumbnail()) {
                    $thumbnail = get_the_post_thumbnail($post_id, $options['image_size'], ['loading' => 'lazy']);
                } else {
                    $thumbnail = '<div class="zl-media--placeholder"></div>';
                }
                $output .= '<a class="zl-media" href="' . esc_url($permalink) . '" target="' . esc_attr($target) . '">' . $thumbnail . '</a>';
            }

            $output .= '<div class="zl-body">';

            // Title
            if (in_array('title', $fields)) {
                $output .= '<h3 class="zl-title"><a href="' . esc_url($permalink) . '" target="' . esc_attr($target) . '">' . esc_html($title) . '</a></h3>';
            }

            // Custom meta fields (including position)
            $meta_lines = [];
            foreach ($custom_keys as $custom_key) {
                $meta_value = get_post_meta($post_id, sanitize_key($custom_key), true);
                if ($meta_value !== '') {
                    // Check if this is the "socials" field - handle it separately
                    if ($custom_key === 'socials') {
                        // Parse social media format: facebook=url, instagram=url
                        $social_icons = $this->parse_social_field($meta_value);
                        if ($social_icons) {
                            $meta_lines[] = $social_icons;
                        }
                    } else {
                        // Check if content contains HTML tags (buttons, links)
                        if (strpos($meta_value, '<') !== false && strpos($meta_value, '>') !== false) {
                            // Contains HTML - wrap in div to ensure block display
                            $meta_lines[] = '<div class="position-html-content">' . $meta_value . '</div>';
                        } else {
                            // Plain text - wrap in <p> tags
                            $meta_lines[] = '<p class="position-text-content">' . esc_html($meta_value) . '</p>';
                        }
                    }
                }
            }

            if (!empty($meta_lines)) {
                // Allow more HTML tags for buttons, links, and paragraphs
                $allowed_html = wp_kses_allowed_html('post');
                $allowed_html['button'] = [
                    'type' => true,
                    'class' => true,
                    'id' => true,
                    'onclick' => true,
                    'style' => true
                ];
                $allowed_html['a']['onclick'] = true;
                $allowed_html['a']['style'] = true;
                $allowed_html['a']['class'] = true;
                $allowed_html['p'] = []; // Allow paragraph tags
                $allowed_html['div'] = ['class' => true]; // Allow div with class for social icons

                $meta_content = wp_kses(implode('', $meta_lines), $allowed_html);

                // Add social media icons to position content automatically
                $social_icons = $this->get_social_icons($post_id);
                if ($social_icons) {
                    $meta_content .= $social_icons;
                }

                $output .= '<div class="zl-position">' . $meta_content . '</div>';
            }

            // Social icons are now processed automatically with position field

            // Excerpt
            if (in_array('excerpt', $fields)) {
                $excerpt = wp_trim_words(get_the_excerpt($post_id), 24);
                $output .= '<div class="zl-meta zl-excerpt">' . esc_html($excerpt) . '</div>';
            }

            // Date
            if (in_array('date', $fields)) {
                $date = get_the_date('', $post_id);
                $output .= '<div class="zl-meta zl-date">' . esc_html($date) . '</div>';
            }

            $output .= '</div></article>';
        }

        wp_reset_postdata();
        $output .= '</div>';

        return $output;
    }

    /**
     * Get social media icons for a post
     *
     * @param int $post_id Post ID
     * @return string HTML for social media icons
     */
    private function get_social_icons($post_id) {
        $icons = '';
        $social_debug = [];

        // Primary method: Check for "socials" field with format: facebook=url, instagram=url
        $socials_field = trim((string) get_post_meta($post_id, 'socials', true));
        $social_debug[] = 'socials_field=' . ($socials_field ? 'found' : 'empty');

        if ($socials_field) {
            $social_lines = explode("\n", $socials_field);
            foreach ($social_lines as $line) {
                $line = trim($line);
                if (strpos($line, '=') !== false) {
                    list($platform, $url) = explode('=', $line, 2);
                    $platform = trim(strtolower($platform));
                    $url = trim($url);

                    // Remove square brackets if present: [https://example.com] -> https://example.com
                    if (preg_match('/^\[(.*)\]$/', $url, $matches)) {
                        $url = $matches[1];
                    }

                    if ($url && filter_var($url, FILTER_VALIDATE_URL)) {
                        $icon_type = $this->detect_social_type($platform, $url);
                        if ($icon_type) {
                            // Get SVG content for the platform
                            $svg_content = $this->get_social_svg($icon_type);
                            $icon_data = $this->get_social_icon_data($icon_type);

                            // Create styled social media icon with inline SVG
                            $icons .= '<a class="social-icon social-' . $icon_type . '" data-title="' . ucfirst($icon_type) . '" aria-label="' . $icon_type . '" target="_blank" rel="noopener noreferrer" href="' . esc_url($url) . '"><span>' . $svg_content . '</span></a>';
                            $social_debug[] = $platform . '=svg_icon_created';
                        } else {
                            $social_debug[] = $platform . '=no_icon_type';
                        }
                    } else {
                        $social_debug[] = $platform . '=invalid_url(' . $url . ')';
                    }
                }
            }
        }

        // Add debug info for social media
        $debug_output = '<!-- ===== SOCIAL DEBUG START ===== -->';
        $debug_output .= '<!-- Post ID: ' . $post_id . ' -->';
        $debug_output .= '<!-- Social Debug: ' . implode(', ', $social_debug) . ' -->';
        $debug_output .= '<!-- Plugin Version: ' . CGB_VERSION . ' -->';
        $debug_output .= '<!-- ===== SOCIAL DEBUG END ===== -->';

        if ($icons) {
            return $debug_output . '<div class="fusion-social-networks-wrapper" style="margin-top: 10px;">' . $icons . '</div><!-- Social icons rendered successfully -->';
        } else {
            return $debug_output . '<!-- No social icons generated - check socials field format --><!-- Raw socials field content: "' . esc_html($socials_field) . '" -->';
        }
    }

    /**
     * Get social media icon SVG and color
     *
     * @param string $platform Social media platform
     * @return array Icon data with SVG and color
     */
    private function get_social_icon_data($platform) {
        $plugin_url = plugin_dir_url(__FILE__);

        $icons = [
            'facebook' => [
                'svg' => $plugin_url . 'assets/icons/facebook.svg',
                'color' => '#4A90A4'  // Teal color from your design
            ],
            'instagram' => [
                'svg' => $plugin_url . 'assets/icons/instagram.svg',
                'color' => '#4A90A4'  // Teal color from your design
            ],
            'twitter' => [
                'svg' => $plugin_url . 'assets/icons/twitter.svg',
                'color' => '#4A90A4'
            ],
            'linkedin' => [
                'svg' => $plugin_url . 'assets/icons/linkedin.svg',
                'color' => '#4A90A4'
            ],
            'youtube' => [
                'svg' => $plugin_url . 'assets/icons/youtube.svg',
                'color' => '#4A90A4'
            ],
            'tiktok' => [
                'svg' => $plugin_url . 'assets/icons/tiktok.svg',
                'color' => '#4A90A4'
            ]
        ];

        return isset($icons[$platform]) ? $icons[$platform] : [
            'svg' => '',
            'color' => '#4A90A4'
        ];
    }

    /**
     * Get inline SVG content for social media icons
     *
     * @param string $platform Social media platform
     * @return string Inline SVG HTML
     */
    private function get_social_svg($platform) {
        $svg_content = '';

        switch ($platform) {
            case 'facebook':
                $svg_content = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>';
                break;
            case 'instagram':
                $svg_content = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>';
                break;
            case 'twitter':
                $svg_content = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>';
                break;
            case 'linkedin':
                $svg_content = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>';
                break;
            case 'youtube':
                $svg_content = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>';
                break;
            case 'tiktok':
                $svg_content = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>';
                break;
            default:
                $svg_content = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H6.9C4.29 7 2.2 9.09 2.2 11.7v.6c0 2.61 2.09 4.7 4.7 4.7h4v-1.9H6.9c-1.71 0-3.1-1.39-3.1-3.1V12zM8 13h8v-2H8v2zm9.1-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1v.6c0 1.71-1.39 3.1-3.1 3.1h-4V17h4c2.61 0 4.7-2.09 4.7-4.7v-.6C21.8 9.09 19.71 7 17.1 7z"/></svg>';
        }

        return $svg_content;
    }

    /**
     * Detect social media type from key name or URL
     *
     * @param string $key Meta key name
     * @param string $url Social media URL
     * @return string|false Social type or false if not detected
     */
    private function detect_social_type($key, $url) {
        $key_lower = strtolower($key);

        // Check key name first (more specific patterns)
        if (strpos($key_lower, 'instagram') !== false || $key_lower === 'insta') {
            return 'instagram';
        }
        if (strpos($key_lower, 'facebook') !== false || $key_lower === 'fb') {
            return 'facebook';
        }
        if (strpos($key_lower, 'twitter') !== false || $key_lower === 'x') {
            return 'twitter';
        }
        if (strpos($key_lower, 'linkedin') !== false) {
            return 'linkedin';
        }
        if (strpos($key_lower, 'youtube') !== false) {
            return 'youtube';
        }
        if (strpos($key_lower, 'tiktok') !== false) {
            return 'tiktok';
        }

        // Check URL patterns
        if (strpos($url, 'instagram.com') !== false) {
            return 'instagram';
        }
        if (strpos($url, 'facebook.com') !== false || strpos($url, 'fb.com') !== false) {
            return 'facebook';
        }
        if (strpos($url, 'twitter.com') !== false || strpos($url, 'x.com') !== false) {
            return 'twitter';
        }
        if (strpos($url, 'linkedin.com') !== false) {
            return 'linkedin';
        }
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            return 'youtube';
        }
        if (strpos($url, 'tiktok.com') !== false) {
            return 'tiktok';
        }

        return false;
    }

    /**
     * Parse social media field format (facebook=url, instagram=url) and return HTML icons
     *
     * @param string $social_field The social field content
     * @return string HTML for social icons
     */
    private function parse_social_field($social_field) {
        $icons = '';
        $social_lines = explode("\n", $social_field);

        foreach ($social_lines as $line) {
            $line = trim($line);
            if (strpos($line, '=') !== false) {
                list($platform, $url) = explode('=', $line, 2);
                $platform = trim($platform);
                $url = trim($url);

                if ($url && filter_var($url, FILTER_VALIDATE_URL)) {
                    $icon_type = $this->detect_social_type($platform, $url);
                    if ($icon_type) {
                        $icons .= '<a class="zl-icn" href="' . esc_url($url) . '" target="_blank" rel="noopener">' . $this->svg($icon_type) . '</a>';
                    }
                }
            }
        }

        return $icons ? '<div class="zl-socials">' . $icons . '</div>' : '';
    }
}
} // End class_exists check

// Initialize the plugin
if (!function_exists('cgb_init')) {
    function cgb_init() {
        new ZL_Category_Grid_Builder_131();
    }
    add_action('plugins_loaded', 'cgb_init');
}

// Plugin activation hook
if (!function_exists('cgb_activate')) {
    function cgb_activate() {
        cgb_init();
        flush_rewrite_rules();
        cgb_create_sample_posts();
    }
}

/**
 * Force create sample Team posts (for debugging)
 */
if (!function_exists('cgb_force_create_team_posts')) {
function cgb_force_create_team_posts() {
    if (!post_type_exists('team')) {
        return false;
    }

    $samples = [
        [
            'title' => 'Dr. Sarah Johnson',
            'position' => 'Lead Chiropractor<br><button onclick="alert(\'Contact Dr. Johnson\')" style="margin-top:10px;padding:5px 10px;background:#007cba;color:white;border:none;border-radius:3px;">Contact</button>',
            'socials' => "facebook=https://facebook.com/drjohnson\ninstagram=https://instagram.com/drjohnson"
        ],
        [
            'title' => 'Dr. Mike Chen',
            'position' => 'Sports Therapy Specialist<br><a href="mailto:mike@clinic.com" style="display:inline-block;margin-top:10px;padding:5px 10px;background:#28a745;color:white;text-decoration:none;border-radius:3px;">Email Mike</a>',
            'socials' => "facebook=https://facebook.com/drmike\ninstagram=https://instagram.com/drmike"
        ]
    ];

    foreach ($samples as $sample) {
        $post_id = wp_insert_post([
            'post_title' => $sample['title'],
            'post_content' => 'This is a sample Team member created by Category Grid Builder plugin for testing purposes.',
            'post_status' => 'publish',
            'post_type' => 'team'
        ]);

        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, 'position', $sample['position']);
            update_post_meta($post_id, 'socials', $sample['socials']);
            update_post_meta($post_id, '_cgb_sample_post', '1');

            // Try to assign to team category
            $team_category = get_term_by('slug', 'team', 'category');
            if ($team_category) {
                wp_set_post_categories($post_id, [$team_category->term_id]);
            }
        }
    }

    return true;
}
} // End function_exists check

/**
 * Create sample posts with meta fields for testing
 */
if (!function_exists('cgb_create_sample_posts')) {
function cgb_create_sample_posts() {
    // Check if sample posts already exist
    $existing = get_posts([
        'post_type' => ['post', 'team'],
        'meta_key' => '_cgb_sample_post',
        'meta_value' => '1',
        'posts_per_page' => 1
    ]);

    if (!empty($existing)) {
        return; // Sample posts already exist
    }

    // Determine which post type to use - prefer 'team' if it exists
    $post_type = 'post'; // default
    if (post_type_exists('team')) {
        $post_type = 'team';
    }

    $sample_posts = [
        [
            'title' => 'Dr. Kathy Coutinho',
            'position' => 'Owner, Chiropractor <a href="https://mine.hourmine.com/cpCalendar.aspx?pa=5d3caf3f-b0d5-406a-b1ad-abb95cc9629b" target="_blank" rel="noopener"><button class="booking bk-large">Schedule Appointment</button></a> New Patient? <a href="https://mine.hourmine.com/cpCalendar.aspx?pa=new-patient" target="_blank" rel="noopener"><button class="booking bk-large2">New Patient - Schedule Appointment</button></a>',
            'socials' => 'instagram=https://www.instagram.com/posichiro/
facebook=https://www.facebook.com/posichirova'
        ],
        [
            'title' => 'Dr. John Smith',
            'position' => 'Senior Chiropractor <a href="#" target="_blank"><button class="booking bk-large">Book Consultation</button></a>',
            'socials' => 'instagram=https://www.instagram.com/drjohnsmith/
facebook=https://www.facebook.com/drjohnsmith'
        ],
        [
            'title' => 'Dr. Sarah Johnson',
            'position' => 'Physical Therapist <a href="#" target="_blank"><button class="booking bk-large">Schedule Session</button></a>',
            'socials' => 'instagram=https://www.instagram.com/drsarahjohnson/
facebook=https://www.facebook.com/drsarahjohnson'
        ]
    ];

    foreach ($sample_posts as $sample) {
        $post_id = wp_insert_post([
            'post_title' => $sample['title'],
            'post_content' => 'This is a sample post created by Category Grid Builder plugin for testing purposes.',
            'post_status' => 'publish',
            'post_type' => $post_type
        ]);

        if ($post_id && !is_wp_error($post_id)) {
            // Add meta fields
            update_post_meta($post_id, 'position', $sample['position']);
            update_post_meta($post_id, 'socials', $sample['socials']);
            update_post_meta($post_id, '_cgb_sample_post', '1'); // Mark as sample post

            // If using team post type, try to assign to team category
            if ($post_type === 'team') {
                $team_category = get_term_by('slug', 'team', 'category');
                if ($team_category) {
                    wp_set_post_categories($post_id, [$team_category->term_id]);
                }
            }
        }
    }
}
} // End function_exists check

register_activation_hook(__FILE__, 'cgb_activate');

// Plugin deactivation hook
if (!function_exists('cgb_deactivate')) {
    function cgb_deactivate() {
        flush_rewrite_rules();
    }
}
register_deactivation_hook(__FILE__, 'cgb_deactivate');
