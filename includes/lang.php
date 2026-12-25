<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$lang = $_SESSION['lang'] ?? 'en';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en','id'])) {
    $_SESSION['lang'] = $_GET['lang'];
    $lang = $_GET['lang'];
}

$T = [
    'en' => [
        'nav_packages'   => 'Packages',
        'nav_gallery'    => 'Gallery',
        'nav_articles'   => 'Articles',
        'nav_stories'    => 'Stories',
        'nav_reviews'    => 'Reviews',
        'nav_tripod'     => 'Tripod & Google',
        'nav_contact'    => 'Contact',
        'nav_book'       => 'Book Now',
        'hero_badge'     => 'NATURE • CULTURE • ADVENTURE',
        'hero_title'     => 'Travel the world and discover yourself',
        'hero_cta'       => 'Explore Trips',
        'cat_1'          => 'Adventure Getaways',
        'cat_2'          => 'Beach Escapes',
        'cat_3'          => 'Local Stories',
        'trending_a'     => 'Trending',
        'trending_b'     => 'deals',
        'trending_desc'  => 'Handpicked tours you\'ll love. Limited-time offers, unforgettable landscapes.',
        'featured'       => 'Featured',
        'popular'        => 'Popular Tour Packages',
        'popular_desc'   => 'Curated experiences with local guides, small groups, and authentic encounters.',
        'book_this'      => 'Book This Trip',
        'view_all'       => 'View All Packages',
        'gallery_title'  => 'Photo Gallery',
        'gallery_desc'   => 'Real moments captured by our travelers and local guides.',
        'view_gallery'   => 'View Full Gallery',
        'reviews_title'  => 'What Travelers Say',
        'reviews_desc'   => 'Honest ratings from visitors around the world.',
        'guides_title'   => 'Meet Our Local Guides',
        'guides_desc'    => 'Friendly local experts who make every trip safe, fun, and meaningful.',
        'why_title'      => 'Travel that feels personal',
        'why_desc'       => 'We keep groups small, work with local communities, and design every trip around real connection — not just sightseeing.',
        'footer_tag'     => 'Authentic nature escapes for local and international travelers.',
        'footer_explore' => 'Explore',
        'footer_contact' => 'Contact',
        'send_message'   => 'Send a message',
    ],
    'id' => [
        'nav_packages'   => 'Paket',
        'nav_gallery'    => 'Galeri',
        'nav_articles'   => 'Artikel',
        'nav_stories'    => 'Cerita',
        'nav_reviews'    => 'Ulasan',
        'nav_tripod'     => 'Tripod & Google',
        'nav_contact'    => 'Kontak',
        'nav_book'       => 'Pesan Sekarang',
        'hero_badge'     => 'ALAM • BUDAYA • PETUALANGAN',
        'hero_title'     => 'Jelajahi dunia dan temukan dirimu',
        'hero_cta'       => 'Lihat Perjalanan',
        'cat_1'          => 'Petualangan Alam',
        'cat_2'          => 'Pantai & Pulau',
        'cat_3'          => 'Cerita Lokal',
        'trending_a'     => 'Paket',
        'trending_b'     => 'unggulan',
        'trending_desc'  => 'Pilihan perjalanan terbaik. Penawaran terbatas, pemandangan tak terlupakan.',
        'featured'       => 'Unggulan',
        'popular'        => 'Paket Wisata Populer',
        'popular_desc'   => 'Pengalaman pilihan dengan pemandu lokal, grup kecil, dan interaksi autentik.',
        'book_this'      => 'Pesan Paket Ini',
        'view_all'       => 'Lihat Semua Paket',
        'gallery_title'  => 'Galeri Foto',
        'gallery_desc'   => 'Momen nyata yang diabadikan wisatawan dan pemandu lokal.',
        'view_gallery'   => 'Lihat Galeri Lengkap',
        'reviews_title'  => 'Kata Wisatawan',
        'reviews_desc'   => 'Penilaian jujur dari pengunjung dari berbagai negara.',
        'guides_title'   => 'Kenali Pemandu Lokal Kami',
        'guides_desc'    => 'Pemandu lokal ramah yang membuat setiap perjalanan aman, seru, dan bermakna.',
        'why_title'      => 'Perjalanan yang terasa personal',
        'why_desc'       => 'Kami menjaga grup tetap kecil, bekerja dengan komunitas lokal, dan merancang setiap perjalanan untuk koneksi nyata — bukan sekadar sightseeing.',
        'footer_tag'     => 'Wisata alam autentik untuk wisatawan lokal dan mancanegara.',
        'footer_explore' => 'Jelajahi',
        'footer_contact' => 'Kontak',
        'send_message'   => 'Kirim pesan',
    ],
];

function t(string $key): string {
    global $T, $lang;
    return $T[$lang][$key] ?? $T['en'][$key] ?? $key;
}