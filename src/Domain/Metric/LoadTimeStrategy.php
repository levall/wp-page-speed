<?php
namespace WPSpeed\Domain\Metric;

class LoadTimeStrategy implements MetricStrategyInterface
{
    private float $start;

    public function start(): void
    {
        $this->start = microtime(true);
    }

    public function measure(): float
    {
        return microtime(true) - $this->start;
    }

    public function name(): string
    {
        return 'load_time';
    }
}
