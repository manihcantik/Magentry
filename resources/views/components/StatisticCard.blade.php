<?php

namespace App\View\Components;

use Illuminate\View\Component;

class StatisticCard extends Component
{
    public $icon;
    public $title;
    public $value;
    public $color;

    public function __construct($icon, $title, $value, $color = 'primary')
    {
        $this->icon = $icon;
        $this->title = $title;
        $this->value = $value;
        $this->color = $color; // Default ke 'primary' jika tidak diset
    }

    public function render()
    {
        return view('components.statistic-card');
    }
}