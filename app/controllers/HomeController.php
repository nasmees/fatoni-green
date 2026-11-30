<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'page_title' => 'หน้าแรก',
        ], 'public');
    }
}
