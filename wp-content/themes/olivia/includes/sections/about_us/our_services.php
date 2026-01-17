<?php 
    $os_sub_title   = __( $args['meta_information']['our_services_sub_title'][0]);
    $os_title       = __( $args['meta_information']['our_services_title'][0]);

    $os_left_image    = __( olivia_acf_image_field_data($args['meta_information']['our_services_left_image'][0]));
    $os_right_image   = __( olivia_acf_image_field_data($args['meta_information']['our_services_right_image'][0]));
    $os_center_image  = __( olivia_acf_image_field_data($args['meta_information']['our_services_center_image'][0]));

    $first_posts    = olivia_get_post_by_post_type_extra('services',2, 'DESC', 'publish');
    $last_posts     = olivia_get_post_by_post_type_extra('services',2, 'ASC', 'publish');
?>
    <section class="services-section">
        <div class="left-bg"><img src="<?=$os_left_image?>" alt="" title=""></div>
        <div class="right-bg"><img src="<?=$os_right_image?>" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$os_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$os_title?></h2>
            </div>
            <div class="row clearfix">
                <div class="s-col col-lg-4 col-md-6 col-sm-12">
                    <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <?php 
                            $even = true;
                            foreach($first_posts as $key => $first_post){

                                if ($even){
                                    $class = '';
                                }else{
                                    $class = 'alternate';
                                }
                                $post_icon = olivia_acf_image_field_data($first_post->meta_information['services_icon'][0]);
                                $post_desc = $first_post->meta_information['services_description'][0];
                        ?>
                                <div class="s-block <?=$class?>">
                                    <div class="inner">
                                        <div class="icon-box"><img src="<?=$post_icon?>" alt="" title=""></div>
                                        <h4><?=$first_post->post_title?></h4>
                                        <div class="text"><?=$post_desc?></div>
                                    </div>
                                </div>
                        <?php 
                                $even = !$even;
                            }
                        ?>
                    </div>
                </div>
                <div class="s-col last col-lg-4 col-md-6 col-sm-12">
                    <div class="inner wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <?php 
                            $even = true;
                            foreach($last_posts as $key => $last_post){

                                if ($even){
                                    $class = 'alternate';
                                }else{
                                    $class = '';
                                }
                                $post_icon = olivia_acf_image_field_data($last_post->meta_information['services_icon'][0]);
                                $post_desc = $last_post->meta_information['services_description'][0];
                        ?>
                                <div class="s-block <?=$class?>">
                                    <div class="inner">
                                        <div class="icon-box"><img src="<?=$post_icon?>" alt="" title=""></div>
                                        <h4><?=$last_post->post_title?></h4>
                                        <div class="text"><?=$post_desc?></div>
                                    </div>
                                </div>
                        <?php 
                                $even = !$even;
                            }
                        ?>
                    </div>
                </div>
                <div class="image-col col-lg-4 col-md-12 col-sm-12">
                    <div class="inner wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="image-box"><img src="<?=$os_center_image?>" alt="" title=""></div>
                    </div>
                </div>
            </div>
        </div>
    </section>