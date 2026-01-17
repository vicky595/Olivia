<?php 
    $ot_sub_title   = __( $args['meta_information']['our_team_sub_title'][0]);
    $ot_bg_image    = olivia_acf_image_field_data(__( $args['meta_information']['our_team_image'][0]));
?>
    <section class="inner-banner">
        <div class="image-layer" style="background-image: url(<?=$ot_bg_image?>);"></div>
        <div class="auto-container">
            <div class="inner">
                <div class="subtitle"><span><?=$ot_sub_title?></span></div>
                <div class="pattern-image"><img src="<?=get_template_directory_uri()?>/images/icons/separator.svg" alt="" title=""></div>
                <h1><span><?=$args['post_title']?></span></h1>
            </div>
        </div>
    </section>