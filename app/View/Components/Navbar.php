<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\CreateDepartment;

class Navbar extends Component
{
    /**
     * Academic departments for the academics dropdown menu.
     */
    public $academicDepartments;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->academicDepartments = CreateDepartment::where('is_visible', true)->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar', ['academicDepartments' => $this->academicDepartments]);
    }
}
