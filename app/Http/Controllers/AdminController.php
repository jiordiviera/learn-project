<?php

namespace App\Http\Controllers;

use App\Contracts\UtilityServiceInterface;

class AdminController extends Controller
{
    public function index(UtilityServiceInterface $utilityService)
    {
        $utilityService->utility();
    }
}
