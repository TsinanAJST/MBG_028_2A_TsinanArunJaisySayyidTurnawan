<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class BahanBaku extends BaseController
{
    public function index()
    {
        return view('gudang/bahan/index');
    }
}
    