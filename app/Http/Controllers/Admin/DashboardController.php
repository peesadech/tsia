<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Illustrator;
use App\Models\IllustratorWork;
use App\Models\Page;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $illustratorCount = Illustrator::count();
        $workCount = IllustratorWork::count();
        $pageCount = Page::count();
        $bannerCount = Banner::count();

        return view('admin.dashboard', compact('illustratorCount', 'workCount', 'pageCount', 'bannerCount'));
    }
}
