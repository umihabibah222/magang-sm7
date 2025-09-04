<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'ABTIMA - Perusahaan Konstruksi Terpercaya',
        ];

        return view('home', $data);
    }
}
