<?php
    $post_type  = 'event';
    $key        = 'private';
    $value      = 'private';
    $num_of_pts = null;
    $compare    = 'LIKE';

    $posts = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
    $even = true;
    foreach($posts as $key => $post){
        $class = '';
        if ($even){
            $class = '';
        }else{
            $class = 'alternate';
        }
        $event_number   = $post->meta_information['number'][0];
        $event_image_1  = olivia_acf_image_field_data($post->meta_information['event_image_1'][0]);
        $event_image_2  = olivia_acf_image_field_data($post->meta_information['event_image_2'][0]);
        $event_link     = olivia_acf_link_field_data($post->meta_information['link'][0]);
?>
        <section class="featured-section <?=$class?>">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="text-col col-lg-5 col-md-12 col-sm-12">
                        <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                            <!--Block-->
                            <div class="content">
                                <div class="content-inner">
                                    <h2><?=$post->post_title?></h2>
                                    <div class="text"><?=$post->post_content?></div>
                                    <div class="separator"><span></span></div>
                                    <div class="booking-info">
                                        <div class="bk-title">Booking request</div>
                                        <div class="bk-no"><a href="tel:<?=$event_number?>"><?=$event_number?></a></div>
                                    </div>
                                    <div class="link-box">
                                        <a href="<?=$event_link['url']?>" class="theme-btn btn-style-one clearfix">
                                            <span class="btn-wrap">
                                                <span class="text-one"><?=$event_link['title']?></span>
                                                <span class="text-two"><?=$event_link['title']?></span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="image-col col-lg-7 col-md-12 col-sm-12">
                        <div class="inner wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                            <div class="row clearfix">
                                <div class="img-col col-lg-6 col-md-6 col-sm-6"><div class="image"><img src="<?=$event_image_1?>" alt=""></div></div>
                                <div class="img-col col-lg-6 col-md-6 col-sm-6"><div class="image"><img src="<?=$event_image_2?>" alt=""></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<?php 
        $even = !$even;
    }
?>