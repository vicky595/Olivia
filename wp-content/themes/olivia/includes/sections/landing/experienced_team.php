<?php 
    $et_sub_title   = __( $args['meta_information']['experienced_team_sub_title'][0]);
    $et_title       = __( $args['meta_information']['experienced_team_title'][0]);
    $et_right_image = olivia_acf_image_field_data(__( $args['meta_information']['experienced_team_right_image'][0]));
    $et_left_image  = olivia_acf_image_field_data(__( $args['meta_information']['experienced_team_left_image'][0]));

    $post_type  = 'chefs';
    $key        = 'main_or_landing';
    $value      = 'landing';
    $num_of_pts = 3;
    $compare    = '=';

    $posts = olivia_get_posts_by_meta_info_equal($post_type, $key, $value, $num_of_pts, $compare);

    // $posts = olivia_get_post_by_post_type('chefs',3);
?>
    <section class="team-section">
        <div class="left-bg"><img src="<?=$et_left_image?>" alt="" title=""></div>
        <div class="right-bg"><img src="<?=$et_right_image?>" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$et_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$et_title?></h2>
            </div>
            <div class="row justify-content-center clearfix">
                <?php 
                    foreach($posts as $key => $post){
                        $chef_sub_title     = $post->meta_information['chef_sub_title'][0];
                        $chef_description   = $post->meta_information['chef_description'][0];
                        $chef_link          = olivia_acf_link_field_data($post->meta_information['chef_link'][0]);
                        $chef_image         = olivia_acf_image_field_data($post->meta_information['chef_image'][0]);

                        $facebook   = $post->meta_information['facebook'][0];
                        $twitter    = $post->meta_information['twitter'][0];
                        $dribbble   = $post->meta_information['dribbble'][0];
                        $linkedin   = $post->meta_information['linkedin'][0];
                ?>
                        <!--Block-->
                        <div class="team-block col-lg-4 col-md-6 col-sm-12">
                            <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="image">
                                    <img src="<?=$chef_image?>" alt="">
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <!-- Social Box -->
                                            <ul class="social-box">
                                                <li><a href="<?=$facebook?>" class="fab fa-facebook-f"></a></li>
                                                <li><a href="<?=$twitter?>" class="fab fa-twitter"></a></li>
                                                <li><a href="<?=$dribbble?>" class="fab fa-dribbble"></a></li>
                                                <li><a href="<?=$linkedin?>" class="fab fa-linkedin"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <h3><a href="javascript:void(0);"><?=$post->post_title?></a></h3>
                                <div class="designation"><?=$chef_sub_title?></div>
                                <div class="text desc"><?=$chef_description?></div>
                            </div>
                        </div>
                <?php 
                    }
                ?>

            </div>
        </div>
    </section>