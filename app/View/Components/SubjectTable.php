<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class SubjectTable extends Component
{
    public Collection $enrollments;

    /**
     * Create a new component instance.
     */
    public function __construct($enrollments = null)
    {
        $this->enrollments = collect($enrollments);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.subject-table');
    }
}
