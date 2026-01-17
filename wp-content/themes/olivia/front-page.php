<?php 
    get_header();

    $olivia_post_data = olivia_get_page_by_page_id(get_the_ID());

    $section_visibility = olivia_acf_checkbox_field_data($olivia_post_data->meta_information['section_visibility'][0]);

    if(!$section_visibility){
        $section_visibility = array();
    }
    // if (in_array("slider", $section_visibility)){
        get_template_part( 'includes/res_nav');
    // }
?>

    <!--Info Back Drop-->
    <div class="info-back-drop"></div>
    
    <!-- Hidden Bar -->
    <?php 
        // if (in_array("slider", $section_visibility)){
            get_template_part( 'includes/info_bar');
        // }
    ?>

    <!--End Hidden Bar -->
    <?php 
        if (in_array("slider", $section_visibility)){
            get_template_part( 'includes/slider');
        }
    ?>

    <!--We Offer Section-->
    <?php 
        if (in_array("top_notch", $section_visibility)){
            get_template_part( 'includes/sections/top_notch','name', (array) $olivia_post_data);
        }
    ?>

    <!--Story Section-->
    <?php 
        if (in_array("our_story", $section_visibility)){
            get_template_part( 'includes/sections/our_story','name', (array) $olivia_post_data);
        }
    ?>

    <!--Special Dish Section-->
    <?php 
        if (in_array("special_dish", $section_visibility)){
            get_template_part( 'includes/sections/special_dish','name', (array) $olivia_post_data);
        }
    ?>

    <!--Menu Section-->
    <?php 
        if (in_array("special_selection", $section_visibility)){
            get_template_part( 'includes/sections/special_selection','name', (array) $olivia_post_data);
        }
    ?>

    <!--Special Offer Section-->
    <?php 
        if (in_array("special_offer", $section_visibility)){
            get_template_part( 'includes/sections/special_offer','name', (array) $olivia_post_data);
        }
    ?>

    <!--Testimonials Section-->
    <?php 
        if (in_array("testimonials", $section_visibility)){
            get_template_part( 'includes/sections/testimonials','name', (array) $olivia_post_data);
        }
    ?>

    <!--Reservation Section-->
    <?php 
        if (in_array("reservation_contact_us", $section_visibility)){
    ?>
            <section class="reserve-section">
                <div class="auto-container">
                    <div class="outer-box">
                        <div class="row clearfix">
                            <div class="reserv-col col-lg-8 col-md-12 col-sm-12">
                                <div class="inner">
                                    <div class="title">
                                        <h2>Online Reservation</h2>
                                        <div class="request-info">Booking request <a href="#">+88-123-123456</a> or fill out the order form</div>
                                    </div>
                                    <div class="default-form reservation-form">
                                        <form method="post" action="index.html">
                                            <div class="row clearfix">
                                                <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                                    <div class="field-inner">
                                                        <input type="text" name="fieldname" value="" placeholder="Your Name" required>
                                                    </div>
                                                </div>
                                                <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                                    <div class="field-inner">
                                                        <input type="text" name="fieldname" value="" placeholder="Phone Number" required>
                                                    </div>
                                                </div>
                                                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                                    <div class="field-inner">
                                                        <span class="alt-icon far fa-user"></span>
                                                        <select class="l-icon">
                                                            <option>1 Person</option>
                                                            <option>2 Person</option>
                                                            <option>3 Person</option>
                                                            <option>4 Person</option>
                                                            <option>5 Person</option>
                                                            <option>6 Person</option>
                                                            <option>7 Person</option>
                                                        </select>
                                                        <span class="arrow-icon far fa-angle-down"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group col-lg-4 col-md-6 col-sm-12">
                                                    <div class="field-inner">
                                                        <span class="alt-icon far fa-calendar"></span>
                                                        <input class="l-icon datepicker" type="text" name="fieldname" value="" placeholder="DD-MM-YYYY" required readonly>
                                                        <span class="arrow-icon far fa-angle-down"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group col-lg-4 col-md-12 col-sm-12">
                                                    <div class="field-inner">
                                                        <span class="alt-icon far fa-clock"></span>
                                                        <select class="l-icon">
                                                            <option>08 : 00 am</option>
                                                            <option>09 : 00 am</option>
                                                            <option>10 : 00 am</option>
                                                            <option>11 : 00 am</option>
                                                            <option>12 : 00 pm</option>
                                                            <option>01 : 00 pm</option>
                                                            <option>02 : 00 pm</option>
                                                            <option>03 : 00 pm</option>
                                                            <option>04 : 00 pm</option>
                                                            <option>05 : 00 pm</option>
                                                            <option>06 : 00 pm</option>
                                                            <option>07 : 00 pm</option>
                                                            <option>08 : 00 pm</option>
                                                            <option>09 : 00 pm</option>
                                                            <option>10 : 00 pm</option>
                                                        </select>
                                                        <span class="arrow-icon far fa-angle-down"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                                    <div class="field-inner">
                                                        <textarea name="fieldname" placeholder="Message" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                                    <div class="field-inner">
                                                        
                                                        <button type="submit" class="theme-btn btn-style-one clearfix">
                                                            <span class="btn-wrap">
                                                                <span class="text-one">book a table</span>
                                                                <span class="text-two">book a table</span>
                                                            </span>
                                                        </button>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="info-col col-lg-4 col-md-12 col-sm-12">
                                <div class="inner">
                                    <div class="title">
                                        <h2>Contact Us</h2>
                                    </div>
                                    <div class="data">
                                        <div class="booking-info">
                                            <div class="bk-title">Booking request</div>
                                            <div class="bk-no"><a href="tel:+88-123-123456">+88-123-123456</a></div>
                                        </div>
                                        <div class="separator"><span></span></div>
                                        <ul class="info">
                                            <li><strong>Location</strong><br>Restaurant St, Delicious City, London 9578, UK</li>
                                            <li><strong>Lunch Time</strong><br>Monday to Sunday <br>11.00 am - 2.30pm</li>
                                            <li><strong>Dinner Time</strong><br>Monday to Sunday <br>05.00 pm - 10.00pm</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
    <?php
        }
    ?>

    <!--Why Us Section-->
    <?php 
        if (in_array("why_choose_us", $section_visibility)){
            get_template_part( 'includes/sections/why_choose_us','name', (array) $olivia_post_data);
        }
    ?>

    <!--Featured Links Section-->
    <?php 
        if (in_array("best_selected_latest", $section_visibility)){
            get_template_part( 'includes/sections/best_selected_latest','name', (array) $olivia_post_data);
        }
    ?>

    <!--Team Section-->
    <?php 
        if (in_array("experienced_team", $section_visibility)){
            get_template_part( 'includes/sections/experienced_team','name', (array) $olivia_post_data);
        }
    ?>

    <!--Intro Section-->
    <?php 
        if (in_array("amazing_experience", $section_visibility)){
            get_template_part( 'includes/sections/amazing_experience','name', (array) $olivia_post_data);
        }
    ?>

    <!--Recnt Updates Section-->
    <?php 
        if (in_array("recent_updates", $section_visibility)){
            get_template_part( 'includes/sections/recent_updates','name', (array) $olivia_post_data);
        }
    ?>

    <?php get_footer();?>