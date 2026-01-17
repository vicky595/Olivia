<?php 
    $aef_sub_title              = __( $args['meta_information']['amazing_experience_fields_sub_title'][0]);
    $aef_title                  = __( $args['meta_information']['amazing_experience_fields_title'][0]);
    $aef_video_link             = __( $args['meta_information']['amazing_experience_fields_video_link'][0]);
    $aef_description            = __( $args['meta_information']['amazing_experience_fields_description'][0]);
    $aef_author_designation     = __( $args['meta_information']['amazing_experience_fields_author_designation'][0]);
    $aef_background_image       = olivia_acf_image_field_data(__( $args['meta_information']['amazing_experience_fields_background_image'][0]));

    $posts = olivia_get_post_by_post_type('statsis',4);
?>
    <section class="intro-section">
        <div class="image-layer" style="background-image: url(<?=$aef_background_image?>);"></div>
        <div class="auto-container">
            <div class="content-box">
                <div class="title-box centered">
                    <div class="subtitle"><span><?=$aef_sub_title?></span></div>
                    <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                    <h2><?=$aef_title?></h2>
                </div>
                <div class="play-btn"><a href="<?=$aef_video_link?>" class="lightbox-image theme-btn"><span class="icon fal fa-play"><i class="ripple"></i></span></a></div>
                <div class="separator"><span></span><span></span><span></span></div>
                <h3><?=$aef_description?></h3>
                <div class="auth-title"><?=$aef_author_designation?></div>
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
                                    <div class="fact-count">
                                        <div class="count-box">
                                            <span class="count-text" data-stop="<?=$number?>" data-speed="2000">0</span>
                                            <i>+</i>
                                        </div>
                                    </div>
                                    <div class="fact-title"><?=$title?></div>
                                </div>
                            </div>
                    <?php 
                        }
                    ?>
                </div>
            </div>

        </div>
    </section>