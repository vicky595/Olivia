<?php 
    $delightful_sub_title       = __( $args['meta_information']['delightful_sub_title'][0]);
    $delightful_title           = __( $args['meta_information']['delightful_title'][0]);
    $delightful_description     = __( $args['meta_information']['delightful_description'][0]);

    $delightful_discover_now    = olivia_acf_link_field_data(__( $args['meta_information']['delightful_discover_now'][0]));
    $delightful_image           = olivia_acf_image_field_data(__( $args['meta_information']['delightful_image'][0]));
    $delightful_left_image      = olivia_acf_image_field_data(__( $args['meta_information']['delightful_left_image'][0]));
?>
    <section class="fluid-section alternate">
        <div class="outer-container">
            <div class="row clearfix">
                <!--Col-->
                <div class="image-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="image-layer" style="background-image: url(<?=$delightful_image?>);"></div>
                        <div class="image"><img src="<?=$delightful_image?>" alt=""></div>
                    </div>
                </div>
                <!--Col-->
                <div class="content-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="left-bg"><img src="<?=$delightful_left_image?>" alt="" title=""></div>
                    <div class="inner clearfix wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="content-box">
                            <div class="title-box centered">
                                <div class="subtitle"><span><?=$delightful_sub_title?></span></div>
                                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                                <h2><?=$delightful_title?></h2>
                                <div class="text"><?=$delightful_description?></div>
                            </div>
                            <div class="link-box">
                                <a href="<?=$delightful_discover_now['url']?>" class="theme-btn btn-style-two clearfix">
                                    <span class="btn-wrap">
                                        <span class="text-one"><?=$delightful_discover_now['title']?></span>
                                        <span class="text-two"><?=$delightful_discover_now['title']?></span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>