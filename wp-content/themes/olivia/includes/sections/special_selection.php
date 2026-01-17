<?php 
    $ss_sub_title   = __( $args['meta_information']['special_selection_sub_title'][0]);
    $ss_title       = __( $args['meta_information']['special_selection_title'][0]);
    $ss_timing      = __( $args['meta_information']['special_selection_timing'][0]);
    $ss_link        = __( olivia_acf_link_field_data($args['meta_information']['special_selection_link'][0]));
    $ss_left_image  = __( olivia_acf_image_field_data($args['meta_information']['special_selection_left_image'][0]));
    $ss_right_image = __( olivia_acf_image_field_data($args['meta_information']['special_selection_right_image'][0]));
?>
    <section class="menu-section">
        <div class="left-bg"><img src="<?=$ss_left_image?>" alt="" title=""></div>
        <div class="right-bg"><img src="<?=$ss_right_image?>" alt="" title=""></div>
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span><?=$ss_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h2><?=$ss_title?></h2>
            </div>

            <div class="tabs-box menu-tabs">
                <div class="buttons">
                    <ul class="tab-buttons clearfix">
                        <?php 
                            $post_type  = 'menu-type';
                            // $key        = 'menu_type_feature';
                            // $value      = "display_on_home_page";
                            $num_of_pts = 5;
                            // $compare    = 'LIKE';

                            $terms = olivia_get_all_tax_by_post_type($post_type, $num_of_pts);
                            $first = true;
                            foreach($terms as $key => $term){
                                $class = '';
                                if($first){
                                    $class = 'active-btn';
                                }
                                $first = false;
                        ?>
                                <li class="tab-btn <?=$class?>" data-tab="#tab-<?=$key?>"><span><?=$term->name?></span></li>
                        <?php 
                            }
                        ?>
                    </ul>
                </div>
                <div class="tabs-content">
                    <?php 
                        $first = true;
                        foreach($terms as $term_key => $term){
                            $markup = '';
                            $post_type  = 'menu-item';
                            $key        = 'menu_type';
                            $value      = $term->term_id;
                            $num_of_pts = 6;
                            $compare    = 'LIKE';

                            $posts = olivia_get_posts_by_meta_info($post_type, $key, $value, $num_of_pts, $compare);
                            $markup = olivia_special_selection_markup($posts);
                            // echo "<pre>";
                            // print_r($term->term_id);
                            // exit;
                            $class = '';
                            if($first){
                                $class = 'active-tab';
                            }
                            $first = false;
                    ?>
                            <!--Tab-->
                            <div class="tab <?=$class?>" id="tab-<?=$term_key?>">
                                <div class="row clearfix">
                                    <?=$markup?>
                                </div>
                            </div>
                    <?php 
                        }
                    ?>
                </div>
            </div>

            <div class="open-timing">
                <div class="hours"><?=$ss_timing?></div>
                <div class="link-box">
                    <a href="<?=$ss_link['url']?>" class="theme-btn btn-style-two clearfix">
                        <span class="btn-wrap">
                            <span class="text-one"><?=$ss_link['title']?></span>
                            <span class="text-two"><?=$ss_link['title']?></span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>