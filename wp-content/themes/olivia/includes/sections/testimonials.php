<?php 
    $testimonials_background_image   = olivia_acf_image_field_data(__( $args['meta_information']['testimonials_background_image'][0]));
    $posts = olivia_get_post_by_post_type('testimonial',-1);
?>
    <section class="testimonials-section">
        <div class="image-layer" style="background-image: url(<?=$testimonials_background_image?>);"></div>
        <div class="auto-container">
            <div class="carousel-box">
                <div class="testi-top owl-theme owl-carousel">
                    <?php 
                        foreach($posts as $key => $post){
                    ?>
                            <div class="slide-item">
                                <div class="slide-content">
                                    <div class="quotes">”</div>
                                    <div class="text quote-text"><?=$post->post_content?></div>
                                </div>
                            </div>
                    <?php 
                        }
                    ?>
                </div>
                <div class="separator"><span></span><span></span><span></span></div>
                <div class="thumbs-carousel-box">
                    <div class="testi-thumbs owl-theme owl-carousel">
                    <?php 
                        foreach($posts as $key => $post){
                            $testimonial_image = olivia_acf_image_field_data($post->meta_information['testimonial_image'][0]);
                    ?>
                            <div class="slide-item">
                                <div class="image"><img src="<?=$testimonial_image?>" alt=""></div>
                                <div class="auth-title"><?=$post->post_title?></div>
                            </div>
                    <?php 
                        }
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </section>