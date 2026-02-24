<?php
namespace WPSpeed\Domain\Metric;

interface MetricStrategyInterface
{
    public function measure(): float;
    public function name(): string;
}
