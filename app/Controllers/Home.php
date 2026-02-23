<?php

namespace App\Controllers;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index()
    {
        $data =[];

        // Creating new instance of UserModel, fetching user data 'ID' of user
        $model = new UserModel();
        $data['user'] = $model->where('id', session()->get('id'))->first();

        echo view('templates/header', $data);
        echo view('home');
        echo view('templates/footer');
    }
}
