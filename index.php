<?php get_header(); ?>

<div id="content">
    <h2>Vinyl Collectie</h2>

    <?php
    // De loop: toon de platen (custom post type 'record')
    if ( have_posts() ) :
        echo '<div class="record-grid">';
        while ( have_posts() ) : the_post();
            ?>
            <div class="record">
                <a href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php endif; ?>
                    <div class="record-info">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo get_post_meta(get_the_ID(), 'artiest', true); ?></p>
                        <p><strong>Jaar:</strong> <?php echo get_post_meta(get_the_ID(), 'jaar', true); ?></p>
                    </div>
                </a>
            </div>
            <?php
        endwhile;
        echo '</div>';
    else :
        echo '<p>Geen platen gevonden.</p>';
    endif;
    ?>
</div>

<?php get_footer(); ?>
