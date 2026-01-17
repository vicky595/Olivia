<?php 
    get_template_part( 'includes/place_loader');
    
    $page_id = 533;
    if($wp_query->post->ID == 765){
        $page_id = 836;
    }

    $header_info = olivia_get_page_by_page_id($page_id);

    $address    = $header_info->meta_information['footer_address'][0];
    $time       = $header_info->meta_information['footer_time'][0];
    $number     = $header_info->meta_information['footer_number'][0];
    $email      = $header_info->meta_information['footer_email'][0];
    $title      = $header_info->meta_information['footer_title'][0];
    $sub_title  = $header_info->meta_information['footer_sub_title'][0];
    $copy_rights= $header_info->meta_information['footer_copy_rights'][0];
    $logo       = __(olivia_acf_image_field_data($header_info->meta_information['footer_logo'][0]));
    $bg_image   = __(olivia_acf_image_field_data($header_info->meta_information['footer_background_image'][0]));
    
?>
    <!--Main Footer-->
    <footer class="main-footer">
        <div class="image-layer" style="background-image: url(<?=$bg_image?>);"></div>
        <div class="upper-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <!--Footer Col-->
                    <div class="footer-col info-col col-lg-6 col-md-12 col-sm-12">
                        <div class="inner wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <div class="content">
                                <div class="logo"><a href="<?=get_home_url()?>" title="<?=$header_info->post_title?>"><img src="<?=$logo?>" alt="" title="<?=$header_info->post_title?>"></a></div>
                                <div class="info">
                                    <ul>
                                        <li><?=$address?></li>
                                        <li><a href="mailto:<?=$email?>"><?=$email?></a></li>
                                        <li><a href="tel:<?=$number?>"><?=$number?></a></li>
                                        <li><?=$time?></li>
                                    </ul>
                                </div>
                                <div class="separator"><span></span><span></span><span></span></div>
                                <div class="newsletter">
                                    <h3><?=$title?></h3>
                                    <div class="text"><?=$sub_title?></div>
                                    <div class="newsletter-form">
                                        <form method="post" action="index.html">
                                            <div class="form-group">
                                                <span class="alt-icon far fa-envelope"></span>
                                                <input type="email" name="email" value="" placeholder="Your email" required>
                                                <button type="submit" class="theme-btn btn-style-one clearfix">
                                                    <span class="btn-wrap">
                                                        <span class="text-one">subscribe</span>
                                                        <span class="text-two">subscribe</span>
                                                    </span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Footer Col-->
                    <div class="footer-col links-col col-lg-3 col-md-6 col-sm-12">
                        <div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <ul class="links">
                                <?php 
                                    $menu_items = wp_get_menu_array('footer-menu-one');
                                    // echo "<>";
                                    foreach($menu_items as $key => $menu_item){
                                ?>
                                        <li><a href="<?=$menu_item['url']?>"><?=$menu_item['title']?></a></li>
                                <?php 
                                    }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <!--Footer Col-->
                    <div class="footer-col links-col last col-lg-3 col-md-6 col-sm-12">
                        <div class="inner wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <ul class="links">
                                <?php 
                                    $menu_items = wp_get_menu_array('footer-menu-two');
                                    // echo "<>";
                                    foreach($menu_items as $key => $menu_item){
                                ?>
                                        <li><a href="<?=$menu_item['url']?>"><?=$menu_item['title']?></a></li>
                                <?php 
                                    }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="auto-container">
                <div class="copyright">&copy; <?=$copy_rights?>   |    Crafted by <a href="https://thedesignment.co.uk" target="blank">The Designment</a></div>
            </div>
        </div>
    </footer>

</div>
<!--End pagewrapper--> 
<?php 
    get_template_part( 'includes/footer_js');
?>