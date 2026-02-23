<?php namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        $data =[];
        helper(['form']);

        // Login functionality - Validating input and redirecting to dashboard if successful
        if ($this->request->getMethod() == 'post') {
            $rules = [
                'email' => 'required|min_length[6]|max_length[50]|valid_email',
                'password' => 'required|min_length[8]|max_length[250]|validateUser[email, password]'
            ];

            $errors = [
                'password' => [
                    'validateUser' => 'Email or password don\'t match'
                ]
            ];

            if (! $this->validate($rules, $errors)) {
                $data['validation'] = $this->validator;
            } else {
                $model = new UserModel();

                $user = $model->where('email', $this->request->getVar('email'))->first();
                $this->setUserSession($user);

                return redirect()->to('dashboard');
            }
        }
        
        echo view('templates/header', $data);
        echo view('login');
        echo view('templates/footer');
    }

    // Register method - Validates user input
    public function register()
    {   
        $data =[];
        helper(['form']);

        if ($this->request->getMethod() == 'post') {
            $rules = [
                'firstname' => 'required|min_length[3]|max_length[50]',
                'lastname' => 'required|min_length[3]|max_length[50]',
                'email' => 'required|min_length[6]|max_length[50]|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[8]|max_length[250]',
                'confirm_password' => 'matches[password]'
            ];
            // Registers a new user in the database
            if (! $this->validate($rules)) {
                $data['validation'] = $this->validator;
            } else {
                $model = new UserModel();
                $newData = [
                    'firstname' => $this->request->getVar('firstname'),
                    'lastname' => $this->request->getVar('lastname'),
                    'email' => $this->request->getVar('email'),
                    'password' => $this->request->getVar('password'),
                ];
                // Flashdata informs user if registration has been successful
                $model->save($newData);
                $session = session();
                $session->setFlashdata('success', 'Successful Registration');
                return redirect()->to('/');
            }
        }

        echo view('templates/header', $data);
        echo view('register');
        echo view('templates/footer');
    }

    // Method for user profile updates 
    public function profile()
    {
        $data =[];
        helper(['form']);

        if ($this->request->getMethod() == 'post') {
            $rules = [
                'firstname' => 'required|min_length[3]|max_length[50]',
                'lastname' => 'required|min_length[3]|max_length[50]',
            ];

            if (!empty($this->request->getPost('password'))) {
                $rules['password'] = 'required|min_length[8]|max_length[250]';
                $rules['confirm_password'] = 'matches[password]';
            }   

            if (! $this->validate($rules)) {
                $data['validation'] = $this->validator;
            } else {
                $model = new UserModel();
                $newData = [
                    'id' => session()->get('id'),
                    'firstname' => $this->request->getPost('firstname'),
                    'lastname' => $this->request->getPost('lastname'),
                    'phone' => $this->request->getPost('phone'),
                    'address' => $this->request->getPost('address'),
                ];
                if (!empty($this->request->getPost('password'))) {
                    $newData['password'] = $this->request->getPost('password');
                }
                
                // Message to inform user about profile update and redirecting to /profile view
                $model->save($newData);
                session()->setFlashdata('success', 'Successfuly Updated');
                return redirect()->to('/profile');
            }
        }

        $model = new UserModel();
        $data['user'] = $model->where('id', session()->get('id'))->first();

        echo view('templates/header', $data);
        echo view('profile');
        echo view('templates/footer'); 
    }

    // When user logout session is destroyed and redirected to homepage
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    // Setting user session after login or profile update
    private function setUserSession($user)
    {
        $data = [
            'id' => $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'isLoggedIn' => true,
        ];
        session()->set($data);
        return true;
    }
}