@extends('layouts.app')

@section('title', 'Bookshelf - Temukan Inspirasi Bacaan Anda')

@section('content')
<section class="relative gradient-bg text-white py-24 md:py-32 overflow-hidden">
    <div class="absolute inset-0 bg-grid-white/10 [mask-image:linear-gradient(to_bottom,white_5%,transparent_90%)]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="text-5xl md:text-7xl font-extrabold font-serif mb-6 text-shadow-lg animate-fade-in-down">
            Setiap Buku adalah Dunia Baru
        </h1>
        <p class="text-xl text-indigo-200 max-w-3xl mx-auto mb-10 fade-in" style="animation-delay: 0.3s;">
            Jelajahi koleksi buku pilihan, lacak progres membaca Anda, dan temukan petualangan literasi berikutnya.
        </p>
        <div class="flex justify-center space-x-4 fade-in" style="animation-delay: 0.6s;">
            <a href="#buku" class="bg-white text-indigo-600 px-8 py-4 rounded-lg font-bold hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl hover:translate-y-[-2px] text-lg">
                <i class="fa-solid fa-books mr-2"></i>Jelajahi Koleksi
            </a>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @php
                $statsData = [
                    ['icon' => 'fa-solid fa-book-bookmark', 'value' => $stats['total_books'], 'label' => 'Total Buku', 'color' => 'text-indigo-500'],
                    ['icon' => 'fa-solid fa-layer-group', 'value' => $stats['total_categories'], 'label' => 'Kategori', 'color' => 'text-sky-500'],
                    ['icon' => 'fa-solid fa-file-lines', 'value' => number_format($stats['total_pages']), 'label' => 'Total Halaman', 'color' => 'text-emerald-500'],
                    ['icon' => 'fa-solid fa-sparkles', 'value' => $stats['recent_books']->count(), 'label' => 'Baru Ditambahkan', 'color' => 'text-amber-500']
                ];
            @endphp
            @foreach($statsData as $index => $stat)
            <div class="bg-white p-6 rounded-xl shadow-sm text-center fade-in" style="animation-delay: {{ $index * 0.1 }}s;">
                <i class="{{ $stat['icon'] }} {{ $stat['color'] }} text-4xl mb-4"></i>
                <div class="text-4xl font-bold text-slate-800">{{ $stat['value'] }}</div>
                <div class="text-slate-500 font-medium mt-1">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="buku" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-5xl font-bold font-serif text-slate-900 mb-4">Koleksi Pilihan</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Buku-buku yang telah selesai dibaca, dikurasi untuk memberikan Anda inspirasi bacaan terbaik.
            </p>
        </div>

        <div class="mb-10 fade-in">
            <div class="flex flex-col md:flex-row gap-4 justify-between items-center">
                <div class="relative w-full md:w-72">
                    <input type="text" id="bookSearch" placeholder="Cari judul atau penulis..." class="w-full pl-12 pr-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                </div>

                <div class="flex flex-wrap justify-center gap-2">
                    <button class="category-filter active bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-semibold transition" data-category="all">Semua</button>
                    @foreach($categories as $category)
                    <button class="category-filter bg-slate-100 text-slate-700 px-4 py-2 rounded-full text-sm font-semibold hover:bg-slate-200 transition" data-category="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div id="booksGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($books as $book)
            <div class="book-card bg-white rounded-xl shadow-md overflow-hidden group" data-title="{{ $book->title }}" data-author="{{ $book->author }}" data-category="{{ $book->category_id ?? 'uncategorized' }}">
                <div class="h-56 relative overflow-hidden">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                    @else
                        <div class="h-full w-full bg-slate-200 flex items-center justify-center">
                            <i class="fa-solid fa-book-blank text-5xl text-slate-400"></i>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <a href="{{ route('books.show', $book) }}" class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="bg-white text-slate-900 px-6 py-3 rounded-lg font-bold">Lihat Detail</span>
                    </a>
                </div>
                <div class="p-5">
                    @if($book->category)
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: {{ $book->category->color }}">{{ $book->category->name }}</span>
                    @endif
                    <h3 class="book-title font-bold text-xl text-slate-900 mt-1 mb-2 line-clamp-2">{{ $book->title }}</h3>
                    <p class="book-author text-slate-600 mb-4">oleh {{ $book->author }}</p>
                    @if($book->rating)
                    <div class="flex items-center">
                        <div class="text-yellow-500">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star{{ $i <= floor($book->rating) ? '' : ($i - 0.5 == $book->rating ? '-half-stroke' : ' text-slate-300') }}"></i>
                            @endfor
                        </div>
                        <span class="text-slate-500 text-sm ml-2">{{ $book->rating }}/5</span>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div id="noResults" class="col-span-full text-center py-16">
                <i class="fa-solid fa-empty-set text-6xl text-slate-300 mb-6"></i>
                <h3 class="text-2xl font-semibold text-slate-600 mb-2">Buku Tidak Ditemukan</h3>
                <p class="text-slate-500">Coba kata kunci atau filter kategori yang lain.</p>
            </div>
            @endforelse
        </div>

        @if($books->hasPages())
        <div class="flex justify-center mt-12 fade-in">
            {{ $books->links() }}
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('bookSearch');
    const categoryFilters = document.querySelectorAll('.category-filter');
    const booksGrid = document.getElementById('booksGrid');
    const allBookCards = Array.from(booksGrid.querySelectorAll('.book-card'));
    const noResultsMessage = document.getElementById('noResults');

    function filterBooks() {
        const searchTerm = searchInput.value.toLowerCase();
        const activeCategory = document.querySelector('.category-filter.active').dataset.category;
        let visibleBooks = 0;

        allBookCards.forEach(card => {
            const title = card.dataset.title.toLowerCase();
            const author = card.dataset.author.toLowerCase();
            const category = card.dataset.category;

            const matchesSearch = title.includes(searchTerm) || author.includes(searchTerm);
            const matchesCategory = activeCategory === 'all' || category === activeCategory;

            if (matchesSearch && matchesCategory) {
                card.style.display = 'block';
                visibleBooks++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResultsMessage) {
            noResultsMessage.style.display = visibleBooks === 0 ? 'block' : 'none';
        }
    }

    searchInput.addEventListener('input', filterBooks);

    categoryFilters.forEach(filter => {
        filter.addEventListener('click', function() {
            categoryFilters.forEach(f => {
                f.classList.remove('active', 'bg-indigo-100', 'text-indigo-800');
                f.classList.add('bg-slate-100', 'text-slate-700');
            });
            this.classList.add('active', 'bg-indigo-100', 'text-indigo-800');
            this.classList.remove('bg-slate-100', 'text-slate-700');
            filterBooks();
        });
    });
});
</script>
@endpush
