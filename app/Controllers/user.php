<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        $users = $userModel->findAll();

        return "User Controller is working! Total users: " . count($users);
    }

    public function profile()
{
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    $userModel = new UserModel();

    $user = $userModel->find(session()->get('user_id'));

    if (!$user) {
        session()->destroy();
        return redirect()->to('/login');
    }

    $user['interests'] = json_decode(
        $user['interests'] ?? '[]',
        true
    ) ?? [];

    return view('pages/profile', ['user' => $user]);
}
    public function saveProfile()
    {
        $userModel = new UserModel();

        $data = [
            'name'       => $this->request->getPost('name'),
            'emailid'    => $this->request->getPost('emailid'),
            'username'   => $this->request->getPost('username'),
            'interests'  => json_encode($this->request->getPost('interests'))
        ];

        $userModel->insert($data);

        return redirect()->to('/profile');
    }

    public function authenticate()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('emailid');
        $password = $this->request->getPost('password');

        $user = $userModel->where('emailid', $email)->first();

        if ($user && password_verify($password, $user['password'])) {

            session()->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'isLoggedIn' => true
            ]);

            return redirect()->to('/post');

        } else {

            return redirect()->back()->with('error', 'Invalid email or password.');
        }
    }
    public function register()
{
    $userModel = new UserModel();

    $data = [
        'name'       => $this->request->getPost('name'),
        'username'   => $this->request->getPost('username'),
        'emailid'    => $this->request->getPost('emailid'),
        'password'   => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        ),
        'interests'  => json_encode(
            $this->request->getPost('interests') ?? []
        ),
        'created_at' => date('Y-m-d H:i:s')
    ];

    $userModel->insert($data);

    return redirect()->to('/login');
}
}
