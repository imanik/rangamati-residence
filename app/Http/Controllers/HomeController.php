<?php

namespace App\Http\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Contact;
use App\Project;
use App\Notice;
use App\Message;
use App\User;
use App\District;

class HomeController extends Controller
{

    public function index()
    {
        return redirect()->route('home');
    }

    public function lang(Request $request)
    {
        \App::setLocale($request->lang);
        session(['lang' => \App::getLocale()]);
    }

    public function home()
    {
        $project_id = session()->get('project_id');
        $district_id = session()->get('district_id');

        if($project_id) {
            $notices = Notice::whereProjectId($project_id)->get();
            $message = Message::whereProjectId($project_id)->first();
            $district = District::find($district_id);
            $dc = isset($district->dc) ? $district->dc : null;


            if($message!=null){
                if (\App::isLocale('bn')) {
                    $message->content = $message->content_bangla;
                }
            }

            if ($notices->count() && \App::isLocale('bn')) {
                foreach ($notices as $notice) {
                    $notice->content = $notice->content_bangla;
                }
            }
            if($dc!=null){
                if (\App::isLocale('bn')) {
                    $dc->name = $dc->name_bangla;
                }
            }
            $params = [
                'notices' => $notices,
                'message' => $message,
                'dc'      => $dc,
            ];

            return view('home', $params)->withNav('home');

        }
        return redirect()->route('home');
    }

    public function contact() {
        $project_id = session()->get('project_id');
        if($project_id) {
            return view('contact')->withNav('contact');
        }
        return redirect()->route('contact');
    }

    public function contactStore(Request $request){
        $validator_data = [
            'name'  => 'required|max:255',
            'email'  => 'nullable|email|max:255',
            'phone'  => 'required|string|max:11',
            'subject'  => 'required|max:255',
            'message'  => 'required|max:1000',
        ];

        $validator = Validator::make($request->all(), $validator_data);
        if ($validator->fails()) {
            $this->errors = $validator->messages();
            return $this->validationError();
        }

        $contact = new Contact;
        $project_id = session()->get('project_id');
        $district_id = session()->get('district_id');

        $contact->project_id = $project_id;
        $contact->district_id = $district_id;
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->subject = $request->subject;
        $contact->message = $request->message;

        if ($contact->save()) {
            $this->success();
            $default = trans('form.contact_default');
            $this->message = trans('form.contact_message');
            $data['redirect_to'] = route('home');
            $this->setAlert($this->message);
            $this->setAlertCSSClass("success");
        }
        $this->data = isset($data) ? $data : [];
        return $this->output();
    }

    public function faq() {
        $project_id = session()->get('project_id');
        $district_id = session()->get('district_id');
        if($project_id) {
            return view('faq')->withNav('faq');
        }
        return redirect()->route('faq');
    }

    public function aboutService() {
        $project_id = session()->get('project_id');
        $district_id = session()->get('district_id');
        if($project_id) {
            return view('about-service')->withNav('about_service');
        }
        return redirect()->route('about_service');
    }



}
