<?php
// <Internal Doc Start>
/*
*
* @description: 
* @tags: WordPress System
* @group: Site Functions
* @name: Auto Update Plugins and Themes
* @type: PHP
* @status: published
* @created_by: 1
* @created_at: 2025-08-08 10:48:15
* @updated_at: 2025-08-08 10:48:15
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
add_filter("auto_update_plugin", "__return_true");
add_filter("auto_update_theme", "__return_true");
add_filter("allow_minor_auto_core_updates", "__return_true");