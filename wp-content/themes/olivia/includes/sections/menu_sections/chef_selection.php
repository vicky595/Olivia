<?php 
    $post_type  = 'menu-item';
    $key        = 'chef_selection';
    $value      = "special_dish";
    $num_of_pts = 1;
    $compare    = 'LIKE';

    $post = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
    if($post){
        $menu_item_link     = olivia_acf_link_field_data($post[0]->meta_information['menu_item_link'][0]);
        $menu_big_image     = olivia_acf_image_field_data($post[0]->meta_information['menu_item_big_image'][0]);
        $menu_sml_image     = olivia_acf_image_field_data($post[0]->meta_information['menu_item_small_image'][0]);
        $menu_sub_title     = $post[0]->meta_information['menu_item_sub_title'][0];
        $menu_item_price    = $post[0]->meta_information['menu_item_price'][0];
        $menu_best_price    = $post[0]->meta_information['menu_item_best_price'][0];
        $menu_description   = $post[0]->meta_information['menu_item_description'][0];
        $menu_post_title    = $post[0]->post_title;
?>
    <section class="chef-selection">
        <div class="auto-container">
            <div class="outer-container">
                <div class="row clearfix">
                    <!--Col-->
                    <div class="image-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                        <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="image-layer" style="background-image: url(<?=$menu_big_image?>);"></div>
                            <div class="image"><img src="<?=$menu_big_image?>" alt=""></div>
                        </div>
                    </div>
                    <!--Col-->
                    <div class="content-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                        <div class="inner wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="title-box">
                                <span class="badge-icon"><img src="<?=get_template_directory_uri()?>/images/resource/badge-2.png" alt="" title=""></span>
                                <div class="subtitle"><span><?=$menu_sub_title?></span></div>
                                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                                <h3><?=$menu_post_title?></h3>
                                <div class="text"><?=$menu_description?></div>
                            </div>
                            <div class="price"><span class="old"><?=$menu_item_price?></span> <span class="new"><?=$menu_best_price?></span></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
<?php 
    }
?>