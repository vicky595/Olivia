<?php
    /**
     * Template Name: Our Chef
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
        if (in_array("our_team", $section_visibility)){
            get_template_part( 'includes/sections/chef/our_team','name', (array) $olivia_post_data);
        }
    ?>
    <!--End Banner Section -->

    <!--Chef Section-->
    <?php 
        if (in_array("experience", $section_visibility)){
            get_template_part( 'includes/sections/chef/experience','name', (array) $olivia_post_data);
        }
    ?>

    <!--quote Section-->
    <?php 
        if (in_array("quote", $section_visibility)){
            get_template_part( 'includes/sections/chef/quote','name', (array) $olivia_post_data);
        }
    ?>

    <!--Team Section-->
    <?php 
        if (in_array("experienced_team", $section_visibility)){
            get_template_part( 'includes/sections/chef/experienced_team','name', (array) $olivia_post_data);
        }
    ?>
<?php get_footer();?>