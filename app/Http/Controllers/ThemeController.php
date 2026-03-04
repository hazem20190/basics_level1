<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function about()
    {
        return view('themes.about');
    }
    public function services()
    {
        return view('themes.services');
    }
    public function contact()
    {
        // $data = Contact::get();
        // $data = Contact::find(1);
        // $data = contact::get()->where('id', '=', '2');
        // $data = contact::get()->where('status', '=', '0')->first();
        // dd($data);

        // $contact = new Contact();
        // $contact->fname = 'aylin';
        // $contact->lname = 'hazem';
        // $contact->email = 'aylin@gmail.com';
        // $contact->message = 'hello';
        // $contact->save();

        // Contact::create([
        //     'fname' => 'karem',
        //     'lname' => 'hazem',
        //     'email' => 'karem@gmail.com',
        //     'message' => 'nice website'
        // ]);

        // $row = contact::find(1);
        // $row = Contact::where('id','=',1);
        // $row->status = '1';
        // $row->save();

        // contact::find(1)->update([
        //     'status' => '0'
        // ]);
        // $row = contact::find(1);
        // $row->update([
        //     'status' => '1'
        // ]);
        // dd($contact);

        $cats = Category::all();
        return view('themes.contact', compact('cats'));
    }
    public function store(StoreContactRequest $request)
    {
        $validatedata = $request->validated();
        // dd($validatedata);
        contact::create($validatedata);
        return redirect()->route('themes.contact')
            ->with('success_contact', 'The Comment Added Successfully');
    }
    public function showContacts()
    {
        $data = Contact::paginate(3);
        return view('themes.show-contact', compact('data'));
    }
}
