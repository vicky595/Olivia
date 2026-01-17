
    <section class="featured-links">
        <div class="outer-container">
            <div class="row clearfix">

                <?php 
                    $bslb_sub_title     = __( $args['meta_information']['best_selected_latest_best_best_selected_latest_best_sub_title'][0]);
                    $bslb_title         = __( $args['meta_information']['best_selected_latest_best_best_selected_latest_best_title'][0]);
                    $bslb_description   = __( $args['meta_information']['best_selected_latest_best_best_selected_latest_best_description'][0]);
                    $bslb_image         = olivia_acf_image_field_data(__( $args['meta_information']['best_selected_latest_best_best_selected_latest_best_image'][0]));
                    $bslb_link          = olivia_acf_link_field_data(__( $args['meta_information']['best_selected_latest_best_best_selected_latest_best_link'][0]));
                ?>
                <!--Block-->
                <div class="link-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="inner wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="text-block">
                            <div class="bl-inner">
                                <div class="content">
                                    <div class="subtitle"><?=$bslb_sub_title?></div>
                                    <h3><?=$bslb_title?></h3>
                                    <div class="text"><?=$bslb_description?></div>
                                    <div class="link"><a href="<?=$bslb_link['url']?>" class="theme-btn"><span><?=$bslb_link['title']?></span></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="image-box">
                            <div class="image-layer" style="background-image: url(<?=$bslb_image?>);"></div>
                            <div class="image"><img src="<?=$bslb_image?>" alt=""></div>
                        </div>
                    </div>
                </div>

                <?php 
                    $bsll_sub_title     = __( $args['meta_information']['best_selected_latest_latest_best_selected_latest_latest_sub_title'][0]);
                    $bsll_title         = __( $args['meta_information']['best_selected_latest_latest_best_selected_latest_latest_title'][0]);
                    $bsll_description   = __( $args['meta_information']['best_selected_latest_latest_best_selected_latest_latest_description'][0]);
                    $bsll_image         = olivia_acf_image_field_data(__( $args['meta_information']['best_selected_latest_latest_best_selected_latest_latest_image'][0]));
                    $bsll_link          = olivia_acf_link_field_data(__( $args['meta_information']['best_selected_latest_latest_best_selected_latest_latest_link'][0]));
                ?>
                <!--Block-->
                <div class="link-block alternate col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="inner wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="image-box">
                            <div class="image-layer" style="background-image: url(<?=$bsll_image?>);"></div>
                            <div class="image"><img src="<?=$bsll_image?>" alt=""></div>
                        </div>
                        <div class="text-block">
                            <div class="bl-inner">
                                <div class="content">
                                    <div class="subtitle"><?=$bsll_sub_title?></div>
                                    <h3><?=$bsll_title?></h3>
                                    <div class="text"><?=$bsll_description?></div>
                                    <div class="link"><a href="<?=$bsll_link['url']?>" class="theme-btn"><span><?=$bsll_link['title']?></span></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php 
                    $bsls_sub_title     = __( $args['meta_information']['best_selected_latest_selected_best_selected_latest_selected_sub_title'][0]);
                    $bsls_title         = __( $args['meta_information']['best_selected_latest_selected_best_selected_latest_selected_title'][0]);
                    $bsls_description   = __( $args['meta_information']['best_selected_latest_selected_best_selected_latest_selected_description'][0]);
                    $bsls_image         = olivia_acf_image_field_data(__( $args['meta_information']['best_selected_latest_selected_best_selected_latest_selected_image'][0]));
                    $bsls_link          = olivia_acf_link_field_data(__( $args['meta_information']['best_selected_latest_selected_best_selected_latest_selected_link'][0]));
                ?>
                <!--Block-->
                <div class="link-block col-xl-4 col-lg-4 col-md-12 col-sm-12">
                    <div class="inner wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
                        <div class="text-block">
                            <div class="bl-inner">
                                <div class="content">
                                    <div class="subtitle"><?=$bsls_sub_title?></div>
                                    <h3><?=$bsls_title?></h3>
                                    <div class="text"><?=$bsls_description?></div>
                                    <div class="link"><a href="<?=$bsls_link['url']?>" class="theme-btn"><span><?=$bsls_link['title']?></span></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="image-box">
                            <div class="image-layer" style="background-image: url(<?=$bsls_image?>);"></div>
                            <div class="image"><img src="<?=$bsls_image?>" alt=""></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>