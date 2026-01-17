<?php 
    $quo_description    = __( $args['meta_information']['quote_description'][0]);
    $quo_designation    = __( $args['meta_information']['quote_designation'][0]);
    $quo_bg_image       = olivia_acf_image_field_data(__( $args['meta_information']['quote_background_image'][0]));
?>
    <section class="intro-section quote">
        <div class="image-layer" style="background-image: url(<?=$quo_bg_image?>);"></div>
        <div class="auto-container">
            <div class="content-box">
                <h3><?=$quo_description?></h3>
                <div class="separator"><span></span><span></span><span></span></div>
                <div class="auth-title"><?=$quo_designation?></div>
            </div>

        </div>
    </section>