<?php
// Show custom field in backend editor for menu items
function show_custom_icon_url_field($item_id, $item, $depth, $args) {
    // Check if the 'show_icon_url' toggle is enabled in screen options
    $screen_options = get_user_option('manage_nav-menus-columnshidden');
    $hide_icon_field = is_array($screen_options) && in_array('show_icon_url', $screen_options);

    // If toggle is disabled, return without showing the field
    if ($hide_icon_field) {
        return;
    }

    // Get saved icon URL for the menu item
    $icon_url = get_post_meta($item_id, '_icon_url_field', true);
    ?>
    <p class="description description-wide">
        <label for="edit-menu-item-icon-url-<?php echo esc_attr($item_id); ?>">
            <?php _e('Icon URL', 'gyanxp'); ?><br>
            <input type="text" id="edit-menu-item-icon-url-<?php echo esc_attr($item_id); ?>"
                   class="widefat edit-menu-item-icon-url"
                   name="menu-item-icon-url[<?php echo esc_attr($item_id); ?>]"
                   value="<?php echo esc_attr($icon_url); ?>">
        </label>
    </p>
    <?php
}

// Save the custom field data
function save_custom_icon_url_field($menu_id, $menu_item_id, $args) {
    if (!empty($_POST['menu-item-icon-url'][$menu_item_id])) {
        update_post_meta($menu_item_id, '_icon_url_field', sanitize_text_field($_POST['menu-item-icon-url'][$menu_item_id]));
    } else {
        delete_post_meta($menu_item_id, '_icon_url_field');
    }
}

// Ensure custom field is visible by default
function show_icon_url_by_default($hidden, $screen) {
    if ($screen === 'nav-menus') {
        // Remove 'show_icon_url' from the hidden columns array to make it visible by default
        $hidden = array_diff($hidden, ['show_icon_url']);
    }
    return $hidden;
}

// Register all hooks
function register_menu_item_icon_url() {
    add_action('wp_nav_menu_item_custom_fields', 'show_custom_icon_url_field', 10, 4);
    add_action('wp_update_nav_menu_item', 'save_custom_icon_url_field', 10, 3);
    add_filter('default_hidden_columns', 'show_icon_url_by_default', 10, 2);
}

// Initialize the functionality
add_action('after_setup_theme', 'register_menu_item_icon_url');
