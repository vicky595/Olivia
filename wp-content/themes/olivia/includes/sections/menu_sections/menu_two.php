
<?php 
    $post_type  = 'menu-type';
    // $key        = 'menu_type_feature';
    // $value      = "display_on_home_page";
    $num_of_pts = null;
    // $compare    = 'LIKE';

    $terms = olivia_get_all_tax_by_post_type($post_type, $num_of_pts);
    $even = true;
    foreach($terms as $key => $term){
        $class = '';
        if ($even){
            $class = '';
        }else{
            $class = 'alternate';
        }
        $menu_sub_title     = $term->meta_information['sub_title'][0];
        $menu_left_image    = olivia_acf_image_field_data($term->meta_information['left_image'][0]);
        $menu_right_image   = olivia_acf_image_field_data($term->meta_information['right_image'][0]);
        $menu_big_image     = olivia_acf_image_field_data($term->meta_information['big_image'][0]);
        if(!$menu_big_image){
            $menu_big_image = get_template_directory_uri()."/images/resource/menus-1.jpg";
        }
?>
        <section class="menu-two">
            <!-- <div class="left-bg"><img src="images/background/bg-20.png" alt="" title=""></div> -->
            <div class="auto-container">
                <div class="title-box centered">
                    <div class="subtitle"><span><?=$menu_sub_title?></span></div>
                    <div class="pattern-image"><img src="images/icons/separator.svg" alt="" title=""></div>
                    <h2><?=$term->name?></h2>
                </div>
                <?php 
                    $markup = '';
                    
                    $post_type  = 'menu-item';
                    $key        = 'menu_type';
                    $value      = $term->term_id;
                    $num_of_pts = null;
                    $compare    = 'LIKE';

                    $posts = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
                    $markup = olivia_special_selection_markup($posts);
                ?>
                    <div class="row clearfix">
                        <?=$markup?>
                    </div>
            </div>
        </section>
<?php 
    }
?>