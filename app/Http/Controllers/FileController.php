<?php

namespace App\Http\Controllers;

use App\Models\StoredFile;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function upload(Request $request, TelegramService $tg)
    {
        $file = $request->file('file');

        $response = $tg->sendDocument(
            $file->getRealPath(),
            $file->getClientOriginalName()
        );
        $doc = $response['result']['document'];

        $stored = StoredFile::create([
            'original_name' => $doc['file_name'],
            'tg_file_id' => $doc['file_id'],
            'tg_message_id' => $response['result']['message_id'],
            'mime_type' => $doc['mime_type'] ?? null,
            'size' => $doc['file_size'],
        ]);

        return response()->json($stored);
    }

    public function index(Request $request)
    {
        return StoredFile::when(
            $request->search,
            fn ($q) => $q->where('original_name', 'like', "%{$request->search}%")
        )->latest()->get();
    }

    public function download(StoredFile $file, TelegramService $tg)
    {
        return response()->json([
            'url' => $tg->getFileLink($file->tg_file_id),
        ]);
    }
}
