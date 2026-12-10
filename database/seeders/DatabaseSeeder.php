<?php

namespace Database\Seeders;

use App\Models\Comic;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Harian', 1, 1200], ['Mingguan', 7, 8000], ['Bulanan', 30, 36000], ['Tahunan', 365, 360000]] as [$n, $d, $p]) {
            Plan::updateOrCreate(['name' => $n], ['duration_days' => $d, 'price' => $p, 'is_active' => true]);
        }

        $admin = new User();
        $admin->forceFill([
            'name' => 'Administrator', 'email' => 'admin@komikkita.test',
            'password' => Hash::make('password'), 'role' => 'free', 'is_admin' => true,
        ]);
        User::where('email', $admin->email)->exists() || $admin->save();

        $demo = [['Petualangan Naga Biru', 'manga', 'ongoing', 8.5], ['Menara Seribu Lantai', 'manhwa', 'ongoing', 8.9], ['Pendekar Awan Putih', 'manhua', 'completed', 8.2],
            ['Ksatria Bayangan', 'manhwa', 'ongoing', 8.7], ['Galeri Alam Liar', 'manhwa', 'ongoing', 8.4], ['Penyihir Terakhir', 'manga', 'completed', 8.0]];
        foreach ($demo as $i => [$title, $type, $status, $rating]) {
            $comic = Comic::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($title)], [
                'title' => $title, 'type' => $type, 'status' => $status, 'rating' => $rating,
                'synopsis' => 'Komik contoh untuk demonstrasi KomikKita.',
                'cover_path' => 'https://placehold.co/300x420/1b2a49/ffffff?text=' . urlencode($title),
            ]);
            if ($comic->views()->count() === 0) {
                foreach (range(1, 3 + ($i * 7) % 11) as $_) {
                    $comic->views()->create(['viewed_at' => now()->subHours(random_int(1, 24 * 20))]);
                }
            }
            if ($comic->chapters()->count() === 0) {
                foreach ([1, 2] as $n) {
                    $ch = $comic->chapters()->create(['number' => $n, 'title' => "Chapter $n", 'published_at' => $n === 2 ? now()->subHours(random_int(2, 30)) : now()->subDays(random_int(4, 12))]);
                    foreach (range(1, 3) as $pg) {
                        $ch->pages()->create(['page_number' => $pg, 'image_path' => "https://placehold.co/800x1100/222/eee?text=" . urlencode("$title%0AChapter $n - Hal $pg")]);
                    }
                }
            }
        }
    }
}
