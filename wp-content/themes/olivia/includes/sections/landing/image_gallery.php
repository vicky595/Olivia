<?php 
    $post_type  = 'image';
    $key        = 'main_or_landing';
    $value      = 'landing';
    $num_of_pts = null;
    $compare    = '=';

    $posts = olivia_get_posts_by_meta_info_equal($post_type, $key, $value, $num_of_pts, $compare);
    // $posts = olivia_get_post_by_post_type('image',-1);
    
?>
    <section class="image-gallery">
        <div class="carousel-box">
            <div class="auto-container">
                <div class="image-gallery-slider owl-theme owl-carousel">
                    <?php 
                        foreach($posts as $key => $post){
                            $image = olivia_acf_image_field_data($post->meta_information['image'][0]);
                    ?>
                            <!--Slide Item-->
                            <div class="gallery-block">
                                <div class="image"><a href="<?=$image?>" class="lightbox-image" data-fancybox="gallery"><img src="<?=$image?>" alt=""></a></div>
                            </div>
                    <?php 
                        }
                    ?>
                </div>
            </div>
        </div>
    </section>