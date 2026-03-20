<?php
// <Internal Doc Start>
/*
*
* @description: 
* @tags: WordPress System
* @group: Site Functions
* @name: Disable Update Notifications Emails
* @type: PHP
* @status: published
* @created_by: 1
* @created_at: 2025-08-08 10:49:48
* @updated_at: 2025-08-08 10:49:48
* @is_valid: 1
* @updated_by: 1
* @priority: 10
* @run_at: all
* @load_as_file: 
* @condition: {"status":"no","run_if":"assertive","items":[[]]}
*/
?>
<?php if (!defined("ABSPATH")) { return;} // <Internal Doc End> ?>
<?php
add_filter('auto_core_update_send_email', 'wpb_stop_auto_update_emails', 10, 4);

function wpb_stop_update_emails($send, $type, $core_update, $result)
{
    if (!empty($type) && $type == 'success') {
        return false;
    }
    return true;
}

add_filter('auto_plugin_update_send_email', '__return_false');

add_filter('auto_theme_update_send_email', '__return_false');