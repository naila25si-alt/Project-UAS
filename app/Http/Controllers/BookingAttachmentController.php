<?php

namespace App\Http\Controllers;

use App\Models\BookingAttachment;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingAttachmentController extends Controller
{
    public function download(BookingAttachment $attachment): StreamedResponse
    {
        abort_unless(
            auth()->user()->role === 'admin'
                || $attachment->booking()->where('customer_email', auth()->user()->email)->exists(),
            403
        );

        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
