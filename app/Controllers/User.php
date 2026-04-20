<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class User extends BaseController
{
    protected $commonModel;

    public function __construct()
    {
        $this->commonModel = new CommonModel();
    }

    public function index()
    {
        // Load data for all home sections
        $data['title'] = 'IBH Marketing Predictable Customers';
        $data['page_title'] = 'Home - IBH Marketing Agency';
        $data['current_page'] = 'home';
        
        // Load all home section data
        $data['home1'] = $this->commonModel->getRecordByTable('home1');
        $data['home2'] = $this->commonModel->getRecordByTable('home2');
        $data['home3'] = $this->commonModel->getRecordByTable('home3');
        $data['home4'] = $this->commonModel->getRecordByTable('home4');
        $data['home5'] = $this->commonModel->getRecordByTable('home5');
        $data['home6'] = $this->commonModel->getRecordByTable('home6');
        $data['home7'] = $this->commonModel->getRecordByTable('home7');
        $data['home8'] = $this->commonModel->getRecordByTable('home8');
        $data['home9'] = $this->commonModel->getRecordByTable('home9');
        $data['home10'] = $this->commonModel->getRecordByTable('home10');

        return view('user/index', $data);
    }

    public function about()
    {
        $data['title'] = 'About Us - IBH Marketing Agency';
        $data['page_title'] = 'About - IBH Marketing Agency';
        $data['current_page'] = 'about';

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
        
        return view('user/about', $data);
    }

    public function service()
    {
        $data['title'] = 'Our Services - IBH Marketing Agency';
        $data['page_title'] = 'Services - IBH Marketing Agency';
        $data['current_page'] = 'service';
        
        // Load service section data
        $data['service1'] = $this->commonModel->getRecordByTable('service1');
        $data['service2'] = $this->commonModel->getRecordByTable('service2');
        $data['service3'] = $this->commonModel->getRecordByTable('service3');
        $data['service4'] = $this->commonModel->getRecordByTable('service4');
        $data['service5'] = $this->commonModel->getRecordByTable('service5');
        $data['service6'] = $this->commonModel->getRecordByTable('service6');
        
        return view('user/service', $data);
    }

    public function contact()
    {
        $data['title'] = 'Contact Us - IBH Marketing Agency';
        $data['page_title'] = 'Contact - IBH Marketing Agency';
        $data['current_page'] = 'contact';

            $data['contact1'] = $this->commonModel->getRecordByTable('contact1' );
         $data['contact2'] = $this->commonModel->getRecordByTable('contact2' );
         $data['contact3'] = $this->commonModel->getRecordByTable('contact3' );
         $data['contact4'] = $this->commonModel->getRecordByTable('contact4' );
         $data['contact5'] = $this->commonModel->getRecordByTable('contact5' );
         $data['contact6'] = $this->commonModel->getRecordByTable('contact6' );
         
        
        return view('user/contact', $data);
    }

    public function booking()
    {
        $data['title'] = 'Book Strategy Call - IBH Marketing Agency';
        $data['page_title'] = 'Booking - IBH Marketing Agency';
        $data['current_page'] = 'booking';
        
        return view('user/booking', $data);
    }

    public function privacyPolicy()
    {
        $data['title'] = 'Privacy Policy - IBH Marketing Agency';
        $data['page_title'] = 'Privacy Policy - IBH Marketing Agency';
        $data['current_page'] = 'privacy-policy';

        $data['privacy_policy1'] = $this->commonModel->getRecordByTable('privacy_policy1');
        $data['privacy_policy2'] = $this->commonModel->getRecordByTable('privacy_policy2');
        
        return view('user/privacy-policy', $data);
    }

    public function termsCondition()
    {
        $data['title'] = 'Terms & Conditions - IBH Marketing Agency';
        $data['page_title'] = 'Terms & Conditions - IBH Marketing Agency';
        $data['current_page'] = 'terms-condition';
        
        $data['terms_condition1'] = $this->commonModel->getRecordByTable('terms_condition1');
        $data['terms_condition2'] = $this->commonModel->getRecordByTable('terms_condition2');
        
        return view('user/terms-condition', $data);
    }

     public function portfolio()
    {
        $data['title'] = 'Portfolio - IBH Marketing Agency';
        $data['page_title'] = 'Portfolio - IBH Marketing Agency';
        $data['current_page'] = 'portfolio';
        
        $data['portfolio1'] = $this->commonModel->getRecordByTable('portfolio1');
        $data['portfolio2'] = $this->commonModel->getRecordByTable('portfolio2');

        $data['images']= $this->commonModel->getAllRecords('portfolio2' );

        
        return view('user/portfolio', $data);
    }
}
