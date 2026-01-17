<?php 
    $who_choose_us_sub_title   = __( $args['meta_information']['why_choose_us_sub_title'][0]);
    $who_choose_us_title       = __( $args['meta_information']['why_choose_us_title'][0]);

    $post_type  = 'why-us-choose';
    $key        = 'main_or_landing';
    $value      = 'landing';
    $num_of_pts = null;
    $compare    = '=';

    $posts = olivia_get_posts_by_meta_info_equal($post_type, $key, $value, $num_of_pts, $compare);
    // $posts = olivia_get_post_by_post_type('why-us-choose',4);
?>
    <section class="why-us-two">
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$who_choose_us_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$who_choose_us_title?></h2>
            </div>
            <div class="row clearfix">
                <?php 
                    $even = true;
                    foreach($posts as $key => $post){
                        $class = '';
                        if ($even){
                            $class = '';
                        }else{
                            $class = ' m-top';
                        }
                        $why_us_icon        = olivia_acf_image_field_data($post->meta_information['why_us_icon'][0]);
                        $why_us_image        = olivia_acf_image_field_data($post->meta_information['why_us_image'][0]);
                        $why_us_description = wp_trim_words( $post->meta_information['why_us_description'][0], 10 );
                ?>
                        <!--Block-->
                        <div class="why-block-two <?=$class?> col-xl-3 col-lg-3 col-md-6 col-sm-12">
                            <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="image-box"><img src="<?=$why_us_image?>" alt=""></div>
                                <div class="over-box">
                                    <div class="icon-box"><img src="<?=$why_us_icon?>" alt=""></div>
                                    <h4><?=$post->post_title?></h4>
                                </div>
                            </div>
                        </div>
                <?php 
                    $even = !$even;
                    }
                ?>
            </div>
        </div>
    </section>