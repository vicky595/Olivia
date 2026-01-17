<?php 
    $ru_sub_title   = __( $args['meta_information']['recent_updates_sub_title'][0]);
    $ru_title       = __( $args['meta_information']['recent_updates_title'][0]);
    $ru_link        = olivia_acf_link_field_data(__( $args['meta_information']['recent_updates_link'][0]));

    $post_type  = 'event';
    $num_of_pts = 3;

    $args = array(
        'post_type' => $post_type,
        'numberposts' => $num_of_pts,
        'post_status' => 'publish',
        'meta_query' => array(
            'relation' => 'AND', // "OR" or "AND" (default)
            array(
                'key' => 'featured',
                'value' => sprintf(':"%s";', 'featured'),
                'compare' => 'LIKE'
            ),
            array(
                'key' => 'main_or_landing',
                'value' => 'landing',
                'compare' => '=',
            )
        )
    );

    $posts = olivia_get_posts_by_meta_info_double($args);
?>
    <section class="news-section">
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$ru_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$ru_title?></h2> 
            </div>
            <div class="row justify-content-center clearfix">
                <?php 
                    foreach($posts as $key => $post){
                        $event_date     = $post->meta_information['event_date'][0];
                        $event_tags     = $post->meta_information['event_tags'][0];
                        $event_image_1  = olivia_acf_image_field_data($post->meta_information['event_image_1'][0]);
                ?>
                        <!--Block-->
                        <div class="news-block col-lg-4 col-md-6 col-sm-12">
                            <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                                <div class="image-box">
                                    <div class="date"><span><?=$event_date?></span></div>
                                    <div class="image"><a href="#"><img src="<?=$event_image_1?>" alt=""></a></div>
                                    <div class="over-content">
                                        <div class="cat"><?=$event_tags?></div>
                                        <h4><a href="javascript:void(0);"><?=$post->post_title?></a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php 
                    }
                ?>
            </div>
            <div class="lower-link-box text-center">
                <a href="<?=$ru_link['url']?>" class="theme-btn btn-style-two clearfix">
                    <span class="btn-wrap">
                        <span class="text-one"><?=$ru_link['title']?></span>
                        <span class="text-two"><?=$ru_link['title']?></span>
                    </span>
                </a>
            </div>
            
        </div>
    </section>