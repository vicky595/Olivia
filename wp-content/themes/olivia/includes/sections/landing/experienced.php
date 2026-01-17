<?php 
    $experience_sub_title       = __( $args['meta_information']['experience_sub_title'][0]);
    $experience_title           = __( $args['meta_information']['experience_title'][0]);
    $experience_description     = __( $args['meta_information']['experience_description'][0]);
    $experience_designation     = __( $args['meta_information']['experience_designation'][0]);

    $experience_meet_our_link   = olivia_acf_link_field_data(__( $args['meta_information']['experience_meet_our_link'][0]));
    $experience_signature_image = olivia_acf_image_field_data(__( $args['meta_information']['experience_signature_image'][0]));
    $experience_image           = olivia_acf_image_field_data(__( $args['meta_information']['experience_image'][0]));
    $experience_right_image     = olivia_acf_image_field_data(__( $args['meta_information']['experience_right_image'][0]));
?>
    <section class="fluid-section">
        <div class="outer-container">
            <div class="row clearfix">
                <!--Col-->
                <div class="image-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="image-layer" style="background-image: url(<?=$experience_image?>);"></div>
                        <div class="image"><img src="<?=$experience_image?>" alt=""></div>
                    </div>
                </div>
                <!--Col-->
                <div class="content-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="right-bg"><img src="<?=$experience_right_image?>" alt="" title=""></div>
                    <div class="inner clearfix wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="content-box">
                            <div class="title-box centered">
                                <div class="subtitle"><span><?=$experience_sub_title?></span></div>
                                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                                <h2><?=$experience_title?></h2>
                                <div class="text"><?=$experience_description?></div>
                            </div>
                            <div class="info">
                                <div class="signature"><img src="<?=$experience_signature_image?>" alt="" title=""></div>
                                <div class="author"><?=$experience_designation?></div>
                            </div>
                            <div class="link-box">
                                <a href="<?=$experience_meet_our_link['url']?>" class="theme-btn btn-style-two clearfix">
                                    <span class="btn-wrap">
                                        <span class="text-one"><?=$experience_meet_our_link['title']?></span>
                                        <span class="text-two"><?=$experience_meet_our_link['title']?></span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>