<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class FootercontactController extends Controller
{
    public function viewfooterContact(Request $request)
    {
        $search = $request->search;

        $contacts = DB::table('contact_footer')
            ->when($search, function ($query) use ($search) {
                $query->where('full_name', 'LIKE', "%$search%")
                      ->orWhere('phone', 'LIKE', "%$search%")
                      ->orWhere('message', 'LIKE', "%$search%");
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('contact.footercontact', compact('contacts', 'search'));
    }

    public function singlefooterContact($id)
    {
        $contact = DB::table('contact_footer')->where('id', $id)->first();

        if (!$contact) {
            return redirect()->back()->with('error', 'Contact not found');
        }

        return view('contact.singlefootercontact', compact('contact'));
    }

    public function deletefooterContact($id)
    {
        DB::table('contact_footer')->where('id', $id)->delete();

        return redirect()->to('view-footercontact')->with('success', 'Contact deleted successfully');
    }

    
}
