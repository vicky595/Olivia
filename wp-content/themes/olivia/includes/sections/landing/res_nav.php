 
<?php 

    $header_info = olivia_get_page_by_page_id(836);

    $address    = $header_info->meta_information['res_nav_address'][0];
    $time       = $header_info->meta_information['res_nav_time'][0];
    $number     = $header_info->meta_information['res_nav_number'][0];
    $email      = $header_info->meta_information['res_nav_email'][0];
    $title      = $header_info->meta_information['res_nav_title'][0];

    $logo = __(olivia_acf_image_field_data($header_info->meta_information['res_nav_logo'][0]));
    $logo = __(olivia_acf_image_field_data($header_info->meta_information['res_nav_image'][0]));
    
?>
    <!--Menu Backdrop-->
    <div class="menu-backdrop"></div>

    <!-- Hidden Navigation Bar -->
    <section class="hidden-bar">
        <!-- Hidden Bar Wrapper -->
        <div class="inner-box">
            <div class="cross-icon hidden-bar-closer"><span class="far fa-close"></span></div>
            <div class="logo-box"><a href="<?=get_home_url()?>" title="<?=$header_info->post_title?>"><img src="<?=$logo?>" alt="" title="<?=$header_info->post_title?>"></a></div>
            
            <!-- .Side-menu -->
            <div class="side-menu">
                 <ul class="navigation clearfix">
                    <?php 
                        $menu_items = wp_get_menu_array('main-menu');
                        $link = get_permalink(get_the_ID());

                        foreach($menu_items as $key => $menu_item){
                            if($link == $menu_item['url']){
                                $class = 'current';
                            }else{
                                $class = '';
                            }
                            if($menu_item['children']){
                    ?>
                                <li class="dropdown <?=$class?>">
                                    <a href="<?=$menu_item['url']?>"><?=$menu_item['title']?></a>
                                    <ul>
                                        <?php 
                                            foreach($menu_item['children'] as $child_key => $child_item){
                                        ?>
                                                <li><a href="<?=$menu_item['url']?>"><?=$child_item['title']?></a></li>
                                            <?php 
                                                }
                                            ?>
                                        </ul>
                                    </li>
                        <?php 
                                }else{
                        ?>
                                <li class="<?=$class?>">
                                    <a href="<?=$menu_item['url']?>"><?=$menu_item['title']?></a>
                                </li>
                    <?php
                            }
                        }
                    ?>
                </ul>
            </div><!-- /.Side-menu -->
            
            <h2><?=$title?></h2>
            <ul class="info">
                <li><?=$address?></li>
                <li><?=$time?></li>
                <li><a href="mailto:<?=$email?>"><?=$email?></a></li>
            </ul>
            <div class="separator"><span></span></div>
            <div class="booking-info">
                <div class="bk-title">Booking request</div>
                <div class="bk-no"><a href="tel:<?=$number?>"><?=$number?></a></div>
            </div>
        
        </div><!-- / Hidden Bar Wrapper -->
    </section>
    <!-- / Hidden Bar -->