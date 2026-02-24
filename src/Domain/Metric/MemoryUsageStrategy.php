<?php
namespace WPSpeed\Domain\Metric;

class MemoryUsageStrategy implements MetricStrategyInterface
{
    public function measure(): float
    {
        return memory_get_peak_usage(true) / 1024 / 1024;
    }

    public function name(): string
    {
        return 'memory_usage';
    }
}
