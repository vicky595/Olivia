<?php
/**
 * Template Name: Contact Us
 * Template Post Type: page
 *
 * @package WordPress
 * @subpackage Olivia
 * @since Olivia 1.0
 */
    get_header();

    $olivia_post_data = olivia_get_page_by_page_id(get_the_ID());

    $ci_sub_title = $olivia_post_data->meta_information['contact_info_sub_title'][0];
    $ci_map_url   = $olivia_post_data->meta_information['contact_info_map_url'][0];
    $ci_image     = __(olivia_acf_image_field_data($olivia_post_data->meta_information['contact_info_image'][0]));

    $lt_title = $olivia_post_data->meta_information['lunch_time_title'][0];
    $lt_weeks = $olivia_post_data->meta_information['lunch_time_weeks'][0];

    $c_title    = $olivia_post_data->meta_information['contact_title'][0];
    $c_address  = $olivia_post_data->meta_information['contact_address'][0];
    $c_email    = $olivia_post_data->meta_information['contact_email'][0];
    $c_number   = $olivia_post_data->meta_information['contact_number'][0];

    $dt_weeks   = $olivia_post_data->meta_information['dinner_time_weeks'][0];
    $dt_number  = $olivia_post_data->meta_information['dinner_time_number'][0];

    $form_title         = $olivia_post_data->meta_information['form_title'][0];
    $form_description   = $olivia_post_data->meta_information['form_description'][0];
    $form_image         = __(olivia_acf_image_field_data($olivia_post_data->meta_information['form_image'][0]));
    $form_left_image    = __(olivia_acf_image_field_data($olivia_post_data->meta_information['form_left_image'][0]));
    $form_right_image   = __(olivia_acf_image_field_data($olivia_post_data->meta_information['form_right_image'][0]));
?>
    <!--Menu Backdrop-->
    <div class="menu-backdrop"></div>

    <!-- Hidden Navigation Bar -->
<?php
    // if (in_array("slider", $section_visibility)){
        get_template_part( 'includes/res_nav');
    // }
?>
    <!-- / Hidden Bar -->

    <!--Info Back Drop-->
    <div class="info-back-drop"></div>
    
    <!-- Hidden Bar -->
    <?php 
        // if (in_array("slider", $section_visibility)){
            get_template_part( 'includes/info_bar');
        // }
    ?>
    <!--End Hidden Bar -->

    <!-- Inner Banner Section -->
    <section class="inner-banner">
        <div class="image-layer" style="background-image: url(<?=$ci_image?>);"></div>
        <div class="auto-container">
            <div class="inner">
                <div class="subtitle"><span><?=$ci_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h1><span><?=$olivia_post_data->post_title?></span></h1>
            </div>
        </div>
    </section>
    <!--End Banner Section -->

    <!--Map Section-->
    <div class="contact-map">
        <iframe src="<?=$ci_map_url?>" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <!--Contact Info Section-->
    <section class="contact-page">
        <div class="left-bg"><img src="<?=$form_left_image?>" alt="" title=""></div>
        <div class="right-bg"><img src="<?=$form_right_image?>" alt="" title=""></div>
        <!--location Section-->
        <div class="location-center">
            <div class="auto-container">
                <div class="cinfo-box">
                    <div class="row clearfix">
                        <!--Block-->
                        <div class="contactinfo-block col-lg-4 col-md-4 col-sm-12">
                            <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                <h4><?=$lt_title?></h4>
                                <div class="text"><?=$lt_weeks?></div>
                            </div>
                        </div>

                        <!--Block-->
                        <div class="contactinfo-block col-lg-4 col-md-4 col-sm-12">
                            <div class="inner-box cp-seprator wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                <h4><?=$c_title?></h4>
                                <div class="text"><?=$c_address?><br>Email : <?=$c_email?></div>
                                <div class="more-link"><a href="#">Booking : <?=$c_number?></a></div>
                            </div>
                        </div>

                        <!--Block-->
                        <div class="contactinfo-block col-lg-4 col-md-4 col-sm-12">
                            <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
                                <h4><?=$dt_weeks?></h4>
                                <div class="text"><?=$dt_number?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--Location form Section-->
        <div class="auto-container">
            <div class="c-page-form-box">
                <div class="row clearfix">
                <!--form Section-->
                <div class="loc-block col-lg-6 col-md-12 col-sm-12">
                    <div class="title-box centered">
                        <h2><?=$form_title?></h2>
                        <div class="text desc"><?=$form_description?></div>
                    </div>
                    <div class="default-form reservation-form">
                        <!-- <form method="post" action="index.html"> -->
                            <div class="clearfix">
                                <?php echo do_shortcode( '[contact-form-7 id="716" title="Contact form 1"]' );?>
                                <!-- <div class="form-group">
                                    <button type="submit" class="theme-btn btn-style-one clearfix">
                                        <span class="btn-wrap">
                                            <span class="text-one">send your message</span>
                                            <span class="text-two">send your message</span>
                                        </span>
                                    </button>
                                </div> -->
                            </div>
                        <!-- </form> -->
                    </div>
                </div>

                <!--form image Section-->
                <div class="loc-block col-lg-6 col-md-12 col-sm-12">
                    <img src="<?=$form_image?>" alt="">
                </div>
                </div>
            </div>
        </div>

    </section>
<?php get_footer();?>