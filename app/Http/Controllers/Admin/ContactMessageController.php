<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    // Menampilkan seluruh pesan dari pengunjung
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(10);

        return view('admin.contact.index', compact('messages'));
    }

    // Menghapus pesan
    public function destroy($id)
    {
        $message = ContactMessage::findOrFail($id);

        $message->delete();

        return redirect()->route('admin.contact.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}