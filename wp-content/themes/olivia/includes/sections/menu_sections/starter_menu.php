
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
    <section class="menu-one <?=$class?>">
        <div class="left-bg"><img src="<?=$menu_left_image?>" alt="" title=""></div>
        <div class="right-bg"><img src="<?=$menu_right_image?>" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$menu_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$term->name?></h2>
            </div>

            <div class="row clearfix">
                <div class="image-col col-lg-7 col-md-12 col-sm-12">
                    <div class="inner">
                        <div class="image"><img src="<?=$menu_big_image?>" alt=""></div>
                    </div>
                </div>
                <div class="menu-col col-lg-5 col-md-12 col-sm-12">
                    <div class="inner">
                        <!--Block-->
                    <?php 

                        $post_type  = 'menu-item';
                        $key        = 'menu_type';
                        $value      = $term->term_id;
                        $num_of_pts = 4;
                        $compare    = 'LIKE';

                        $posts = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
                        foreach($posts as $key => $post){
                            $menu_item_descr = wp_trim_words( $post->meta_information['menu_item_description'][0], 10 );
                            $menu_item_link = olivia_acf_link_field_data($post->meta_information['menu_item_link'][0]);
                            $menu_item_price = $post->meta_information['menu_item_price'][0];
                    ?>
                        <div class="dish-block">
                            <div class="inner-box">
                                <div class="title clearfix"><div class="ttl clearfix"><h5><a href="<?=$menu_item_link['url']?>"><?=$post->post_title?></a></h5></div><div class="price"><span><?=$menu_item_price?></span></div></div>
                                <div class="text desc"><a href="<?=$menu_item_link['url']?>"><?=$menu_item_descr?></a></div>
                            </div>
                        </div>

                    <?php
                        }
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php 
        $even = !$even;
    }
?>