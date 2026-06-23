<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="main-header">
  <div class="header-container">
    <div class="logo">
      <a href="<?php echo home_url(); ?>">Vinyl Collectie</a>
    </div>

    <div class="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <nav class="main-nav">
      <div class="search-bar">
        <form method="get" action="<?php echo esc_url(get_post_type_archive_link('record')); ?>">
          <input 
            type="text" 
            name="s" 
            placeholder="Zoeken op titel, artiest of genre..." 
            value="<?php echo isset($_GET['s']) ? esc_attr($_GET['s']) : ''; ?>"
          >
          <button type="submit"><i class="fa fa-search"></i></button>
        </form>
      </div>

      <ul class="dynamic-menu">
        <?php
        // REST API ophalen
        $response = wp_remote_get(site_url('/wp-json/vinyl/v1/menu'));
        if(is_array($response) && !is_wp_error($response)) {
            $body = wp_remote_retrieve_body($response);
            $menu_items = json_decode($body, true);
        } else {
            $menu_items = [];
        }

        // Recursieve functie om menu-items te renderen
        function render_menu_items($items) {
            foreach($items as $item) {
                echo '<li>';
                echo '<a href="' . esc_url($item['url']) . '">' . esc_html($item['title']) . '</a>';
                if(isset($item['children']) && count($item['children'])) {
                    echo '<ul class="sub-menu">';
                    render_menu_items($item['children']);
                    echo '</ul>';
                }
                echo '</li>';
            }
        }
        render_menu_items($menu_items);
        ?>
      </ul>
    </nav>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const hamburger = document.querySelector('.hamburger');
        const nav = document.querySelector('.main-nav');

        hamburger.addEventListener('click', () => {
            nav.classList.toggle('active');
        });
    });
  </script>
</header>
