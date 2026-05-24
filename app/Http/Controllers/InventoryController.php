<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {

    $breadcrumbs = [
        [
            'name' => '在庫管理',
            'route' => 'inventory.index'
        ]
    ];

        return view('inventory', compact('breadcrumbs'));
    }

    public function list()
    {

    $breadcrumbs = [
        [
            'name' => '在庫管理',
            'route' => 'inventory.index'
        ],
        [
            'name' => '在庫一覧',
        ]
    ];

        return view('inventory_list', compact('breadcrumbs'));
    }

    public function shipment()
    {

    $breadcrumbs = [
        [
            'name' => '在庫管理',
            'route' => 'inventory.index'
        ],
        [
            'name' => '出荷一覧',
        ]
    ];

        return view('inventory_shipment', compact('breadcrumbs'));
    }
}
