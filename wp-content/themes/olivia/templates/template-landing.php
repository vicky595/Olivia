<?php
    /**
     * Template Name: Landing
     * Template Post Type: page
     *
     * @package WordPress
     * @subpackage Olivia
     * @since Olivia 1.0
     */
    get_header();

    $olivia_post_data = olivia_get_page_by_page_id(get_the_ID());
    $section_visibility = olivia_acf_checkbox_field_data($olivia_post_data->meta_information['section_visibility'][0]);

    if(!$section_visibility){
        $section_visibility = array();
    }
?> 
    <!--Menu Backdrop-->
    <div class="menu-backdrop"></div>

    <!-- Hidden Navigation Bar -->
    <?php
        // if (in_array("slider", $section_visibility)){
            get_template_part( 'includes/sections/landing/res_nav');
        // }
    ?>
    <!-- / Hidden Bar -->

    <!--Info Back Drop-->
    <div class="info-back-drop"></div>
    
    <!-- Hidden Bar -->
    <?php 
        // if (in_array("slider", $section_visibility)){
            get_template_part( 'includes/sections/landing/info_bar');
        // }
    ?>
    <!--End Hidden Bar -->

    <!-- Banner Section -->
    <?php 
        if (in_array("slider", $section_visibility)){
            get_template_part( 'includes/sections/landing/slider','name', (array) $olivia_post_data);
        }
    ?>
    <!--End Banner Section -->

    <!--About Section-->
    <?php 
        if (in_array("who_we_are", $section_visibility)){
            get_template_part( 'includes/sections/landing/who_we_are','name', (array) $olivia_post_data);
        }
    ?>

    <!--Fluid Section-->
    <?php 
        if (in_array("experienced", $section_visibility)){
            get_template_part( 'includes/sections/landing/experienced','name', (array) $olivia_post_data);
        }
    ?>

    <!--Fluid Section-->
    <?php 
        if (in_array("delightful", $section_visibility)){
            get_template_part( 'includes/sections/landing/delightful','name', (array) $olivia_post_data);
        }
    ?>

    <!--Menu Section-->
    <?php 
        if (in_array("menu_section", $section_visibility)){
            get_template_part( 'includes/sections/landing/menu_section','name', (array) $olivia_post_data);
        }
    ?>


    <!--Testimonials Section-->
    <?php 
        if (in_array("testimonials", $section_visibility)){
            get_template_part( 'includes/sections/landing/testimonials','name', (array) $olivia_post_data);
        }
    ?>

    <!--Why Us Section-->
    <?php 
        if (in_array("why_choose_us", $section_visibility)){
            get_template_part( 'includes/sections/landing/why_choose_us','name', (array) $olivia_post_data);
        }
    ?>

    <!--Gallery Section-->
    <?php 
        if (in_array("image_gallery", $section_visibility)){
            get_template_part( 'includes/sections/landing/image_gallery','name', (array) $olivia_post_data);
        }
    ?>

    <!--Online Reservation Section-->
    <?php 
        if (in_array("reservation", $section_visibility)){
            get_template_part( 'includes/sections/landing/reservation','name', (array) $olivia_post_data);
        }
    ?>

    <!--Team Section-->
    <?php 
        if (in_array("experienced_team", $section_visibility)){
            get_template_part( 'includes/sections/landing/experienced_team','name', (array) $olivia_post_data);
        }
    ?>

    <!--Recnt Updates Section-->
    <?php 
        if (in_array("recent_updates", $section_visibility)){
            get_template_part( 'includes/sections/landing/recent_updates','name', (array) $olivia_post_data);
        }
    ?>
<?php get_footer();?>