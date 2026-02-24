<?php

namespace WPSpeed\Infrastructure\Database;

class Migration
{
    private const VERSION = '1.0.0';
    private const OPTION_KEY = 'wpspeed_db_version';

    public static function up(): void
    {
        global $wpdb;

        $table = $wpdb->prefix . 'wpspeed_logs';
        $charset = $wpdb->get_charset_collate();

        $installed_version = get_option(self::OPTION_KEY);

        // Проверяем существует ли таблица
        $table_exists = $wpdb->get_var(
            $wpdb->prepare(
                "SHOW TABLES LIKE %s",
                $table
            )
        );

        // Если таблица существует и версия совпадает — ничего не делаем
        if ($table_exists === $table && $installed_version === self::VERSION) {
            return;
        }

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql = "CREATE TABLE $table (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            url TEXT NOT NULL,
            load_time FLOAT NOT NULL,
            memory_usage FLOAT NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            INDEX created_at_index (created_at)
        ) $charset;";

        dbDelta($sql);

        update_option(self::OPTION_KEY, self::VERSION);
    }
}