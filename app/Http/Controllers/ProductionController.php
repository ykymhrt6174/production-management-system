<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {

    $breadcrumbs = [
        [
            'name' => '生産管理',
        ]
    ];

        return view('production', compact('breadcrumbs'));
    }

    public function plan()
    {

    $breadcrumbs = [
        [
            'name' => '生産管理',
            'route' => 'production.index'
        ],
        [
            'name' => '生産計画',
        ]
    ];

        return view('production_plan', compact('breadcrumbs'));
    }

    public function record()
    {

    $breadcrumbs = [
        [
            'name' => '生産管理',
            'route' => 'production.index'
        ],
        [
            'name' => '生産履歴',
        ]
    ];

        return view('production_record', compact('breadcrumbs'));
    }
}
