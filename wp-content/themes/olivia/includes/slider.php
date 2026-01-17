<?php 
    // $posts = olivia_get_post_by_post_type('slide',-1);
    $post_type  = 'slide';
    $key        = 'main_or_landing';
    $value      = 'main';
    $num_of_pts = null;
    $compare    = 'LIKE';

    $posts = olivia_get_posts_by_meta_info_equal($post_type, $key, $value, $num_of_pts, $compare);
?>

<!-- Banner Section -->
<section class="banner-section">
    
    <div class="banner-container">
        <div class="banner-slider">
            <div class="swiper-wrapper">
                <!--Slide Item-->
            <?php 
                foreach($posts as $key => $post){
                    $slide_link = olivia_acf_link_field_data($post->meta_information['slide_link'][0]);
                    $slider_image = olivia_acf_image_field_data($post->meta_information['slider_image'][0]);
            ?>
                    <div class="swiper-slide slide-item">
                        <div class="image-layer" style="background-image: url(<?=$slider_image?>);"></div>
                        <div class="auto-container">
                        <div class="content-box">
                                <div class="content">
                                    <div class="clearfix">
                                        <div class="inner">
                                            <div class="subtitle"><span><?=$post->meta_information['sub_title'][0]?></span></div>
                                            <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                                            <h1><span><?=$post->post_title?></span></h1>
                                            <div class="text"><?=$post->post_content?></div>
                                            <div class="links-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                                                <div class="link">
                                                    <a href="<?=$slide_link['url']?>" class="theme-btn btn-style-two clearfix">
                                                        <span class="btn-wrap">
                                                            <span class="text-one"><?=$slide_link['title']?></span>
                                                            <span class="text-two"><?=$slide_link['title']?></span>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php 
                }
            ?>
            </div>
            <div class="swiper-button-prev"><span class="fal fa-angle-left"></span></div>
            <div class="swiper-button-next"><span class="fal fa-angle-right"></span></div>
        </div>
    </div>

    <div class="book-btn"><a href="reservation-opentable.html" class="theme-btn"><span class="icon"><img src="<?=get_template_directory_uri()?>/images/resource/book-icon-1.png" alt="" title=""></span><span class="txt">book a table</span></a></div>
</section>
<!--End Banner Section -->