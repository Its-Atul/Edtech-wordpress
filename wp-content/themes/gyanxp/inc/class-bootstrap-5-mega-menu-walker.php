<?php
class Bootstrap_5_Mega_Menu_Walker extends Walker_Nav_Menu {
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        if ($depth === 0 && $args->walker->has_children) {
            $output .= '<div class="dropdown-menu menu-list p-4 w-100"><div class="row">';
        } elseif ($depth === 0) {
            $output .= '<div class="dropdown-menu menu-list p-4"><div class="row">';
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        if ($depth === 0) {
            $output .= '</div></div>';
        }
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        // Fetch the icon URL from the custom field
        $icon_url = get_post_meta($item->ID, '_icon_url_field', true);  // Custom field '_icon_url_field'
        $icon_html = '';
        if ($icon_url) {
            $icon_html = '<div class="menu-icon"><img src="' . esc_url($icon_url) . '" alt="' . esc_attr($item->title) . '" width="100%" height="100%"></div>';
        }

        // Level 0 - Check if it has children
        if ($depth === 0 && $args->walker->has_children) {
            $output .= '<li class="nav-item">';
            $output .= '<a class="nav-link dropdown-list" href="' . esc_url($item->url) . '" id="menu-item-' . $item->ID . '" role="button" data-bs-toggle="dropdown" aria-expanded="false">';
            $output .= esc_html($item->title) . '</a>';
        } 
        // Level 1 - Check if there are Level 2 items (children)
        elseif ($depth === 1) {
            $has_children = !empty($item->classes) && in_array('menu-item-has-children', $item->classes);
            
            if ($has_children) {
                $output .= '<div class="col-md-3"><h6 class="dropdown-header text-dark fs-6 fw-bolder mb-3 border-bottom pb-2">' . esc_html($item->title) . '</h6>';
            } else {
                $output .= '<a class="dropdown-item" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
            }
        }
        // Level 2 - Submenu item
        elseif ($depth === 2) {
            if (!empty($item->description) || !empty($icon_html)) {
                $output .= '<div class="d-flex mb-3 gap-2">';
                
                // Display icon on the left
                if (!empty($icon_html)) {
                    $output .= $icon_html;
                }
                
                // Display title and description on the right
                $output .= '<div class="justify-content-start">';
                $output .= '<a class="dropdown-item mb-0 fs-6 fw-bolder text-dark ps-0" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';

                // Only display description if it is not empty
                if (!empty($item->description)) {
                    $output .= '<span class="small text-muted">' . esc_html($item->description) . '</span>';
                }
                $output .= '</div>'; // End description div
                $output .= '</div>'; // End flex container
            } else {
                $output .= '<a class="dropdown-item" href="' . esc_url($item->url) . '">' . $icon_html . esc_html($item->title) . '</a>';
            }
        } 
        // For all other depths
        else {
            $output .= '<li class="nav-item"><a class="nav-link" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a></li>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ($depth === 1) {
            if (empty($item->classes) || !in_array('menu-item-has-children', $item->classes)) {
                $output .= '</a>';
            } else {
                $output .= '</div>';
            }
        }
    }
}
