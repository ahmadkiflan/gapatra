<?php

namespace App\Http\Controllers;

use App\Models\BoardMember;
use App\Models\Document;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'programs' => Program::active()->get(),
            'posts' => Post::published()->limit(3)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.tentang');
    }

    public function programs()
    {
        return view('pages.program', ['programs' => Program::active()->get()]);
    }

    public function structure()
    {
        return view('pages.struktur', [
            'members' => BoardMember::active()->get()->groupBy('level'),
        ]);
    }

    public function news()
    {
        return view('pages.berita', ['posts' => Post::published()->paginate(9)]);
    }

    public function newsShow(string $slug)
    {
        return view('pages.berita-detail', ['post' => Post::published()->where('slug', $slug)->firstOrFail()]);
    }

    public function documents()
    {
        return view('pages.dokumen', [
            'documents' => Document::where('is_public', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function download(Document $document): StreamedResponse
    {
        abort_unless($document->is_public && Storage::disk('public')->exists($document->file_path), 404);

        return Storage::disk('public')->download($document->file_path);
    }

    public function join()
    {
        return view('pages.daftar');
    }

    public function contact()
    {
        return view('pages.kontak');
    }
}
