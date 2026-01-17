<?php 
    $ex_sub_title   = __( $args['meta_information']['experience_sub_title'][0]);
    $ex_title       = __( $args['meta_information']['experience_title'][0]);
    $ex_description = __( $args['meta_information']['experience_description'][0]);
    $ex_signature   = __( $args['meta_information']['experience_signature'][0]);
    $ex_designation = __( $args['meta_information']['experience_designation'][0]);
    $ex_right_image = olivia_acf_image_field_data(__( $args['meta_information']['experience_right_image'][0]));
    $ex_signature   = olivia_acf_image_field_data(__( $args['meta_information']['experience_signature'][0]));
    $ex_main_image  = olivia_acf_image_field_data(__( $args['meta_information']['experience_main_image'][0]));
?>
    <section class="chef-section">
        <div class="right-bg"><img src="<?=$ex_right_image?>" alt="" title=""></div>
        <div class="auto-container">
            <div class="row clearfix">
                <!--Col-->
                <div class="image-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="image"><img src="<?=$ex_main_image?>" alt=""></div>
                    </div>
                </div>
                <!--Col-->
                <div class="content-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="inner clearfix wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="content-box">
                            <div class="title-box">
                                <div class="subtitle"><span><?=$ex_sub_title?></span></div>
                                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                                <h2><?=$ex_title?></h2>
                                <div class="text"><?=$ex_description?></div>
                            </div>
                            <div class="info">
                                <div class="signature"><img src="<?=$ex_signature?>" alt="" title=""></div>
                                <div class="author"><?=$ex_designation?></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>