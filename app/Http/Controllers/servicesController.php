<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class servicesController extends Controller
{
    public function index()
    {
        $data['title'] = 'Service';

        return view('service', $data);
    }

    public function processCompany()
    {
        $title = 'Process';

        return view('process', compact('title'));
    }


    public function career_counselling()
    {
        $data['title'] = 'Career-counselling';

        return view('career-counselling', $data);
    }

    public function admission_guidance()
    {
        $data['title'] = 'Admission-guidance';

        return view('admission-guidance', $data);
    }

    public function admission_counselling_services()
    {
        $data['title'] = 'Admission-counselling-services';

        return view('admission-counselling-services', $data);
    }

    public function what_to_do()
    {
        $data['title'] = 'What-should-you-do';

        return view('What-to-do', $data);
    }

    public function admission_onspot()
    {
        $data['title'] = 'Admission-onspot';

        return view('admission-onspot', $data);
    }

    public function student_creditcard()
    {
        $data['title'] = 'Student-creditcard';

        return view('student-creditcard', $data);
    }
}
