<?php
/**
 * Template Name: About Us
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
        get_template_part( 'includes/res_nav');
    // }
?>
    <!-- / Hidden Bar -->

    <!--Info Back Drop-->
    <div class="info-back-drop"></div>
    
    <!-- Hidden Bar -->
    <?php 
        // if (in_array("slider", $section_visibility)){
            get_template_part( 'includes/info_bar');
        // }
    ?>
    <!--End Hidden Bar -->

    <!-- Inner Banner Section -->
    <?php 
        if (in_array("our_story", $section_visibility)){
            get_template_part( 'includes/sections/about_us/our_story','name', (array) $olivia_post_data);
        }
    ?>
    <!--End Banner Section -->

    <!--About Section-->
    <?php 
        if (in_array("who_we_are", $section_visibility)){
            get_template_part( 'includes/sections/about_us/who_we_are','name', (array) $olivia_post_data);
        }
    ?>

    <!--Fluid Section-->
    <?php 
        if (in_array("experienced", $section_visibility)){
            get_template_part( 'includes/sections/about_us/experienced','name', (array) $olivia_post_data);
        }
    ?>

    <!--Fluid Section-->
    <?php 
        if (in_array("delightful", $section_visibility)){
            get_template_part( 'includes/sections/about_us/delightful','name', (array) $olivia_post_data);
        }
    ?>

    <!--Services Section-->
    <?php 
        if (in_array("our_services", $section_visibility)){
            get_template_part( 'includes/sections/about_us/our_services','name', (array) $olivia_post_data);
        }
    ?>

    <!--Testimonials Section-->
    <?php 
        if (in_array("testimonials", $section_visibility)){
            get_template_part( 'includes/sections/about_us/testimonials','name', (array) $olivia_post_data);
        }
    ?>

    <!--Why Us Section-->
    <?php 
        if (in_array("why_choose_us", $section_visibility)){
            get_template_part( 'includes/sections/about_us/why_choose_us','name', (array) $olivia_post_data);
        }
    ?>

    <!--Gallery Section-->
    <?php 
        if (in_array("image_gallery", $section_visibility)){
            get_template_part( 'includes/sections/about_us/image_gallery','name', (array) $olivia_post_data);
        }
    ?>
<?php get_footer();?>