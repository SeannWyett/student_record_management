<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SubjectButton extends Component
{
    public string $subjectName;

    /**
     * Create a new component instance.
     */
    public function __construct(string $subjectName)
    {
        $this->subjectName = $subjectName;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.subject-button');
    }
}
