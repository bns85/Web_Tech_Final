<?php

namespace App\Controllers;

use App\Models\PostModel;

class Post extends BaseController
{
    public function index()
    {
        $postModel = new PostModel();

        $posts = $postModel->findAll();

        return view('pages/post', ['posts' => $posts]);
    }

    public function save()
    {
        $postModel = new PostModel();

        $data = [
            'title'   => $this->request->getPost('title'),
            'content' => $this->request->getPost('content')
        ];

        $postModel->insert($data);

        return redirect()->to('/post');
    }
    public function edit($id)
{
    $postModel = new PostModel();

    $post = $postModel->find($id);

    if (!$post) {
        return redirect()->to('/post');
    }

    return view('pages/edit', ['post' => $post]);
}

    public function delete($id)
    {
        $postModel = new PostModel();

        $postModel->delete($id);

        return redirect()->to('/post');
    }
    public function update($id)
{
    $postModel = new PostModel();

    $data = [
        'title'   => $this->request->getPost('title'),
        'content' => $this->request->getPost('content')
    ];

    $postModel->update($id, $data);

    return redirect()->to('/post');
}
}