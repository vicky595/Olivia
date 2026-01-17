<?php 
    $our_story_link         = olivia_acf_link_field_data(__( $args['meta_information']['our_story_link'][0]));
    $our_story_back_image   = olivia_acf_image_field_data(__( $args['meta_information']['our_story_back_image'][0]));
    $our_story_front_image  = olivia_acf_image_field_data(__( $args['meta_information']['our_story_front_image'][0]));
?>
            <section class="story-section">
                <div class="left-bg"><img src="<?=get_template_directory_uri()?>/images/background/bg-3.png" alt="" title=""></div>
                <div class="auto-container">
                    <div class="row clearfix">
                        <!--Col-->
                        <div class="text-col col-xl-5 col-lg-5 col-md-12 col-sm-12">
                            <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="title-box centered">
                                    <div class="subtitle"><span><?=__( $args['meta_information']['our_story_sub_title'][0] )?></span></div>
                                    <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                                    <h2><?=__( $args['meta_information']['our_story_title'][0] )?></h2>
                                    <div class="text"><?=__( $args['meta_information']['our_story_description'][0] )?></div>
                                </div>
                                <div class="booking-info">
                                    <div class="bk-title">Book Through Call</div>
                                    <div class="bk-no"><a href="tel:<?=__( $args['meta_information']['our_story_book_through_call'][0] )?>"><?=__( $args['meta_information']['our_story_book_through_call'][0] )?></a></div>
                                    
                                    <div class="link-box">
                                        <a href="<?=$our_story_link['url']?>" class="theme-btn btn-style-two clearfix">
                                            <span class="btn-wrap">
                                                <span class="text-one"><?=$our_story_link['title']?></span>
                                                <span class="text-two"><?=$our_story_link['title']?></span>
                                            </span>
                                        </a>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <!--Col-->
                        <div class="image-col col-xl-7 col-lg-7 col-md-12 col-sm-12">
                            <div class="inner wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="round-stamp"><img src="<?=get_template_directory_uri()?>/images/resource/badge-1.png" alt=""></div>
                                <div class="images parallax-scene-1">
                                    <div class="image" data-depth="0.15"><img src="<?=$our_story_back_image?>" alt=""></div>
                                    <div class="image" data-depth="0.30"><img src="<?=$our_story_front_image?>" alt=""></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>