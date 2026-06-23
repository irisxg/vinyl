<?php
// THEMA SETUP
function vinyl_thema_setup() {
    register_nav_menus(['hoofdmenu' => __('Hoofdmenu')]);
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'vinyl_thema_setup');

// STYLES EN SCRIPTS
function vinyl_enqueue_styles() {
    wp_enqueue_style('vinyl-style', get_stylesheet_uri());
    wp_enqueue_style('vinyl-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Orbitron:wght@600&display=swap');
    wp_enqueue_style('vinyl-icons', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'vinyl_enqueue_styles');

function vinyl_enqueue_select2() {
    wp_enqueue_style('select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
    wp_enqueue_script('select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], null, true);
}
add_action('admin_enqueue_scripts', 'vinyl_enqueue_select2');

// CUSTOM POST TYPE: LANGSPEELPLATEN
function vinyl_register_posttype() {
    register_post_type('record', [
        'labels' => [
            'name'=>'Langspeelplaten', 'singular_name'=>'Langspeelplaat',
            'add_new_item'=>'Nieuwe Langspeelplaat toevoegen', 'edit_item'=>'Langspeelplaat bewerken',
            'new_item'=>'Nieuwe Langspeelplaat', 'view_item'=>'Bekijk Langspeelplaat',
            'search_items'=>'Zoek Langspeelplaten'
        ],
        'public'=>true, 'has_archive'=>true, 'menu_icon'=>'dashicons-album',
        'supports'=>['title','editor','thumbnail'], 'show_in_rest'=>true
    ]);
}
add_action('init', 'vinyl_register_posttype');

// TAXONOMY GENRES
function vinyl_register_taxonomy_genre() {
    register_taxonomy('genre', ['record'], [
        'hierarchical'=>false,
        'labels'=>[
            'name'=>'Genres','singular_name'=>'Genre','search_items'=>'Zoek genres',
            'all_items'=>'Alle genres','edit_item'=>'Bewerk genre','update_item'=>'Update genre',
            'add_new_item'=>'Nieuw genre toevoegen','new_item_name'=>'Nieuwe genre naam','menu_name'=>'Genres'
        ],
        'show_ui'=>true, 'show_admin_column'=>true, 'query_var'=>true, 'show_in_rest'=>true
    ]);

    foreach(['Pop','Rock','Jazz','Metal','Hip-hop','EDM','Country','Classical','Blues','Funk'] as $genre){
        if(!term_exists($genre,'genre')) wp_insert_term($genre,'genre');
    }
}
add_action('init','vinyl_register_taxonomy_genre');

// CUSTOM METABOXES
function vinyl_add_custom_metaboxes() {
    add_meta_box('vinyl_info','Plaat Informatie','vinyl_info_callback','record','normal','high');
}
add_action('add_meta_boxes','vinyl_add_custom_metaboxes');

function vinyl_info_callback($post) {
    $artiest=get_post_meta($post->ID,'artiest',true);
    $jaar=get_post_meta($post->ID,'jaar',true);
    $prijs=get_post_meta($post->ID,'prijs',true);
    $omschrijving=get_post_meta($post->ID,'omschrijving',true);
    $post_genres=wp_get_object_terms($post->ID,'genre',['fields'=>'ids']);
    $terms=get_terms(['taxonomy'=>'genre','hide_empty'=>false]);
    ?>
    <p><label>Artiest:</label><br><input type="text" name="artiest" value="<?php echo esc_attr($artiest); ?>" style="width:100%;"></p>
    <p><label>Jaar:</label><br><input type="text" name="jaar" value="<?php echo esc_attr($jaar); ?>" style="width:100%;"></p>
    <p><label>Prijs (€):</label><br><input type="text" name="prijs" value="<?php echo esc_attr($prijs); ?>" style="width:100%;"></p>
    <p><label>Omschrijving:</label><br><textarea name="omschrijving" style="width:100%;" rows="4"><?php echo esc_textarea($omschrijving); ?></textarea></p>
    <p><label>Genre(s):</label><br>
        <select name="record_genre[]" multiple style="width:100%;" class="vinyl-genre-select">
            <?php foreach($terms as $term): $sel=in_array($term->term_id,$post_genres)?'selected':''; ?>
                <option value="<?php echo esc_attr($term->term_id); ?>" <?php echo $sel; ?>><?php echo esc_html($term->name); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p><label>Tracklist (1 per regel):</label><br>
        <textarea name="tracks" style="width:100%;" rows="6"><?php echo esc_textarea(get_post_meta($post->ID,'tracks',true)); ?></textarea></p>
    <script>
        jQuery(function($){$('.vinyl-genre-select').select2({placeholder:'Selecteer genre(s)...',allowClear:true});});
    </script>
    <?php
}

// OPSLAAN CUSTOM FIELDS
function vinyl_save_custom_fields($post_id) {
    if(isset($_POST['artiest'])){
        update_post_meta($post_id,'artiest',sanitize_text_field($_POST['artiest']));
        update_post_meta($post_id,'jaar',sanitize_text_field($_POST['jaar']));
        update_post_meta($post_id,'prijs',sanitize_text_field($_POST['prijs']));
        update_post_meta($post_id,'omschrijving',sanitize_textarea_field($_POST['omschrijving']));
        update_post_meta($post_id,'tracks',sanitize_textarea_field($_POST['tracks']));
    }
    if(isset($_POST['record_genre'])){
        wp_set_object_terms($post_id,array_map('intval',$_POST['record_genre']),'genre',false);
    }
}
add_action('save_post','vinyl_save_custom_fields');

// TRACKLIST TONEN
function vinyl_display_tracklist($post_id){
    $tracks=get_post_meta($post_id,'tracks',true);
    if(!$tracks) return;
    $nummer=1;
    echo '<ul style="padding-left:0; list-style:none;">';
    foreach(array_filter(array_map('trim',explode("\n",$tracks))) as $t){
        if(in_array($t,['Kant A','Kant B','Tracklist'])){$nummer=1; echo '<li style="font-weight:bold;margin-top:10px;">'.esc_html($t).'</li>';}
        else {echo '<li>'.$nummer.'. '.esc_html($t).'</li>'; $nummer++;}
    }
    echo '</ul>';
}

// ZOEKFUNCTIE: TITEL, ARTIEST, GENRE
function vinyl_search_records($query){
    if(!is_admin() && $query->is_main_query() && $query->is_search() && $query->get('post_type')==='record'){
        $term=$query->get('s');
        if($term){
            $query->set('s','');
            $query->set('meta_query',[['key'=>'artiest','value'=>$term,'compare'=>'LIKE']]);
            $query->set('tax_query',[['taxonomy'=>'genre','field'=>'name','terms'=>$term,'operator'=>'LIKE']]);
            add_filter('posts_where', function($where,$q) use($term){
                global $wpdb; 
                if($q->get('post_type')==='record') $where.=$wpdb->prepare(" OR {$wpdb->posts}.post_title LIKE %s",'%'.$wpdb->esc_like($term).'%');
                return $where;
            },10,2);
        }
    }
}
add_action('pre_get_posts','vinyl_search_records');

// MENU ITEMS POST TYPE
function vinyl_register_menu_items(){
    register_post_type('menu_item',[
        'labels'=>['name'=>'Menu Items','singular_name'=>'Menu Item','add_new_item'=>'Voeg nieuw menu-item toe','edit_item'=>'Bewerk menu-item','all_items'=>'Alle menu-items'],
        'public'=>true,'show_in_rest'=>true,'supports'=>['title','custom-fields','page-attributes'],'menu_position'=>20
    ]);
}
add_action('init','vinyl_register_menu_items');

// ADMIN OVERZICHT MENU ITEMS
function vinyl_menu_columns($cols){$cols['title']='Titel'; $cols['url']='URL'; $cols['parent']='Parent'; return $cols;}
add_filter('manage_menu_item_posts_columns','vinyl_menu_columns');

function vinyl_menu_columns_content($col,$id){
    if($col==='url') echo get_post_meta($id,'url',true)?:'-';
    if($col==='parent') echo ($p=wp_get_post_parent_id($id))?get_the_title($p):'-';
}
add_action('manage_menu_item_posts_custom_column','vinyl_menu_columns_content',10,2);

function vinyl_admin_menu_styles(){
    echo '<style>.wp-list-table .column-url{width:200px}.wp-list-table .column-parent{width:150px}</style>';
}
add_action('admin_head','vinyl_admin_menu_styles');

// REST API: MENU ITEMS
function vinyl_register_menu_endpoint(){register_rest_route('vinyl/v1','/menu',['methods'=>'GET','callback'=>'vinyl_get_menu_items']);}
add_action('rest_api_init','vinyl_register_menu_endpoint');

function vinyl_get_menu_items(){
    $posts=get_posts(['post_type'=>'menu_item','posts_per_page'=>-1,'orderby'=>'menu_order','order'=>'ASC']);
    $menu=[];
    foreach($posts as $p) $menu[]=['title'=>$p->post_title,'url'=>get_post_meta($p->ID,'url',true)?:'#','id'=>$p->ID,'parent'=>$p->post_parent];
    return build_menu_hierarchy($menu);
}

function build_menu_hierarchy($items,$parent_id=0){
    $menu=[];
    foreach($items as $i) if($i['parent']==$parent_id){$i['children']=build_menu_hierarchy($items,$i['id'])?:[];$menu[]=$i;}
    return $menu;
}

// AUTOMATISCH PAGINA AANMAKEN BIJ NIEUW MENU ITEM
function vinyl_create_page_for_menu_item($id,$post,$update){
    if($post->post_type!=='menu_item'||$update) return;
    $slug=sanitize_title($post->post_title);
    if(get_page_by_path($slug)) return;
    $pid=wp_insert_post(['post_title'=>$post->post_title,'post_content'=>'Dit is een testpagina voor '.$post->post_title.'.','post_status'=>'publish','post_type'=>'page','post_name'=>$slug]);
    if($pid) update_post_meta($id,'url',get_permalink($pid));
}
add_action('save_post_menu_item','vinyl_create_page_for_menu_item',10,3);
