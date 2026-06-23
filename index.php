<?php get_header(); ?>

<main id="content" class="site-content">

  <div class="hero-section" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/headerafbeeldinglp.jpg');">
    <h1 class="page-title">Onze Vinyl Collectie</h1>
    <p class="intro-text">Ontdek unieke langspeelplaten, tijdloze artiesten en exclusieve releases.</p>
  </div>

  <button class="sidebar-toggle">Filters</button>

  <div class="content-area">

    <aside class="sidebar-filters">
      <h3>Filter op genre</h3>
      <div class="filter-item see-all-item">
        <a href="<?php echo get_post_type_archive_link('record'); ?>" class="see-all-button">Zie alles</a>
      </div>

      <div class="filter-accordion">
        <?php
        $genres = get_terms([
          'taxonomy' => 'genre',
          'hide_empty' => false,
          'orderby' => 'name',
          'order' => 'ASC',
        ]);

        //genres indelen
        $groepen = [
          'Pop'=>[], 'Rock'=>[], 'Jazz'=>[], 'Hip-Hop'=>[],
          'Dance / Electronic'=>[], 'Soul / R&B'=>[], 'Mattel / Kinder'=>[],
          'Classical'=>[], 'Country / Folk'=>[], 'Metal'=>[], 'Overig'=>[]
        ];

        foreach ($genres as $genre) {
          $naam = strtolower($genre->name);
          if(strpos($naam,'pop')!==false) $groepen['Pop'][]=$genre;
          elseif(strpos($naam,'rock')!==false) $groepen['Rock'][]=$genre;
          elseif(strpos($naam,'jazz')!==false) $groepen['Jazz'][]=$genre;
          elseif(strpos($naam,'hip')!==false || strpos($naam,'rap')!==false) $groepen['Hip-Hop'][]=$genre;
          elseif(strpos($naam,'dance')!==false || strpos($naam,'electro')!==false || strpos($naam,'house')!==false || strpos($naam,'techno')!==false) $groepen['Dance / Electronic'][]=$genre;
          elseif(strpos($naam,'soul')!==false || strpos($naam,'r&b')!==false || strpos($naam,'funk')!==false || strpos($naam,'disco')!==false) $groepen['Soul / R&B'][]=$genre;
          elseif(strpos($naam,'kids')!==false || strpos($naam,'kinder')!==false || strpos($naam,'mattel')!==false || strpos($naam,'disney')!==false) $groepen['Mattel / Kinder'][]=$genre;
          elseif(strpos($naam,'classic')!==false || strpos($naam,'orchestra')!==false || strpos($naam,'piano')!==false || strpos($naam,'symphony')!==false) $groepen['Classical'][]=$genre;
          elseif(strpos($naam,'metal')!==false) $groepen['Metal'][]=$genre;
          elseif(strpos($naam,'country')!==false || strpos($naam,'folk')!==false) $groepen['Country / Folk'][]=$genre;
          else $groepen['Overig'][]=$genre;
        }

        foreach($groepen as $groepnaam => $lijst){
          if(!empty($lijst)){
            echo '<div class="filter-item">';
            echo '<button class="filter-toggle">'.esc_html($groepnaam).'</button>';
            echo '<ul class="filter-sublist">';
            foreach($lijst as $genre){
              echo '<li><a href="'.add_query_arg('genre',$genre->slug).'">'.esc_html($genre->name).'</a></li>';
            }
            echo '</ul></div>';
          }
        }
        ?>
      </div>

      <h3>Meer filters</h3>
      <div class="filter-accordion">
        <?php
        $extra_sort = [
          'Artiest'=>['A → Z'=>'artiest_asc','Z → A'=>'artiest_desc'],
          'Jaar'=>['Nieuw → Oud'=>'jaar_desc','Oud → Nieuw'=>'jaar_asc'],
          'Prijs'=>['Laag → Hoog'=>'prijs_asc','Hoog → Laag'=>'prijs_desc']
        ];

        foreach($extra_sort as $titel => $options){
          echo '<div class="filter-item">';
          echo '<button class="filter-toggle">'.esc_html($titel).'</button>';
          echo '<ul class="filter-sublist">';
          foreach($options as $label => $sort_key){
            echo '<li><a href="'.add_query_arg('sort',$sort_key).'">'.esc_html($label).'</a></li>';
          }
          echo '</ul></div>';
        }
        ?>
      </div>
    </aside>

    <div class="grid-container">
      <?php
      $args = ['post_type' => 'record', 'posts_per_page' => -1];

      // filter op genre
      if(!empty($_GET['genre'])){
        $args['tax_query'] = [[
          'taxonomy' => 'genre',
          'field' => 'slug',
          'terms' => sanitize_text_field($_GET['genre']),
        ]];
      }

      // sorteren
      if(!empty($_GET['sort'])){
        switch(sanitize_text_field($_GET['sort'])){
          case 'artiest_asc': $args['meta_key']='artiest'; $args['orderby']='meta_value'; $args['order']='ASC'; break;
          case 'artiest_desc': $args['meta_key']='artiest'; $args['orderby']='meta_value'; $args['order']='DESC'; break;
          case 'jaar_asc': $args['meta_key']='jaar'; $args['orderby']='meta_value_num'; $args['order']='ASC'; break;
          case 'jaar_desc': $args['meta_key']='jaar'; $args['orderby']='meta_value_num'; $args['order']='DESC'; break;
          case 'prijs_asc': $args['meta_key']='prijs'; $args['orderby']='meta_value_num'; $args['order']='ASC'; break;
          case 'prijs_desc': $args['meta_key']='prijs'; $args['orderby']='meta_value_num'; $args['order']='DESC'; break;
        }
      }

      $loop = new WP_Query($args);

      if($loop->have_posts()):
        while($loop->have_posts()): $loop->the_post(); ?>
          <div class="record">
            <?php if(has_post_thumbnail()): ?>
              <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
            <?php endif; ?>
            <div class="record-info">
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

              <?php
              $artiest = get_post_meta(get_the_ID(),'artiest',true);
              $jaar = get_post_meta(get_the_ID(),'jaar',true);
              $prijs = get_post_meta(get_the_ID(),'prijs',true);

              if($artiest) echo '<p>Artiest: '.esc_html($artiest).'</p>';
              if($jaar) echo '<p>Jaar: '.esc_html($jaar).'</p>';
              if($prijs) echo '<p>Prijs: €'.esc_html($prijs).'</p>';

              // genres tonen
              $genres = wp_get_post_terms(get_the_ID(), 'genre', array('fields' => 'names'));
              if(!empty($genres)){
                echo '<p>Genre: '.implode(', ', $genres).'</p>';
              }
              ?>
            </div>
          </div>
        <?php endwhile;
      else:
        echo '<p class="no-results">Geen platen gevonden.</p>';
      endif;

      wp_reset_postdata();
      ?>
    </div>

  </div>
</main>

<!-- accordion en sidebar toggle -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.filter-toggle').forEach(button => {
    button.addEventListener('click', () => {
      button.classList.toggle('active');
      const sublist = button.nextElementSibling;
      sublist.style.display = sublist.style.display === 'block' ? 'none' : 'block';
    });
  });

  const sidebar = document.querySelector('.sidebar-filters');
  const toggleBtn = document.querySelector('.sidebar-toggle');
  if(sidebar && toggleBtn){
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('expanded');
      toggleBtn.textContent = sidebar.classList.contains('expanded') ? 'Sluiten' : 'Filters';
      if(sidebar.classList.contains('expanded')) sidebar.scrollIntoView({behavior: 'smooth'});
    });
  }
});
</script>

<?php get_footer(); ?>
