<?php
/**
 *
   Plugin Name: Josh Admin Menu
 K
  Description: Just an example for the admin menu
*/
 function josh_admin_menu()
 {
    add_menu_page('Forms','Form Items','manage_options','josh-admin-menu','josh_admin_menu_main','dashicons-cart',4);
    add_submenu_page('josh-admin-menu','Archived Submissions','Archive','manage_options','josh-admin-menu-sub-archive','josh-admin-menu-sub-archive');
}
add_action('admin_menu','josh_admin_menu');
	
function josh_admin_menu_main()

{
    echo '<div class="wrap"><h2>Form Submissions</h2>welcome to the form submissions</div>';
}

function josh_admin_menu_sub_archive()

{
	echo '<div class="wrap">Submenu Option Page Archives</div>';
}

?>