<?php 
    $os_sub_title   = __( $args['meta_information']['our_story_sub_title'][0]);
    $os_bg_image    = olivia_acf_image_field_data(__( $args['meta_information']['our_story_image'][0]));
?>
    <section class="inner-banner">
        <div class="image-layer" style="background-image: url(<?=$os_bg_image?>);"></div>
        <div class="auto-container">
            <div class="inner">
                <div class="subtitle"><span><?=$os_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h1><span><?=$args['post_title']?></span></h1>
            </div>
        </div>
    </section>