<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InspectionController extends Controller
{
    public function index()
    {

    $breadcrumbs = [
        [
            'name' => '検査管理',
        ]
    ];

        return view('inspection', compact('breadcrumbs'));
    }

    public function incomplete()
    {

    $breadcrumbs = [
        [
            'name' => '検査管理',
            'route' => 'inspection.index'
        ],
        [
            'name' => '検査未完了'
        ]
    ];

        return view('inspection_incomplete', compact('breadcrumbs'));
    }

    public function record()
    {

    $breadcrumbs = [
        [
            'name' => '検査管理',
            'route' => 'inspection.index'
        ],
        [
            'name' => '検査履歴'
        ]
    ];

        return view('inspection_record', compact('breadcrumbs'));
    }
}
