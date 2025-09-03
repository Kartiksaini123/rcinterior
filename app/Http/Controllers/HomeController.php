<?php

namespace App\Http\Controllers;

use App\Models\WebsiteSetting;
use App\Models\FinancialTerm;
use App\Models\ProjectExecutionTerm;
use App\Models\ScopeMaterialTerm;
use App\Models\WarrantyLegalTerm;
use App\Models\ForceMajeureTerm;
use App\Models\ImportantNotice;
use App\Models\ProjectType;
use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $settings       = WebsiteSetting::first();
       $financialTerm = FinancialTerm::first();
        $ProjectExecutionTerm      = ProjectExecutionTerm::first();
        $ScopeMaterialTerm         = ScopeMaterialTerm::first();
        $WarrantyLegalTerm     = WarrantyLegalTerm::first();
        $ForceMajeureTerm     = ForceMajeureTerm::first();
        $ImportantNotice        = ImportantNotice::first();
        $projectTypes   = ProjectType::all();
        $items          = Item::all();

        return view('welcome', compact(
            'settings',
            'financialTerm',
            'ProjectExecutionTerm',
            'ScopeMaterialTerm',
            'WarrantyLegalTerm',
            'ForceMajeureTerm',
            'ImportantNotice',
            'projectTypes',
            'items'
        ));
    }
}
