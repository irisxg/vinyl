<?php get_header(); ?>
<div class="site-wrapper">
  <main class="record-detail">
    <a href="<?php echo esc_url(get_post_type_archive_link('record')); ?>" class="back-button">← Terug naar collectie</a>

    <div class="record-detail-container">
      <div class="record-image">
        <?php if (has_post_thumbnail()) the_post_thumbnail('large'); 
        else echo '<img src="' . get_template_directory_uri() . '/images/default-record.jpg" alt="Geen afbeelding">'; ?>
      </div>

      <div class="record-info">
        <h1><?php the_title(); ?></h1>
        <p>Artiest: <?php echo esc_html(get_post_meta(get_the_ID(), 'artiest', true)); ?></p>
        <p>Jaar: <?php echo esc_html(get_post_meta(get_the_ID(), 'jaar', true)); ?></p>
        <p>Prijs: €<?php echo esc_html(get_post_meta(get_the_ID(), 'prijs', true)); ?></p>

        <button class="toggle-omschrijving">Omschrijving</button>
        <div class="record-omschrijving">
          <?php echo nl2br(esc_html(get_post_meta(get_the_ID(), 'omschrijving', true))); ?>
        </div>

        <button class="toggle-tracks">Tracklist</button>
        <div class="record-tracks">
          <?php vinyl_display_tracklist(get_the_ID()); ?>
        </div>
      </div>
    </div>
  </main>
</div>
<?php get_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const toggle = (btnSelector, contentSelector, openText, closeText) => {
    const btn = document.querySelector(btnSelector);
    const content = document.querySelector(contentSelector);
    btn.addEventListener('click', function() {
      if (content.style.display === 'block') {
        content.style.display = 'none'; btn.textContent = openText;
      } else {
        content.style.display = 'block'; btn.textContent = closeText;
      }
    });
  };
  toggle('.toggle-omschrijving', '.record-omschrijving', 'Omschrijving', 'Sluiten');
  toggle('.toggle-tracks', '.record-tracks', 'Tracklist', 'Sluiten');
});
</script>
