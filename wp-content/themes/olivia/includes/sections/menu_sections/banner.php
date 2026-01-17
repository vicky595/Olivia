<?php 
    $mh_sub_title = __( $args['meta_information']['header_sub_title'][0]);
    $mh_bg_image  = olivia_acf_image_field_data(__( $args['meta_information']['header_background_image'][0]));
?>
    <section class="inner-banner">
        <div class="image-layer" style="background-image: url(<?=$mh_bg_image?>);"></div>
        <div class="auto-container">
            <div class="inner">
                <div class="subtitle"><span><?=$mh_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h1><span><?=$args['post_title']?></span></h1>
            </div>
        </div>
    </section>