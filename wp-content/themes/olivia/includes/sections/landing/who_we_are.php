<?php 
    $wwa_sub_title      = __( $args['meta_information']['who_we_are_sub_title'][0]);
    $wwa_description    = __( $args['meta_information']['who_we_are_description'][0]);
    $wwa_designation    = __( $args['meta_information']['who_we_are_designation'][0]);
    $wwa_video_url      = __( $args['meta_information']['who_we_are_video_url'][0]);
    $wwa_about_block    = __( $args['meta_information']['who_we_are_landing_block'][0]);

    $wwa_image          = __( olivia_acf_image_field_data($args['meta_information']['who_we_are_image'][0]));
    $wwa_signature      = __( olivia_acf_image_field_data($args['meta_information']['who_we_are_signature'][0]));
    $wwa_left_image     = __( olivia_acf_image_field_data($args['meta_information']['who_we_are_left_image'][0]));
    $wwa_right_image    = __( olivia_acf_image_field_data($args['meta_information']['who_we_are_right_image'][0]));
    $wwa_video_image    = __( olivia_acf_image_field_data($args['meta_information']['who_we_are_video_image'][0]));

    $post_type  = 'statsis';
    $key        = 'main_or_landing';
    $value      = 'landing';
    $num_of_pts = 4;
    $compare    = '=';

    $posts = olivia_get_posts_by_meta_info_equal($post_type, $key, $value, $num_of_pts, $compare);
    // $posts = olivia_get_post_by_post_type('statsis',4);
?>
    <section class="about-section">
        <div class="left-bg"><img src="<?=$wwa_left_image?>" alt="" title=""></div>
        <div class="right-bg"><img src="<?=$wwa_right_image?>" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$wwa_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h3><?=$args['post_content']?></h3>
            </div>
            <div class="row clearfix">
                <!--Block-->
                <div class="about-block content-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="text"><?=$wwa_description?></div>
                        <div class="signature"><img src="<?=$wwa_signature?>" alt="" title=""></div>
                        <div class="author"><?=$wwa_designation?></div>
                        <div class="video-box">
                            <div class="image"><a href="<?=$wwa_video_url?>" class="lightbox-image"><img src="<?=$wwa_video_image?>" alt=""></a>
                            <a href="<?=$wwa_video_url?>" class="lightbox-image play-btn"><span class="icon fal fa-play"><i class="ripple"></i></span></a></div>
                        </div>
                    </div>
                </div>

                <!--Block-->
                <div class="about-block image-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="image"><img src="<?=$wwa_image?>" alt=""></div>
                    </div>
                </div>

                <!--Block-->
                <div class="about-block info-block col-xl-4 col-lg-4 col-md-12 col-sm-12">
                    <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
                        <?=$wwa_about_block?>
                    </div>
                </div>

            </div>
            <div class="fact-counter">
                <div class="row clearfix">
                    <?php 
                        foreach($posts as $key => $post){
                            $number     = $post->meta_information['number'][0];

                            $str = $post->post_title;
                            $delimiter = ' ';
                            $words = explode($delimiter, $str);
                            $title = $words[0];
                            unset($words[0]);
                            $title = $title . '<br />' . implode($delimiter, $words);
                    ?>
                        <div class="fact-block col-lg-3 col-md-6 col-sm-12">
                            <div class="inner clearfix">
                                <div class="fact-count"><div class="count-box"><span class="count-text" data-stop="<?=$number?>" data-speed="2000">0</span><i>+</i></div></div>
                                <div class="fact-title"><?=strip_tags(str_replace( '<', ' <',$title ))?></div>
                            </div>
                        </div>
                    <?php 
                        }
                    ?>
                </div>
            </div>
        </div>
    </section>