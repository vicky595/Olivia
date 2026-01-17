
<?php 

    $header_info = olivia_get_page_by_page_id(533);

    $logo = __(olivia_acf_image_field_data($header_info->meta_information['header_logo'][0]));
    $link = olivia_acf_link_field_data(__( $header_info->meta_information['header_link'][0]));
    
?>
        <!-- Header Upper -->
        <div class="header-upper">        
            <div class="auto-container">
                <!-- Main Box -->
                <div class="main-box clearfix">
                    <!--Logo-->
                    <div class="logo-box">
                         <div class="logo"><a href="<?=get_home_url()?>" title="<?=$header_info->post_title?>"><img src="<?=$logo?>" alt="" title="<?=$header_info->post_title?>"></a></div>
                    </div>

                    <div class="nav-box clearfix">
                        <?php 
                        get_template_part( 'includes/nav');
                        ?>
                        <!--Nav Outer End-->

                        <div class="links-box clearfix">
                            <div class="link link-btn">
                                <a href="<?=$link['url']?>" class="theme-btn btn-style-one clearfix">
                                    <span class="btn-wrap">
                                        <span class="text-one"><?=$link['title']?></span>
                                        <span class="text-two"><?=$link['title']?></span>
                                    </span>
                                </a>
                            </div>
                            <div class="link info-toggler">
                                <button class="info-btn">
                                    <span class="hamburger">
                                        <span class="top-bun"></span>
                                        <span class="meat"></span>
                                        <span class="bottom-bun"></span>
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- Hidden Nav Toggler -->
                        <div class="nav-toggler">
                            <button class="hidden-bar-opener">
                                <span class="hamburger">
                                    <span class="top-bun"></span>
                                    <span class="meat"></span>
                                    <span class="bottom-bun"></span>
                                </span>
                            </button>
                        </div>

                    </div>

                </div>
            </div>
        </div>