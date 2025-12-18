<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil atau buat user admin
        $user = User::where('email', 'admin@bookshelf.app')->first();

        if (!$user) {
            $user = User::create([
                'name' => 'Admin Bookshelf',
                'email' => 'admin@bookshelf.app',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        // Data kategori
        $categories = [
            [
                'name' => 'Fiction',
                'slug' => 'fiction',
                'color' => '#3b82f6',
                'description' => 'Fictional books and novels',
                'user_id' => $user->id,
            ],
            [
                'name' => 'Non-Fiction',
                'slug' => 'non-fiction',
                'color' => '#10b981',
                'description' => 'Non-fiction and educational books',
                'user_id' => $user->id,
            ],
            [
                'name' => 'Science',
                'slug' => 'science',
                'color' => '#8b5cf6',
                'description' => 'Science and research books',
                'user_id' => $user->id,
            ],
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'color' => '#f59e0b',
                'description' => 'Technology and programming books',
                'user_id' => $user->id,
            ],
            [
                'name' => 'Biography',
                'slug' => 'biography',
                'color' => '#ef4444',
                'description' => 'Biographies and autobiographies',
                'user_id' => $user->id,
            ],
        ];

        // Buat kategori jika belum ada
        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        $createdCategories = Category::all();

        // Data buku sample
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'published_year' => 1925,
                'isbn' => '9780743273565',
                'description' => 'A classic novel of the Jazz Age',
                'total_pages' => 180,
                'status' => 'completed',
                'rating' => 5,
                'started_reading_at' => '2024-01-15',
                'finished_reading_at' => '2024-01-20',
                'category_id' => $createdCategories[0]->id,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'published_year' => 2018,
                'isbn' => '9780735211292',
                'description' => 'An Easy & Proven Way to Build Good Habits & Break Bad Ones',
                'total_pages' => 320,
                'status' => 'reading',
                'rating' => 4,
                'started_reading_at' => '2024-03-01',
                'finished_reading_at' => null,
                'category_id' => $createdCategories[1]->id,
                'user_id' => $user->id,
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas & Andrew Hunt',
                'published_year' => 2019,
                'isbn' => '9780135957059',
                'description' => 'Your Journey to Mastery',
                'total_pages' => 352,
                'status' => 'want_to_read',
                'rating' => null,
                'started_reading_at' => null,
                'finished_reading_at' => null,
                'category_id' => $createdCategories[3]->id,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'published_year' => 2014,
                'isbn' => '9780062316097',
                'description' => 'A groundbreaking narrative of humanity\'s creation and evolution',
                'total_pages' => 443,
                'status' => 'completed',
                'rating' => 5,
                'started_reading_at' => '2024-02-10',
                'finished_reading_at' => '2024-02-25',
                'category_id' => $createdCategories[2]->id,
                'user_id' => $user->id,
            ],
            [
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'published_year' => 2011,
                'isbn' => '9781451648539',
                'description' => 'The exclusive biography of Steve Jobs',
                'total_pages' => 656,
                'status' => 'want_to_read',
                'rating' => null,
                'started_reading_at' => null,
                'finished_reading_at' => null,
                'category_id' => $createdCategories[4]->id,
                'user_id' => $user->id,
            ],
        ];

        // Buat buku jika belum ada
        foreach ($books as $bookData) {
            Book::firstOrCreate(
                ['title' => $bookData['title'], 'author' => $bookData['author']],
                $bookData
            );
        }

        $currentYear = now()->year;
\App\Models\ReadingGoal::firstOrCreate(
    ['user_id' => $user->id, 'year' => $currentYear],
    ['target_books' => 12]
);

        // Update progress
        $goal = \App\Models\ReadingGoal::where('user_id', $user->id)
            ->where('year', $currentYear)
            ->first();
        if ($goal) {
            $goal->updateProgress();
        }

        $this->command->info('Successfully seeded categories and books!');
        $this->command->info('Total Categories: ' . Category::count());
        $this->command->info('Total Books: ' . Book::count());
    }
}
