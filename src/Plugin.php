<?php
namespace WPSpeed;

use WPSpeed\Domain\Metric\LoadTimeStrategy;
use WPSpeed\Domain\Metric\MemoryUsageStrategy;
use WPSpeed\Infrastructure\Database\SpeedRepository;
use WPSpeed\Application\SpeedService;
use WPSpeed\Application\ChartDataBuilder;
use WPSpeed\Presentation\AdminPage;

class Plugin
{
    public function init(): void
    {
        $repository = new SpeedRepository();

        $strategies = [
            new LoadTimeStrategy(),
            new MemoryUsageStrategy(),
        ];

        $service = new SpeedService($strategies, $repository);

        add_action('init', [$service, 'start']);
        add_action('shutdown', [$service, 'finish']);

        $chartBuilder = new ChartDataBuilder();
        $admin = new AdminPage($repository, $chartBuilder);
        $admin->register();
    }
}
