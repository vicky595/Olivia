<?php 
    $post_type  = 'menu-type';
    $key        = 'menu_type_feature';
    $value      = "display_on_home_page";
    $num_of_pts = 3;
    $compare    = 'LIKE';

    $terms = olivia_get_tax_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
?>
    <section class="we-offer-section">
        <div class="left-bot-bg"><img src="<?=get_template_directory_uri()?>/images/background/bg-1.png" alt="" title=""></div>
        <div class="right-top-bg"><img src="<?=get_template_directory_uri()?>/images/background/bg-2.png" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=__( $args['meta_information']['notch_sub_title'][0] )?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=__( $args['meta_information']['notch_title'][0] )?></h2>
                <div class="text"><?=__( $args['meta_information']['notch_description'][0] )?></div>
            </div>
            <div class="row justify-content-center clearfix">
                <!--Block-->
                <?php 
                    foreach($terms as $key => $term){
                        $term_link = olivia_acf_link_field_data($term->meta_information['menu_type_link'][0]);
                        $term_image = olivia_acf_image_field_data($term->meta_information['image'][0]);
                ?>
                    <div class="offer-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="image"><a href="<?=$term_link['url']?>"><img src="<?=$term_image?>" alt=""></a></div>
                            <h3><a href="<?=$term_link['url']?>"><?=$term->name?></a></h3>
                            <div class="more-link"><a href="<?=$term_link['url']?>"><?=$term_link['title']?></a></div>
                        </div>
                    </div>
                <?php 
                    }
                ?>

                <!--Block-->
                <!-- <div class="offer-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="image"><a href="menu-list-2.html"><img src="<?=get_template_directory_uri()?>/images/resource/offer-image-2.jpg" alt=""></a></div>
                        <h3><a href="menu-list-2.html">Appetizers</a></h3>
                        <div class="more-link"><a href="menu-list-2.html">view menu</a></div>
                    </div>
                </div> -->

                <!--Block-->
                <!-- <div class="offer-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
                        <div class="image"><a href="menu-list-3.html"><img src="<?=get_template_directory_uri()?>/images/resource/offer-image-3.jpg" alt=""></a></div>
                        <h3><a href="menu-list-3.html">Drinks</a></h3>
                        <div class="more-link"><a href="menu-list-3.html">view menu</a></div>
                    </div>
                </div> -->

            </div>
        </div>
    </section>