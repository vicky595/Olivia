<?php 
    $testimonials_sub_title       = __( $args['meta_information']['testimonial_sub_title'][0]);
    $testimonials_title           = __( $args['meta_information']['testimonial_title'][0]);
    $testimonials_background_image   = olivia_acf_image_field_data(__( $args['meta_information']['testimonial_background_image'][0]));
    
    $post_type  = 'testimonial';
    $key        = 'main_or_landing';
    $value      = 'landing';
    $num_of_pts = null;
    $compare    = '=';

    $posts = olivia_get_posts_by_meta_info_equal($post_type, $key, $value, $num_of_pts, $compare);
    // $posts = olivia_get_post_by_post_type('testimonial',-1);
?>
    <section class="testimonials-two">
        <div class="image-layer" style="background-image: url(<?=$testimonials_background_image?>);"></div>
        <div class="auto-container">
            
            <div class="title-box centered">
                <div class="subtitle"><span><?=$testimonials_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$testimonials_title?></h2>
            </div>
            <div class="carousel-box">
                <div class="testimonial-slider owl-theme owl-carousel">
                    <?php 
                        foreach($posts as $key => $post){
                            $testimonial_image = olivia_acf_image_field_data($post->meta_information['testimonial_image'][0]);
                    ?>
                            <!--Slide Item-->
                            <div class="testi-block">
                                <div class="inner-box">
                                    <div class="quote-icon"><img src="<?=get_template_directory_uri()?>/images/icons/quotes-1.png" alt="" title=""></div>
                                    <div class="rating"><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span></div>
                                    <div class="text"><?=$post->post_content?></div>
                                    <div class="auth-info">
                                        <div class="image"><img src="<?=$testimonial_image?>" alt=""></div>
                                        <div class="auth-title"><?=$post->post_title?></div>
                                        <div class="location"><?=$post->meta_information['testimonial_country'][0]?></div>
                                    </div>
                                </div>
                            </div>
                    <?php 
                        }
                    ?>
                </div>
            </div>
        </div>
    </section>