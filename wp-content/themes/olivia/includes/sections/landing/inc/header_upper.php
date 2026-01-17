
<?php 

    $header_info = olivia_get_page_by_page_id(836);

    $logo = __(olivia_acf_image_field_data($header_info->meta_information['header_logo'][0]));
    $link = olivia_acf_link_field_data(__( $header_info->meta_information['header_link'][0]));
    
?>

        <div class="header-upper">        
            <div class="auto-container">
                <!-- Main Box -->
                <div class="main-box d-flex justify-content-between align-items-center flex-wrap">
                
                    <!-- Links Box -->
                    <div class="links-box clearfix">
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
                
                    <!--Logo-->
                    <div class="logo-box">
                         <div class="logo"><a href="<?=get_home_url()?>" title="<?=$header_info->post_title?>"><img src="<?=$logo?>" alt="" title="<?=$header_info->post_title?>"></a></div>
                    </div>

                    <!--Don't use this menu for this option-->
                    <div class="nav-box clearfix">
                        <!--Nav Outer-->
                        <?php 
                            get_template_part( 'includes/sections/landing/inc/nav');
                        ?>
                        <!--Nav Outer End-->
                    </div>
                    <!---->
                    
                    <div class="link link-btn">
                        <a href="<?=$link['url']?>" class="theme-btn btn-style-one clearfix">
                            <span class="btn-wrap">
                                <span class="text-one"><?=$link['title']?></span>
                                <span class="text-two"><?=$link['title']?></span>
                            </span>
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>