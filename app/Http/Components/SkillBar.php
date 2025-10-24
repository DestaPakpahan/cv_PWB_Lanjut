<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SkillBar extends Component
{
    public $label;
    public $value;

    public function __construct($label = '', $value = 0)
    {
        $this->label = $label;
        $this->value = (int)$value;
    }

    public function render()
    {
        return view('components.skill-bar');
    }
}
