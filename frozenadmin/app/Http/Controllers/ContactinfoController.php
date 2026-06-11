<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ContactinfoController extends Controller
{
    public function viewContact(Request $request)
    {
        $search = $request->search;

        $contacts = DB::table('contact_infos')
            ->when($search, function ($query) use ($search) {
                $query->where('full_name', 'LIKE', "%$search%")
                      ->orWhere('email', 'LIKE', "%$search%")
                      ->orWhere('phone', 'LIKE', "%$search%")
                      ->orWhere('subject', 'LIKE', "%$search%")
                      ->orWhere('message', 'LIKE', "%$search%");
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('contact.view-contact', compact('contacts', 'search'));
    }

    public function singleContact($id)
    {
        $contact = DB::table('contact_infos')->where('id', $id)->first();

        if (!$contact) {
            return redirect()->back()->with('error', 'Contact not found');
        }

        return view('contact.single-contact', compact('contact'));
    }

    public function deleteContact($id)
    {
        DB::table('contact_infos')->where('id', $id)->delete();

        return redirect()->to('view-contact')->with('success', 'Contact deleted successfully');
    }

    
}
