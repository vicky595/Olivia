<?php 
    $special_offer_sub_title            = __( $args['meta_information']['special_offer_sub_title'][0]);
    $special_offer_menu_type_id         = __( $args['meta_information']['special_offer_menu_type'][0]);
    $special_offer_menu_type_title      = get_the_category_by_ID( $special_offer_menu_type_id );
    $special_offer_link                 = olivia_acf_link_field_data(__( $args['meta_information']['special_offer_link'][0]));

    $post_type  = 'menu-item';
    $key        = 'menu_type';
    $value      = $special_offer_menu_type_id;
    $num_of_pts = -1;
    $compare    = 'LIKE';

    $posts = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
?>
    <section class="special-offer">
        <div class="outer-container">
            <div class="auto-container">
                <div class="title-box centered">
                    <div class="subtitle"><span><?=$special_offer_sub_title?></span></div>
                    <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                    <h2><?=$special_offer_menu_type_title?></h2>
                </div>
                <div class="dish-gallery-slider owl-theme owl-carousel">
                    <?php 
                        $even = true;
                        foreach($posts as $key => $post){

                            if ($even){
                                $class = '';
                            }else{
                                $class = 'margin-top';
                            }
                            $menu_mdm_image = olivia_acf_image_field_data($post->meta_information['menu_item_medium_image'][0]);
                            $menu_item_link = olivia_acf_link_field_data($post->meta_information['menu_item_link'][0]);
                            $menu_item_descr = wp_trim_words( $post->meta_information['menu_item_description'][0], 10 );
                            $menu_item_price = $post->meta_information['menu_item_price'][0];
                    ?>
                            <!--Slide Item-->
                            <div class="offer-block-two <?=$class?>">
                                <div class="inner-box">
                                    <div class="image"><a href="<?=$menu_item_link['url']?>"><img src="<?=$menu_mdm_image?>" alt=""></a></div>
                                    <h4><a href="<?=$menu_item_link['url']?>"><?=$post->post_title?></a></h4>
                                    <div class="text desc"><?=$menu_item_descr?></div>
                                    <div class="price"><?=$menu_item_price?></div>
                                </div>
                            </div>
                    <?php 
                            $even = !$even;
                        }
                    ?>
                </div>
                
                <div class="lower-link-box text-center">
                    <a href="<?=$special_offer_link['url']?>" class="theme-btn btn-style-two clearfix">
                        <span class="btn-wrap">
                            <span class="text-one"><?=$special_offer_link['title']?></span>
                            <span class="text-two"><?=$special_offer_link['title']?></span>
                        </span>
                    </a>
                </div>
                
            </div>
        </div>
    </section>