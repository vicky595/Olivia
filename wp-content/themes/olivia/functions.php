<?php 

// function load_stylesheets()
// {
//     wp_register_style('style', get_template_directory_uri(). '/css/style.css', array(), 1, 'all');
//     wp_enqueue_style('style');

//     wp_register_style('bootstrap', get_template_directory_uri(). '/css/bootstrap.css', array(), 1, 'all');
//     wp_enqueue_style('bootstrap');

//     wp_register_style('shortcut icon', get_template_directory_uri(). '/images/favicon.png', array(), 1, 'all');
//     wp_enqueue_style('shortcut icon');

//     wp_register_style('icon', get_template_directory_uri(). '/images/favicon.png', array(), 1, 'all');
//     wp_enqueue_style('icon');

//     wp_register_style('responsive', get_template_directory_uri(). '/css/responsive.css', array(), 1, 'all');
//     wp_enqueue_style('responsive');
// }
// add_action('wp_enqueue_script', 'load_stylesheet');

function olivia_get_post_by_post_type($post_type, $num_of_post){
	$data = array();

	$posts = get_posts([
		'post_type' => $post_type,
		'post_status' => 'publish',
		'numberposts' => $num_of_post,
		'order'    => 'DESC'
	]);
	foreach ($posts as $key => $post) {
		$data[$key] = $post;

		$meta = get_post_meta( $post->ID );

		$data[$key]->meta_information = $meta;
	}
	// echo "<pre>";
	// print_r($data);
	// exit;
	return $data;
}

function olivia_get_post_by_post_type_extra($post_type, $num_of_post, $order, $status){
	$data = array();

	$posts = get_posts([
		'post_type' 	=> $post_type,
		'post_status' 	=> $status,
		'numberposts' 	=> $num_of_post,
		'order'    		=> $order
	]);
	foreach ($posts as $key => $post) {
		$data[$key] = $post;

		$meta = get_post_meta( $post->ID );

		$data[$key]->meta_information = $meta;
	}
	return $data;
}

function olivia_acf_link_field_data($val){
	$res = unserialize($val);
	return $res;
}
function olivia_acf_checkbox_field_data($val){
	$res = unserialize($val);
	return $res;
}
function olivia_acf_image_field_data($img_id){
	// $res = unserialize($val);
	$img = wp_get_attachment_url( $img_id );
	// exit;
	return $img;
}
function olivia_get_all_tax_by_post_type($post_type, $num_of_terms){
	$term_data = array();
	$terms = get_terms([
		'taxonomy' => $post_type,
		// 'numberterms' => $num_of_terms,
		'number' => $num_of_terms,
		'hide_empty' => false,
	]);
	foreach($terms as $key => $term){
		$term_data[$key] = $term;
		// echo $term->term_id;
		$term_meta = get_term_meta($term->term_id);

		$term_data[$key]->meta_information = $term_meta;
	}
	// echo "<pre>";
	// print_r($term_data);
	// exit;
	return $term_data;
}
function olivia_get_tax_by_meta_info($post_type, $key, $value, $num_of_pts, $compare){
	$term_data = array();
    $args = array(
        'taxonomy' => $post_type,
		'number' => $num_of_pts,
		'hide_empty' => false,
        'meta_query' => array(
            array(
                'key' => $key,
                'value' => sprintf(':"%s";', $value),
                'compare' => $compare
            )
        )
    );
    $terms = get_terms( $args );

	foreach ($terms as $key => $term) {
		$term_data[$key] = $term;

		$meta = get_term_meta( $term->term_id );

		$term_data[$key]->meta_information = $meta;
	}
	return $term_data;
}
function olivia_get_page_by_page_id($post_id){
	$post_data = array();
	
	$post = get_post($post_id);
	$meta = get_post_meta( $post_id );

	$post_data = $post;
	$post_data->meta_information = $meta;
	
	return $post_data;
}
function olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare){
    $args = array(
        'post_type' => $post_type,
		'numberposts' => $num_of_pts,
		'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => $key,
                'value' => sprintf(':"%s";', $value),
                'compare' => $compare
            )
        )
    );
    $posts = get_posts( $args );

	foreach ($posts as $key => $post) {
		$data[$key] = $post;

		$meta = get_post_meta( $post->ID );

		$data[$key]->meta_information = $meta;
	}
	return $data;
}
function olivia_get_posts_by_meta_info_double($args){
    $posts = get_posts( $args );

	foreach ($posts as $key => $post) {
		$data[$key] = $post;

		$meta = get_post_meta( $post->ID );

		$data[$key]->meta_information = $meta;
	}
	return $data;
}
function olivia_get_posts_by_meta_info_equal($post_type, $key, $value, $num_of_pts, $compare){
    $args = array(
        'post_type' => $post_type,
		'numberposts' => $num_of_pts,
		'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => $key,
                'value' => $value,
                'compare' => $compare
            )
        )
    );
    $posts = get_posts( $args );

	foreach ($posts as $key => $post) {
		$data[$key] = $post;

		$meta = get_post_meta( $post->ID );

		$data[$key]->meta_information = $meta;
	}
	return $data;
}
function wp_get_menu_array($current_menu) {

    $array_menu = wp_get_nav_menu_items($current_menu);
    $menu = array();
    foreach ($array_menu as $m) {
        if (empty($m->menu_item_parent)) {
            $menu[$m->ID] = array();
            $menu[$m->ID]['ID'] = $m->ID;
            $menu[$m->ID]['title'] = $m->title;
            $menu[$m->ID]['url'] = $m->url;
            $menu[$m->ID]['children'] = array();
        }
    }
    $submenu = array();
    foreach ($array_menu as $m) {
        if ($m->menu_item_parent) {
            $submenu[$m->ID] = array();
            $submenu[$m->ID]['ID'] = $m->ID;
            $submenu[$m->ID]['title'] = $m->title;
            $submenu[$m->ID]['url'] = $m->url;
            $menu[$m->menu_item_parent]['children'][$m->ID] = $submenu[$m->ID];
        }
    }
    return $menu;
}
function olivia_special_selection_markup($posts){
	$left_data = '';
	$right_data = '';
	$markup = '';

    $left_before 	=	'
    					<div class="menu-col col-lg-6 col-md-12 col-sm-12">
							<div class="inner">';
    $left_after 	= '		</div>
						</div>';
    $right_before 	= '
    					<div class="menu-col col-lg-6 col-md-12 col-sm-12">
							<div class="inner">';
    $right_after 	= '		</div>
            			</div>';

    if($posts){
        $i = 0;
	    foreach($posts as $key => $post){
			$miex_image = olivia_acf_image_field_data($post->meta_information['menu_item_extra_small_image'][0]);
			$mi_title 	= $post->post_title;
	        $mi_link 	= olivia_acf_link_field_data($post->meta_information['menu_item_link'][0]);
	        $mi_descr 	= wp_trim_words( $post->meta_information['menu_item_description'][0], 10 );
	        $mi_tags 	= $post->meta_information['menu_item_tag'][0];
	        $mi_price 	= $post->meta_information['menu_item_price'][0];
			
			if ($i % 2 == 0){
				$left_data .= '
					<div class="dish-block">
                        <div class="inner-box">
                            <div class="dish-image"><a href="'.$mi_link['url'].'"><img src="'.$miex_image.'" alt=""></a></div>
                            <div class="title clearfix"><div class="ttl clearfix"><h5><a href="'.$mi_link['url'].'">'.$mi_title.'</a></h5></div><div class="price"><span>'.$mi_price.'</span></div></div>
                            <div class="text desc"><a href="'.$mi_link['url'].'">'.$mi_descr.'</a></div>
                        </div>
                    </div>
                ';
			}else{
				$right_data .= '
					<div class="dish-block">
                        <div class="inner-box">
                            <div class="dish-image"><a href="'.$mi_link['url'].'"><img src="'.$miex_image.'" alt=""></a></div>
                            <div class="title clearfix"><div class="ttl clearfix"><h5><a href="'.$mi_link['url'].'">'.$mi_title.'</a></h5></div><div class="price"><span>'.$mi_price.'</span></div></div>
                            <div class="text desc"><a href="'.$mi_link['url'].'">'.$mi_descr.'</a></div>
                        </div>
                    </div>
                ';
			}
			$i++;
	    }
	    $markup = $left_before . $left_data . $left_after . $right_before . $right_data . $right_after;
	    return $markup;
    }else{
    	return 'No Menu Item Found!';
    }
}