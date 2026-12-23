@php
$navItems = [
    ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard'],
    ['route' => 'admin.publications.index', 'pattern' => 'admin.publications.*', 'label' => 'Riset & Publikasi'],
    ['route' => 'admin.researchers.index', 'pattern' => 'admin.researchers.*', 'label' => 'Dosen & Peneliti'],
    ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Berita'],
];
if (auth()->user()?->role === 'admin') {
    $navItems = array_merge($navItems, [
        ['route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'label' => 'Fasilitas'],
        ['route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'label' => 'Hero Slide'],
        ['route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'label' => 'Testimoni'],
        ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Pengguna'],
        ['route' => 'admin.faculties.index', 'pattern' => 'admin.faculties.*', 'label' => 'Fakultas'],
        ['route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'label' => 'Prodi'],
        ['route' => 'admin.pages.index', 'pattern' => 'admin.pages.*', 'label' => 'Halaman'],
        ['route' => 'admin.site-links.index', 'pattern' => 'admin.site-links.*', 'label' => 'Tautan Situs'],
    ]);
}
@endphp
@foreach ($navItems as $item)
    <a href="{{ route($item['route']) }}" class="px-3 py-1.5 rounded-lg font-label text-label-md whitespace-nowrap {{ request()->routeIs($item['pattern']) ? 'bg-white/15 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">{{ $item['label'] }}</a>
@endforeach