<?php
// === Thema-setup ===
function vinyl_thema_setup() {
    // Menu
    register_nav_menus(array(
        'hoofdmenu' => __('Hoofdmenu')
    ));

    // Uitgelichte afbeeldingen (covers)
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'vinyl_thema_setup');


// === Custom Post Type: Langspeelplaten ===
function vinyl_register_posttype() {
    $labels = array(
        'name' => 'Langspeelplaten',
        'singular_name' => 'Langspeelplaat',
        'add_new_item' => 'Nieuwe Langspeelplaat toevoegen',
        'edit_item' => 'Langspeelplaat bewerken',
        'new_item' => 'Nieuwe Langspeelplaat',
        'view_item' => 'Bekijk Langspeelplaat',
        'search_items' => 'Zoek Langspeelplaten',
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-album', // icoon in admin
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true // voor API en Gutenberg
    );

    register_post_type('record', $args);
}
add_action('init', 'vinyl_register_posttype');


// === Custom Fields toevoegen ===
function vinyl_add_custom_metaboxes() {
    add_meta_box('vinyl_info', 'Plaat Informatie', 'vinyl_info_callback', 'record', 'normal', 'high');
}
add_action('add_meta_boxes', 'vinyl_add_custom_metaboxes');

function vinyl_info_callback($post) {
    $artiest = get_post_meta($post->ID, 'artiest', true);
    $jaar = get_post_meta($post->ID, 'jaar', true);
    $genre = get_post_meta($post->ID, 'genre', true);
    $prijs = get_post_meta($post->ID, 'prijs', true);

    ?>
    <p><label>Artiest:</label><br>
        <input type="text" name="artiest" value="<?php echo esc_attr($artiest); ?>" style="width:100%;">
    </p>
    <p><label>Jaar:</label><br>
        <input type="text" name="jaar" value="<?php echo esc_attr($jaar); ?>" style="width:100%;">
    </p>
    <p><label>Genre:</label><br>
        <input type="text" name="genre" value="<?php echo esc_attr($genre); ?>" style="width:100%;">
    </p>
    <p><label>Prijs (€):</label><br>
        <input type="text" name="prijs" value="<?php echo esc_attr($prijs); ?>" style="width:100%;">
    </p>
    <?php
}

function vinyl_save_custom_fields($post_id) {
    if (array_key_exists('artiest', $_POST)) {
        update_post_meta($post_id, 'artiest', $_POST['artiest']);
        update_post_meta($post_id, 'jaar', $_POST['jaar']);
        update_post_meta($post_id, 'genre', $_POST['genre']);
        update_post_meta($post_id, 'prijs', $_POST['prijs']);
    }
}
add_action('save_post', 'vinyl_save_custom_fields');
