<?php 
    $post_type  = 'menu-item';
    $key        = 'chef_selection';
    $value      = "special_dish";
    $num_of_pts = 1;
    $compare    = 'LIKE';

    $post = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
    if($post){
        $menu_item_link = olivia_acf_link_field_data($post[0]->meta_information['menu_item_link'][0]);
        $menu_big_image = olivia_acf_image_field_data($post[0]->meta_information['menu_item_big_image'][0]);
        $menu_sml_image = olivia_acf_image_field_data($post[0]->meta_information['menu_item_small_image'][0]);
?>
        <section class="special-dish">
            <div class="bottom-image"><img src="<?=$menu_sml_image?>" alt="" title=""></div>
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
                        <div class="right-bg"><img src="<?=get_template_directory_uri()?>/images/background/bg-4.png" alt="" title=""></div>
                        <div class="inner wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="title-box">
                                <span class="badge-icon"><img src="<?=get_template_directory_uri()?>/images/resource/badge-2.png" alt="" title=""></span>
                                <div class="subtitle"><span><?=$post[0]->meta_information['menu_item_sub_title'][0]?></span></div>
                                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                                <h2><?=$post[0]->post_title?></h2>
                                <div class="text"><?=$post[0]->meta_information['menu_item_description'][0]?></div>
                            </div>
                            <div class="price"><span class="old"><?=$post[0]->meta_information['menu_item_price'][0]?></span> <span class="new"><?=$post[0]->meta_information['menu_item_best_price'][0]?></span></div>
                            <div class="link-box">
                                <a href="<?=$menu_item_link['url']?>" class="theme-btn btn-style-two clearfix">
                                    <span class="btn-wrap">
                                        <span class="text-one"><?=$menu_item_link['title']?></span>
                                        <span class="text-two"><?=$menu_item_link['title']?></span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
<?php 
    }
?>