<?php
namespace WPSpeed\Application;

use WPSpeed\Infrastructure\Database\SpeedRepository;

class SpeedService
{
    private array $strategies;
    private SpeedRepository $repository;

    public function __construct(array $strategies, SpeedRepository $repository)
    {
        $this->strategies = $strategies;
        $this->repository = $repository;
    }

    public function start(): void
    {
        foreach ($this->strategies as $strategy) {
            if (method_exists($strategy, 'start')) {
                $strategy->start();
            }
        }
    }

    public function finish(): void
    {
        $data = [
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'created_at' => current_time('mysql')
        ];

        foreach ($this->strategies as $strategy) {
            $data[$strategy->name()] = $strategy->measure();
        }

        $this->repository->save($data);
    }
}
