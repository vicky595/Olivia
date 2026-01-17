<?php 
    $post_type  = 'menu-item';
    $key        = 'special_offer';
    $value      = 'special_offer';
    $num_of_pts = null;
    $compare    = 'LIKE';

    $posts = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
?>
    <section class="special-offer-two">
        <div class="left-bg"><img src="images/background/bg-20.png" alt="" title=""></div>
        <div class="right-bg"><img src="images/background/bg-19.png" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span>special offer</span></div>
                <div class="pattern-image"><img src="images/icons/separator.svg" alt="" title=""></div>
                <h2>Best Special Menu</h2>
            </div>
            <div class="row clearfix">

                <?php 
                    foreach($posts as $key => $post){
                        $menu_mdm_image = olivia_acf_image_field_data($post->meta_information['menu_item_medium_image'][0]);
                        if(!$menu_mdm_image){
                            $menu_mdm_image = get_template_directory_uri().'/images/resource/menu-image-11.jpg';
                        }
                        // $menu_item_link = olivia_acf_link_field_data($post->meta_information['menu_item_link'][0]);
                        $menu_item_descr = wp_trim_words( $post->meta_information['menu_item_description'][0], 10 );
                        $menu_item_price = $post->meta_information['menu_item_price'][0];
                ?>
                        <!--Item-->
                        <div class="offer-block-three col-xl-3 col-lg-4 col-md-6 col-sm-12">
                            <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="image"><a href="<?=$menu_item_link['url']?>"><img src="<?=$menu_mdm_image?>" alt=""></a></div>
                                <h4><a href="menu-list.html"><?=$post->post_title?></a></h4>
                                <div class="text desc"><?=$menu_item_descr?></div>
                                <div class="price"><?=$menu_item_price?></div>
                            </div>
                        </div>
                <?php
                    }
                ?>
            </div>
        </div>
    </section>