<?php
namespace WPSpeed\Presentation;

use WPSpeed\Infrastructure\Database\SpeedRepository;
use WPSpeed\Application\ChartDataBuilder;

class AjaxController
{
    private SpeedRepository $repository;
    private ChartDataBuilder $builder;

    public function __construct(SpeedRepository $repository, ChartDataBuilder $builder)
    {
        $this->repository = $repository;
        $this->builder = $builder;
    }

    public function register(): void
    {
        add_action('wp_ajax_wpspeed_chart', [$this, 'chart']);
    }

    public function chart(): void
    {
        $logs = $this->repository->getAll();
        wp_send_json($this->builder->build($logs, 'load_time'));
    }
}
