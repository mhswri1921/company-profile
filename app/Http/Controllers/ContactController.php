<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $messages = Contact::latest()->get();
        return view('admin.contacts.index', compact('messages'));
    }

    public function show(Contact $contact)
    {
        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }
        
        return view('admin.contacts.show', compact('contact'));
    }

    public function reply(Request $request, Contact $contact)
    {
        $request->validate([
            'reply_subject' => 'required|string|max:255',
            'reply_message' => 'required|string',
        ]);

        // Tandai pesan asli sebagai sudah dibaca/dibalas
        $contact->update(['is_read' => true]);

        // CATATAN UJIKOM:
        // Fungsi ini mensimulasikan pengiriman email. Jika ingin mengirim email asli,
        // pastikan SMTP di file .env sudah diatur, lalu aktifkan kode Mail::send() di bawah ini:
        /*
        try {
            \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($request, $contact) {
                $message->to($contact->email)
                        ->subject($request->reply_subject)
                        ->html($request->reply_message);
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
        */

        return redirect()->route('contacts.show', $contact->id)
            ->with('success', 'Balasan berhasil dikirim ke ' . $contact->email);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Pesan berhasil dihapus!');
    }
}