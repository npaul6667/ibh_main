<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\CommonModel;
use App\Libraries\FileUploadHelper;


class Admin extends BaseController
{
    protected $adminModel;
    protected $commonModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->commonModel = new CommonModel();
    }

    public function index()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Admin Dashboard',
            'page_title' => 'Dashboard'
        ];

        return view('admin/dashboard', $data);
    }

    public function login()
    {
        // If already logged in, redirect to home
        if (session()->get('admin_id')) {
            return redirect()->to('/admin');
        }


        $data['title'] = 'Admin Login';
        $data['error'] = '';

        // Check for POST submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            // Simple validation and authentication
            if (empty($username) || empty($password)) {
                $data['error'] = 'Please enter username and password';
            } else {
                $admin = $this->adminModel->verifyAdmin($username, $password);
                
                if ($admin) {
                    // Set session and redirect
                    session()->set([
                        'admin_id' => $admin['id'],
                        'admin_username' => $admin['username']
                    ]);
                    return redirect()->to('/admin/home');
                } else {
                    $data['error'] = 'Invalid username or password';
                }
            }
        }

        return view('admin/login', $data);
    }

 

  

    public function logout()
    {
        session()->remove(['admin_id', 'admin_username']);
        return redirect()->to('/admin/login');
    }
    
    public function dashboard()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Admin Dashboard',
            'page_title' => 'Dashboard'
        ];

        return view('admin/dashboard', $data);
    }
    
    public function home()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Admin Home',
            'page_title' => 'Home',
            'current_page' => 'home'
        ];
        $data['home1'] = $this->commonModel->getRecordByTable('home1' );
        $data['home2'] = $this->commonModel->getRecordByTable('home2' );
        $data['home3'] = $this->commonModel->getRecordByTable('home3' );
        $data['home4'] = $this->commonModel->getRecordByTable('home4' );
        $data['home5'] = $this->commonModel->getRecordByTable('home5' );
        $data['home6'] = $this->commonModel->getRecordByTable('home6' );
        $data['home7'] = $this->commonModel->getRecordByTable('home7' );
        $data['home8'] = $this->commonModel->getRecordByTable('home8' );
        $data['home9'] = $this->commonModel->getRecordByTable('home9' );
        $data['home10'] = $this->commonModel->getRecordByTable('home10' );

        return view('admin/home', $data);
    }

    public function save()
    {
        // Only process POST requests
        if (!$this->request->is('post')) {
            return redirect()->to('/admin/home');
        }

        // Handle file uploads using common helper
        $imgData = FileUploadHelper::handleFileUploads(
            $this->request,
            'public/uploads'
        );
        
        // Merge image data with POST data
        $postData = $this->request->getPost();
        $postData = array_merge($postData, $imgData);
        
        // Save component data using CommonModel
        $this->commonModel->saveComponentData($postData['table'] , $postData);

        return redirect()->to('/admin/'.preg_replace('/[0-9]+/', '', $postData['table']).'#'.$postData['table'] )->with('success', 'Data saved successfully!');


    }
    
    public function about()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'About Admin Panel',
            'page_title' => 'About',
            'current_page' => 'about'
        ];

         $data['about1'] = $this->commonModel->getRecordByTable('about1' );
         $data['about2'] = $this->commonModel->getRecordByTable('about2' );
         $data['about3'] = $this->commonModel->getRecordByTable('about3' );
         $data['about4'] = $this->commonModel->getRecordByTable('about4' );
         $data['about5'] = $this->commonModel->getRecordByTable('about5' );
         $data['about6'] = $this->commonModel->getRecordByTable('about6' );
         $data['about7'] = $this->commonModel->getRecordByTable('about7' );
         $data['about8'] = $this->commonModel->getRecordByTable('about8' );
         $data['about9'] = $this->commonModel->getRecordByTable('about9' );
         $data['about10'] = $this->commonModel->getRecordByTable('about10' );
         $data['about11'] = $this->commonModel->getRecordByTable('about11' );

        return view('admin/about', $data);
    }

       public function service()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Service Admin Panel',
            'page_title' => 'Service',
            'current_page' => 'service'
        ];

         $data['service1'] = $this->commonModel->getRecordByTable('service1' );
         $data['service2'] = $this->commonModel->getRecordByTable('service2' );
         $data['service3'] = $this->commonModel->getRecordByTable('service3' );
         $data['service4'] = $this->commonModel->getRecordByTable('service4' );
         $data['service5'] = $this->commonModel->getRecordByTable('service5' );
         $data['service6'] = $this->commonModel->getRecordByTable('service6' );
         

        return view('admin/service', $data);
    }

    public function contact()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Contact Admin Panel',
            'page_title' => 'Contact',
            'current_page' => 'contact'
        ];

         $data['contact1'] = $this->commonModel->getRecordByTable('contact1' );
         $data['contact2'] = $this->commonModel->getRecordByTable('contact2' );
         $data['contact3'] = $this->commonModel->getRecordByTable('contact3' );
         $data['contact4'] = $this->commonModel->getRecordByTable('contact4' );
         $data['contact5'] = $this->commonModel->getRecordByTable('contact5' );
         $data['contact6'] = $this->commonModel->getRecordByTable('contact6' );
         

        return view('admin/contact', $data);
    }

    public function privacy_policy()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Privacy Policy Admin Panel',
            'page_title' => 'Privacy Policy',
            'current_page' => 'privacy_policy'
        ];

         $data['privacy_policy1'] = $this->commonModel->getRecordByTable('privacy_policy1' );
         $data['privacy_policy2'] = $this->commonModel->getRecordByTable('privacy_policy2' );

        
         
         

        return view('admin/privacy-policy', $data);
    }

    public function terms_condition()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Terms Condition Admin Panel',
            'page_title' => 'Terms Condition',
            'current_page' => 'terms_condition'
        ];

         $data['terms_condition1'] = $this->commonModel->getRecordByTable('terms_condition1' );
         $data['terms_condition2'] = $this->commonModel->getRecordByTable('terms_condition2' );
        
         

        return view('admin/terms-condition', $data);
    }

     public function portfolio()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Portfolio Admin Panel',
            'page_title' => 'Portfolio',
            'current_page' => 'portfolio'
        ];

         $data['portfolio1'] = $this->commonModel->getRecordByTable('portfolio1' );
         $data['portfolio2'] = $this->commonModel->getRecordByTable('portfolio2' );
        
         $data['images']= $this->commonModel->getAllRecords('portfolio2' );

         

        return view('admin/portfolio', $data);
    }
    
    
    public function page($slug = null)
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }
        
        if (!$slug) {
            return redirect()->to('/admin/home');
        }
        
        // Sanitize slug
        $slug = esc($slug);
        
        // Define available dynamic pages
        $availablePages = [
            'help' => [
                'title' => 'Help & Support',
                'page_title' => 'Help',
                'content' => 'Get help and support for the admin panel.'
            ],
            'profile' => [
                'title' => 'User Profile',
                'page_title' => 'Profile',
                'content' => 'Manage your profile information and preferences.'
            ],
            'logs' => [
                'title' => 'System Logs',
                'page_title' => 'Logs',
                'content' => 'View system activity and error logs.'
            ],
            'backup' => [
                'title' => 'Backup System',
                'page_title' => 'Backup',
                'content' => 'Create and manage system backups.'
            ],
            'media' => [
                'title' => 'Media Library',
                'page_title' => 'Media',
                'content' => 'Upload and manage media files.'
            ],
            'content' => [
                'title' => 'Content Management',
                'page_title' => 'Content',
                'content' => 'Manage posts, pages, and other content.'
            ]
        ];
        
        // Check if page exists
        if (!isset($availablePages[$slug])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        
        $pageData = $availablePages[$slug];
        
        $data = [
            'title' => $pageData['title'],
            'page_title' => $pageData['page_title'],
            'current_page' => $slug,
            'page_content' => $pageData['content']
        ];

        return view('admin/dynamic_page', $data);
    }

public function portfolio_image_save()
{
    $db = \Config\Database::connect(); // ✅ FIX

    $files = $this->request->getFiles();

    if ($files && isset($files['dynamic_img'])) {
        $i=0;
        foreach ($files['dynamic_img'] as $file) {

            if ($file->isValid() && !$file->hasMoved()) {

                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/portfolio/', $newName);

                // Insert into DB
                $db->table('portfolio2')->insert([
                    'image' => $newName,
                    'text1' => $this->request->getPost('text1')[$i]
                ]);
            }
            $i++;
        }
    }

    return redirect()->back()->with('success', 'Images uploaded successfully');
}



public function portfolio_delete_image($id)
{
     $db = \Config\Database::connect(); // ✅ FIX
    $image = $db->table('portfolio2')->where('id', $id)->get()->getRow();

    if ($image) {

        if (file_exists('uploads/portfolio/' . $image->image)) {
            unlink('uploads/portfolio/' . $image->image);
        }

        $db->table('portfolio2')->where('id', $id)->delete();

        return $this->response->setJSON(['status' => 'success']);
    }

    return $this->response->setJSON(['status' => 'error']);
}

public function client()
    {
        // Check if admin is logged in
        if (!session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'client Admin Panel',
            'page_title' => 'client',
            'current_page' => 'client'
        ];
        
         $data['images']= $this->commonModel->getAllRecords('our_client' );
        return view('admin/client', $data);
    }

public function client_image_save()
{
    $db = \Config\Database::connect(); // ✅ FIX

    $files = $this->request->getFiles();

    if ($files && isset($files['dynamic_img'])) {
        $i=0;

        foreach ($files['dynamic_img'] as $file) {

            if ($file->isValid() && !$file->hasMoved()) {

                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/client/', $newName);

                // Insert into DB
                $db->table('our_client')->insert([
                    'img' => $newName,
                    'text1' => $this->request->getPost('text1')[$i]
                ]);
                $i++;
            }
        }
    }

    return redirect()->back()->with('success', 'Images uploaded successfully');
}



public function client_delete_image($id)
{
     $db = \Config\Database::connect(); // ✅ FIX
    $image = $db->table('our_client')->where('id', $id)->get()->getRow();

    if ($image) {

        if (file_exists('uploads/client/' . $image->img)) {
            unlink('uploads/client/' . $image->img);
        }

        $db->table('our_client')->where('id', $id)->delete();

        return $this->response->setJSON(['status' => 'success']);
    }

    return $this->response->setJSON(['status' => 'error']);
}


    
}
