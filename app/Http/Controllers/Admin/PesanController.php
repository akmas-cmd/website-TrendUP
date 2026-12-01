<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PesanController extends Controller
{
    public function index(): View
    {
        $messages = ContactMessage::latest()
            ->get()
            ->map(fn (ContactMessage $m) => [
                'id' => $m->id,
                'name' => $m->name,
                'email' => $m->email,
                'subject' => $m->subject,
                'message' => $m->message,
                'date' => $m->created_at?->toIso8601String() ?? '',
                'date_label' => $m->created_at?->format('d M Y, H:i') ?? '-',
            ])
            ->values();

        return view('admin.pesan', [
            'messagesData' => $messages,
        ]);
    }

    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();

        return response()->json(['message' => 'Pesan berhasil dihapus.']);
    }
}
