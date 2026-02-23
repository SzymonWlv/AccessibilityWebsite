<?php

namespace App\Controllers;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $data =[];

        // Getting ID session from user and combining views
        $model = new UserModel();
        $data['user'] = $model->where('id', session()->get('id'))->first();

        echo view('templates/header', $data);
        echo view('dashboard');
        echo view('templates/footer');
    }

    // Method to send emails from Dashboard -
    public function sendMail()
    {
        helper(['form', 'url']);

        // Validating inputs in-order to send email - Username - Email - Message required
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required',
            'email' => 'required|valid_email',
            'message' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Email configuration - Setting - Username - Email - Message
        $email = \Config\Services::email();
        $email->setFrom($this->request->getPost('email'), $this->request->getPost('username'));
        $email->setTo('websiteartefact@gmail.com');
        $email->setSubject('ARTEFACT WEBSITE EMAIL');
        $email->setMessage('Name: ' . $this->request->getPost('username') . '<br>' .
                           'Email: ' . $this->request->getPost('email') . '<br>' .
                           'Message: ' . $this->request->getPost('message'));

        // Return message to show if sending email was succesful or failed
        if ($email->send()) {
            return redirect()->back()->with('message', 'Email successfully sent');
        } else {
            return redirect()->back()->with('message', 'Failed to send email');
        }
    }
}
