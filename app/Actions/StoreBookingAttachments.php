<?php

namespace App\Actions;

use App\Models\Booking;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class StoreBookingAttachments
{
    /**
     * @param  list<UploadedFile>  $attachments
     */
    public function store(Booking $booking, array $attachments): void
    {
        $storedPaths = [];

        try {
            foreach ($attachments as $attachment) {
                $path = $attachment->store('booking-attachments', 'local');

                if (! is_string($path)) {
                    throw new RuntimeException('Lampiran booking gagal disimpan.');
                }

                $storedPaths[] = $path;

                $booking->attachments()->create([
                    'path' => $path,
                    'original_name' => $attachment->getClientOriginalName(),
                    'mime_type' => $attachment->getMimeType(),
                    'size' => $attachment->getSize(),
                ]);
            }
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);

            throw $exception;
        }
    }
}
