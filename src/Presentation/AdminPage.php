<?php

namespace WPSpeed\Presentation;

use WPSpeed\Infrastructure\Database\SpeedRepository;
use WPSpeed\Application\ChartDataBuilder;
use WPSpeed\Config\PluginConfig;

class AdminPage
{
    private SpeedRepository $repository;
    private ChartDataBuilder $builder;

    public function __construct(
        SpeedRepository $repository,
        ChartDataBuilder $builder
    ) {
        $this->repository = $repository;
        $this->builder = $builder;
    }

    /**
     * Register hooks
     */
    public function register(): void
    {
        add_action('admin_menu', function () {
            add_menu_page(
                'WP Speed',
                'WP Speed',
                'manage_options',
                'wpspeed',
                [$this, 'render']
            );
        });

        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
    }

    /**
     * Load assets only on plugin page
     */
    public function enqueue($hook): void
    {
        if ($hook !== 'toplevel_page_wpspeed') {
            return;
        }

        /**
         * Chart.js CDN
         */
        wp_enqueue_script(
            'chartjs',
            'https://cdn.jsdelivr.net/npm/chart.js',
            [],
            null,
            true
        );

        /**
         * Plugin chart script
         */
        wp_enqueue_script(
            'wpspeed-chart',
            WPSPEED_URL . 'assets/js/admin-chart.js',
            ['chartjs'],
            '1.0',
            true
        );

        /**
         * Prepare chart data
         */
        $logs = $this->repository->getAll();

        $data = $this->builder->build($logs, 'load_time');

        wp_localize_script(
            'wpspeed-chart',
            'wpspeedData',
            $data
        );
    }

    /**
     * Render admin page
     */
    public function render(): void
    {
        echo '
        <div class="wrap">
            <h1>WP Speed Analytics</h1>

            <div style="max-width:900px">
                <canvas id="wpspeed-chart"></canvas>
            </div>
        </div>
        ';
    }
}