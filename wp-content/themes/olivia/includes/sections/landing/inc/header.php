
    <?php
        get_template_part( 'includes/sections/landing/inc/place_loader');

        $header_info = olivia_get_page_by_page_id(836);

        $address    = $header_info->meta_information['header_address'][0];
        $time       = $header_info->meta_information['header_time'][0];
        $number     = $header_info->meta_information['header_number'][0];
        $email      = $header_info->meta_information['header_email'][0];
        
    ?>
    <!-- Main Header-->
    <header class="main-header header-down">
        <div class="header-top">
            <div class="auto-container">
                <div class="inner clearfix">
                    <div class="top-left clearfix">
                        <ul class="top-info clearfix">
                            <li><i class="icon far fa-map-marker-alt"></i><?=$address?></li>
                            <li><i class="icon far fa-clock"></i><?=$time?></li>
                        </ul>
                    </div>
                    <div class="top-right clearfix">
                        <ul class="top-info clearfix">
                            <li><a href="tel:+11234567890"><i class="icon far fa-phone"></i><?=$number?></a></li>
                            <li><a href="mailto:<?=$email?>"><i class="icon far fa-envelope"></i><?=$email?></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php 
        get_template_part( 'includes/sections/landing/inc/header_upper');
        ?>
    </header>
    <!--End Main Header -->