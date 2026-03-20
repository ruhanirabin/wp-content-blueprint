<?php
if (!defined("ABSPATH")) {return;}
/*
 * This is an auto-generated file by Fluent Snippets plugin.
 * Please do not edit manually.
 */
return array (
  'published' => 
  array (
    '1-auto-update-plugins-and.php' => 
    array (
      'name' => 'Auto Update Plugins and Themes',
      'description' => '',
      'type' => 'PHP',
      'status' => 'published',
      'tags' => 'WordPress System',
      'created_at' => '2025-08-08 10:48:15',
      'updated_at' => '2025-08-08 10:48:15',
      'run_at' => 'all',
      'priority' => 10,
      'group' => 'Site Functions',
      'condition' => 
      array (
        'status' => 'no',
        'run_if' => 'assertive',
        'items' => 
        array (
          0 => 
          array (
          ),
        ),
      ),
      'load_as_file' => '',
      'load_in_block_editor' => '',
      'file_name' => '1-auto-update-plugins-and.php',
    ),
    '2-disable-update-notifications-emails.php' => 
    array (
      'name' => 'Disable Update Notifications Emails',
      'description' => '',
      'type' => 'PHP',
      'status' => 'published',
      'tags' => 'WordPress System',
      'created_at' => '2025-08-08 10:49:48',
      'updated_at' => '2025-08-08 10:49:48',
      'run_at' => 'all',
      'priority' => 10,
      'group' => 'Site Functions',
      'condition' => 
      array (
        'status' => 'no',
        'run_if' => 'assertive',
        'items' => 
        array (
          0 => 
          array (
          ),
        ),
      ),
      'load_as_file' => '',
      'load_in_block_editor' => '',
      'file_name' => '2-disable-update-notifications-emails.php',
    ),
  ),
  'draft' => 
  array (
  ),
  'hooks' => 
  array (
    'all' => 
    array (
      0 => '1-auto-update-plugins-and.php',
      1 => '2-disable-update-notifications-emails.php',
    ),
  ),
  'meta' => 
  array (
    'secret_key' => '1e371c49e93d6758933c4ee00b027566',
    'force_disabled' => 'no',
    'cached_at' => '2026-02-24 15:14:10',
    'cached_version' => '10.53',
    'cashed_domain' => 'https://colorful-morning-169713.1wp.site',
    'legacy_status' => 'new',
    'auto_disable' => 'yes',
    'auto_publish' => 'yes',
    'remove_on_uninstall' => 'no',
  ),
  'error_files' => 
  array (
  ),
);