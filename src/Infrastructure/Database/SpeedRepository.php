<?php
namespace WPSpeed\Infrastructure\Database;

class SpeedRepository
{
    private string $table;

    public function __construct()
    {
        global $wpdb;
        $this->table = $wpdb->prefix . 'wpspeed_logs';
    }

    public function save(array $data): void
    {
        global $wpdb;
        $wpdb->insert($this->table, $data);
    }

    public function getAll(int $limit = 100): array
    {
        global $wpdb;
        return $wpdb->get_results(
            $wpdb->prepare("SELECT * FROM {$this->table} ORDER BY id DESC LIMIT %d", $limit),
            ARRAY_A
        );
    }
}
