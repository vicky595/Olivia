<?php 
    $why_us_sub_title   = __( $args['meta_information']['why_us_sub_title'][0]);
    $why_us_title       = __( $args['meta_information']['why_us_title'][0]);
    $why_us_right_image = olivia_acf_image_field_data(__( $args['meta_information']['why_us_right_image'][0]));
    $why_us_left_image  = olivia_acf_image_field_data(__( $args['meta_information']['why_us_left_image'][0]));

    $posts = olivia_get_post_by_post_type('why-us-choose',4);
?>
    <section class="why-us">
        <div class="left-bg"><img src="<?=$why_us_left_image?>" alt="" title=""></div>
        <div class="right-bg"><img src="<?=$why_us_right_image?>" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$why_us_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$why_us_title?></h2>
            </div>
            <div class="row clearfix">
                <?php 
                    foreach($posts as $key => $post){
                        $why_us_icon        = olivia_acf_image_field_data($post->meta_information['why_us_icon'][0]);
                        $why_us_description = wp_trim_words( $post->meta_information['why_us_description'][0], 10 );
                ?>
                    <!--Block-->
                    <div class="why-block col-xl-3 col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="icon-box"><img src="<?=$why_us_icon?>" alt=""></div>
                            <h4><?=$post->post_title?></h4>
                            <div class="text"><?=$why_us_description?></div>
                        </div>
                    </div>
                <?php 
                    }
                ?>
            </div>
        </div>
    </section>