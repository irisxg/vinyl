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
        $genres = get_terms(['taxonomy'=>'genre','hide_empty'=>false,'orderby'=>'name']);
        $groepen = ['Pop'=>[], 'Rock'=>[], 'Jazz'=>[], 'Hip-Hop'=>[], 'Dance / Electronic'=>[], 'Soul / R&B'=>[], 'Mattel / Kinder'=>[], 'Classical'=>[], 'Country / Folk'=>[], 'Metal'=>[], 'Overig'=>[]];

        foreach($genres as $g){
          $n = strtolower($g->name);
          if(strpos($n,'pop')!==false) $groepen['Pop'][]=$g;
          elseif(strpos($n,'rock')!==false) $groepen['Rock'][]=$g;
          elseif(strpos($n,'jazz')!==false) $groepen['Jazz'][]=$g;
          elseif(strpos($n,'hip')!==false || strpos($n,'rap')!==false) $groepen['Hip-Hop'][]=$g;
          elseif(strpos($n,'dance')!==false || strpos($n,'electro')!==false || strpos($n,'house')!==false || strpos($n,'techno')!==false) $groepen['Dance / Electronic'][]=$g;
          elseif(strpos($n,'soul')!==false || strpos($n,'r&b')!==false || strpos($n,'funk')!==false || strpos($n,'disco')!==false) $groepen['Soul / R&B'][]=$g;
          elseif(strpos($n,'kids')!==false || strpos($n,'kinder')!==false || strpos($n,'mattel')!==false || strpos($n,'disney')!==false) $groepen['Mattel / Kinder'][]=$g;
          elseif(strpos($n,'classic')!==false || strpos($n,'orchestra')!==false || strpos($n,'piano')!==false || strpos($n,'symphony')!==false) $groepen['Classical'][]=$g;
          elseif(strpos($n,'metal')!==false) $groepen['Metal'][]=$g;
          elseif(strpos($n,'country')!==false || strpos($n,'folk')!==false) $groepen['Country / Folk'][]=$g;
          else $groepen['Overig'][]=$g;
        }

        foreach($groepen as $gnaam => $lijst){
          if($lijst){
            echo '<div class="filter-item"><button class="filter-toggle">'.$gnaam.'</button><ul class="filter-sublist">';
            foreach($lijst as $g) echo '<li><a href="'.add_query_arg('genre',$g->slug).'">'.$g->name.'</a></li>';
            echo '</ul></div>';
          }
        }
        ?>
      </div>

      <h3>Meer filters</h3>
      <div class="filter-accordion">
        <?php
        $extra_sort = ['Artiest'=>['A → Z'=>'artiest_asc','Z → A'=>'artiest_desc'],'Jaar'=>['Nieuw → Oud'=>'jaar_desc','Oud → Nieuw'=>'jaar_asc'],'Prijs'=>['Laag → Hoog'=>'prijs_asc','Hoog → Laag'=>'prijs_desc']];
        foreach($extra_sort as $t => $opt){
          echo '<div class="filter-item"><button class="filter-toggle">'.$t.'</button><ul class="filter-sublist">';
          foreach($opt as $label=>$sort) echo '<li><a href="'.add_query_arg('sort',$sort).'">'.$label.'</a></li>';
          echo '</ul></div>';
        }
        ?>
      </div>

    </aside>

    <div class="grid-container">
      <?php
      $args = ['post_type'=>'record','posts_per_page'=>-1];

      if(!empty($_GET['genre'])) $args['tax_query']=[['taxonomy'=>'genre','field'=>'slug','terms'=>sanitize_text_field($_GET['genre'])]];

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
            <?php if(has_post_thumbnail()): ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a><?php endif; ?>
            <div class="record-info">
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <?php
              $artiest=get_post_meta(get_the_ID(),'artiest',true);
              $jaar=get_post_meta(get_the_ID(),'jaar',true);
              $prijs=get_post_meta(get_the_ID(),'prijs',true);

              if($artiest) echo '<p>Artiest: '.$artiest.'</p>';
              if($jaar) echo '<p>Jaar: '.$jaar.'</p>';
              if($prijs) echo '<p>Prijs: €'.$prijs.'</p>';

              $genres=wp_get_post_terms(get_the_ID(),'genre',['fields'=>'names']);
              if($genres) echo '<p>Genre: '.implode(', ',$genres).'</p>';
              ?>
            </div>
          </div>
        <?php endwhile;
      else: echo '<p class="no-results">Geen platen gevonden.</p>'; endif;

      wp_reset_postdata();
      ?>
    </div>

  </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.filter-toggle').forEach(btn=>{
    btn.addEventListener('click', ()=>{btn.classList.toggle('active'); const sub=btn.nextElementSibling; sub.style.display=sub.style.display==='block'?'none':'block';});
  });

  const sidebar=document.querySelector('.sidebar-filters');
  const toggleBtn=document.querySelector('.sidebar-toggle');
  if(sidebar && toggleBtn){
    toggleBtn.addEventListener('click', ()=>{
      sidebar.classList.toggle('expanded');
      toggleBtn.textContent = sidebar.classList.contains('expanded') ? 'Sluiten' : 'Filters';
      if(sidebar.classList.contains('expanded')) sidebar.scrollIntoView({behavior:'smooth'});
    });
  }
});
</script>

<?php get_footer(); ?>
