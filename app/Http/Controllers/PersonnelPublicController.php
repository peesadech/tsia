<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Personnel;
use Illuminate\View\View;

class PersonnelPublicController extends Controller
{
    public function index(): View
    {
        $departments = Department::active()
            ->ordered()
            ->with(['activePersonnel.positionRelation'])
            ->get()
            ->filter(fn ($dept) => $dept->activePersonnel->isNotEmpty());

        // Members without department
        $unassigned = Personnel::active()
            ->with('positionRelation')
            ->ordered()
            ->whereNull('department_id')
            ->get();

        return view('public.personnel', compact('departments', 'unassigned'));
    }
}
