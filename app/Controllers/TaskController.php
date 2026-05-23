<?php

namespace App\Controllers;

class TaskController extends BaseController
{
   
    public function index()
    {
        return view('task_view');
    }

    
    public function submit()
    {
        
        $data['user_input'] = $this->request->getPost('user_input');
        
       
        return view('task_view', $data);
    }
}