{{-- File: resources/views/books/show.blade.php --}}
@extends('layouts.app')

@section('title', $book->title . ' - Bookshelf Apps')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <nav class="mb-8 fade-in">
        <ol class="flex items-center space-x-2 text-sm text-slate-500">
            <li><a href="{{ route('home') }}" class="hover:text-indigo-600">Beranda</a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li><a href="{{ route('home') }}#buku" class="hover:text-indigo-600">Buku</a></li>
            <li><i class="fa-solid fa-chevron-right text-xs"></i></li>
            <li class="font-semibold text-slate-700">{{ Str::limit($book->title, 40) }}</li>
        </ol>
    </nav>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden fade-in" style="animation-delay: 0.2s;">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
            <div class="md:col-span-2 p-8">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-auto object-cover rounded-lg shadow-2xl transition duration-300 hover:scale-105 hover:shadow-indigo-200">
                @else
                    <div class="aspect-3/4 bg-slate-100 rounded-lg flex flex-col items-center justify-center text-slate-400">
                        <i class="fa-solid fa-book-blank text-8xl mb-4 opacity-50"></i>
                        <p class="font-medium">Sampul tidak tersedia</p>
                    </div>
                @endif
            </div>

            <div class="md:col-span-3 p-8">
                @if($book->category)
                <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full text-white mb-4" style="background-color: {{ $book->category->color }}">{{ $book->category->name }}</span>
                @endif

                <h1 class="text-4xl lg:text-5xl font-bold font-serif text-slate-900 mb-2 leading-tight">{{ $book->title }}</h1>
                <p class="text-2xl text-slate-500 mb-6">oleh {{ $book->author }}</p>

                <div class="flex flex-wrap items-center gap-4 mb-8">
                    @if($book->rating)
                    <div class="flex items-center space-x-2">
                        <div class="text-yellow-500 text-xl">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star{{ $i <= floor($book->rating) ? '' : ($i - 0.5 == $book->rating ? '-half-stroke' : ' text-slate-300') }}"></i>
                            @endfor
                        </div>
                        <span class="font-semibold text-slate-700">{{ $book->rating }}/5.0</span>
                    </div>
                    @endif

                    @php
                        $statusInfo = [
                            'want_to_read' => ['label' => 'Ingin Dibaca', 'color' => 'bg-slate-100 text-slate-800', 'icon' => 'fa-solid fa-bookmark'],
                            'reading' => ['label' => 'Sedang Dibaca', 'color' => 'bg-blue-100 text-blue-800', 'icon' => 'fa-solid fa-book-open-reader'],
                            'completed' => ['label' => 'Selesai Dibaca', 'color' => 'bg-green-100 text-green-800', 'icon' => 'fa-solid fa-circle-check']
                        ];
                    @endphp
                    <span class="flex items-center px-3 py-1.5 text-sm font-semibold rounded-full {{ $statusInfo[$book->status]['color'] }}">
                        <i class="{{ $statusInfo[$book->status]['icon'] }} mr-2"></i>
                        {{ $statusInfo[$book->status]['label'] }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-slate-50 rounded-lg p-4">
                        <div class="text-sm font-medium text-slate-500">Tahun Terbit</div>
                        <div class="text-lg font-semibold text-slate-900">{{ $book->published_year ?? 'N/A' }}</div>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <div class="text-sm font-medium text-slate-500">Halaman</div>
                        <div class="text-lg font-semibold text-slate-900">{{ $book->total_pages ?? 'N/A' }}</div>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4 col-span-2">
                        <div class="text-sm font-medium text-slate-500">ISBN</div>
                        <div class="text-lg font-semibold text-slate-900 font-mono">{{ $book->isbn ?? 'N/A' }}</div>
                    </div>
                </div>

                @if($book->description)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-slate-900 mb-3 border-b pb-2">Tentang Buku Ini</h3>
                    <div class="prose max-w-none text-slate-700 leading-relaxed">
                        {{ $book->description }}
                    </div>
                </div>
                @endif

                <div class="flex space-x-4 pt-4 border-t">
                    <a href="{{ route('home') }}" class="flex items-center px-6 py-3 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition font-medium">
                        <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <a href="/admin/books/{{ $book->id }}/edit" class="flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow-md hover:shadow-lg hover:-translate-y-0.5 font-medium">
                        <i class="fa-solid fa-pen-to-square mr-2"></i>Edit Buku
                    </a>
                </div>
            </div>
        </div>
    </div>

    @php
        $relatedBooks = \App\Models\Book::where('category_id', $book->category_id)
                                        ->where('id', '!=', $book->id)
                                        ->inRandomOrder()
                                        ->limit(4)
                                        ->get();
    @endphp
    @if($relatedBooks->count() > 0)
    <div class="mt-20 fade-in">
        <h2 class="text-4xl font-bold font-serif text-slate-900 mb-8 text-center">Anda Mungkin Juga Suka</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($relatedBooks as $relatedBook)
            <div class="book-card bg-white rounded-xl shadow-md overflow-hidden group" data-title="{{ $relatedBook->title }}" data-author="{{ $relatedBook->author }}">
                <div class="h-56 relative overflow-hidden">
                    <img src="{{ $relatedBook->cover_image ? asset('storage/' . $relatedBook->cover_image) : 'https://via.placeholder.com/300x400' }}" alt="{{ $relatedBook->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-linear-to-t from-black/50 to-transparent"></div>
                    <a href="{{ route('books.show', $relatedBook) }}" class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="bg-white text-slate-900 px-6 py-3 rounded-lg font-bold">Lihat Detail</span>
                    </a>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2 line-clamp-2">{{ $relatedBook->title }}</h3>
                    <p class="text-slate-600 text-sm">oleh {{ $relatedBook->author }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
