<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('home.dashboard-page', ['stats' => $this->dashboardStatistics()]);
    }







    private function dashboardStatistics(): array
    {
        $studentCount = Student::count();
        return [
            'studentCount' => $studentCount
        ];
    }
}
