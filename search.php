<body <?php body_class(); ?>>
  <div class="site-wrapper">
    <?php get_header(); ?>

    <main class="record-archive search-results-page">
      <?php if (have_posts()) : ?>
        <h1 class="page-title search-title">
          Zoekresultaten voor: "<?php echo isset($_GET['s']) ? esc_html($_GET['s']) : ''; ?>"
        </h1>

        <div class="grid-container search-grid">
          <?php while (have_posts()) : the_post(); ?>
            <div class="record search-record">
              <a href="<?php the_permalink(); ?>">
                <?php 
                if (has_post_thumbnail()) {
                    the_post_thumbnail('medium');
                } else {
                    echo '<img src="' . get_template_directory_uri() . '/images/default-record.jpg" alt="Geen afbeelding">';
                }
                ?>
              </a>
              <div class="record-info search-record-info">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                
                <?php if ($artiest = get_post_meta(get_the_ID(), 'artiest', true)) : ?>
                  <p>Artiest: <?php echo esc_html($artiest); ?></p>
                <?php endif; ?>
                
                <?php if ($genre = get_post_meta(get_the_ID(), 'genre', true)) : ?>
                  <p>Genre: <?php echo esc_html($genre); ?></p>
                <?php endif; ?>
                
                <?php if ($prijs = get_post_meta(get_the_ID(), 'prijs', true)) : ?>
                  <p>Prijs: €<?php echo esc_html($prijs); ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endwhile; ?>
        </div>

        <?php the_posts_pagination(); ?>

      <?php else : ?>
        <p class="no-results" style="text-align: center; font-size: 1.5rem; margin-top: 50px;">
          Geen resultaten gevonden voor: "<?php echo isset($_GET['s']) ? esc_html($_GET['s']) : ''; ?>"
        </p>
      <?php endif; ?>
    </main>

    <?php get_footer(); ?>
  </div>
  <?php wp_footer(); ?>
</body>
