<?php

namespace WPSpeed\Presentation\Shortcodes;

use WPSpeed\Application\SpeedService;

class WPSpeed{
    private SpeedService $service;

    public function __construct(SpeedService $service){
        $this->service = $service;
    }

    public function regiser(): void{
        add_shortcode('wpspeed_time', [$this, 'render']);
    }

    private function render(): string{
        //here need to add relation to the templates
    }
}