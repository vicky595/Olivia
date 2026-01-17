<?php 

    $header_info = olivia_get_page_by_page_id(533);

    $address    = $header_info->meta_information['info_card_address'][0];
    $time       = $header_info->meta_information['info_card_time'][0];
    $number     = $header_info->meta_information['info_card_number'][0];
    $email      = $header_info->meta_information['info_card_email'][0];
    $title      = $header_info->meta_information['info_card_title'][0];

    $logo = __(olivia_acf_image_field_data($header_info->meta_information['info_card_logo'][0]));
    $image = __(olivia_acf_image_field_data($header_info->meta_information['info_card_image'][0]));
    $link = __(olivia_acf_link_field_data($header_info->meta_information['info_card_link'][0]));
    
?>
    <section class="info-bar">
        <div class="inner-box">
            <div class="cross-icon"><span class="far fa-close"></span></div>
            <div class="logo-box"><a href="<?=get_home_url()?>" title="<?=$header_info->post_title?>"><img src="<?=$logo?>" alt="" title="<?=$header_info->post_title?>"></a></div>
            <div class="image-box"><img src="<?=$image?>" alt="" title=""></div>

            <h2><?=$title?></h2>
            <ul class="info">
                <li><?=$address?></li>
                <li><?=$time?></li>
                <li><a href="mailto:<?=$email?>"><?=$email?></a></li>
            </ul>
            <div class="separator"><span></span></div>
			<!-- <div class="links-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
				<div class="link">
					<a href="<?=$link['url']?>" class="theme-btn btn-style-two clearfix">
						<span class="btn-wrap">
							<span class="text-one"><?=$link['title']?>assss</span>
							<span class="text-two"><?=$link['title']?>assss</span>
						</span>
					</a>
				</div>
			</div> -->


            <div class="link link-btn">
                <a href="<?=$link['url']?>" class="theme-btn btn-style-pink clearfix">
                    <span class="btn-wrap">
                        <span class="text-one"><?=$link['title']?></span>
                        <span class="text-two-pink"><?=$link['title']?></span>
                    </span>
                </a>
            </div>

			<br />
            <div class="booking-info">
                <div class="bk-title">Booking request</div>
                <div class="bk-no"><a href="tel:<?=$number?>"><?=$number?></a></div>
            </div>
        </div>
    </section>