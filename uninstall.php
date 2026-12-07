<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// حذف تنظیمات افزونه هنگام حذف کامل
delete_option('lemoo_settings');