<?php

namespace WPSpeed\Application;

class ChartDataBuilder
{
    public function build(array $logs, string $metric): array
    {
        $labels = [];
        $values = [];
        $urls = [];

        foreach ($logs as $log) {

            $labels[] = $log['created_at'];
            $values[] = $log[$metric];
            $urls[] = $log['url'];
        }

        return [
            'labels' => $labels,
            'values' => $values,
            'urls' => $urls
        ];
    }
}