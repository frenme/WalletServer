<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function getIndexView(){
        return view('main');
    }

    public function getAboutView(){
        return view('about');
    }

    public function getContactsView(){
        return view('contacts');
    }

    public function getDocsView(){
        return view('docs');
    }

    public function getEarnView(){
        return view('earn');
    }

    public function getJobsView(){
        return view('jobs');
    }

    public function getBlogView(){
        return view('blog');
    }

    public function getEnterpriseView(){
        return view('enterprise');
    }

    public function getMainPartnersView(){
        return view('partners');
    }

    public function getAdvertisersView(){
        return view('advertisers');
    }

    public function getFeaturesView(){
        return view('features');
    }

    public function getFaqView(){
        return view('faq');
    }
}
