<x-admin.layouts.app title="Tambah Berita/Pengumuman">
  <div class="max-w-4xl"><a href="{{ route('admin.posts.index') }}" class="font-label text-label-md text-[#0F2942]">← Kembali</a><h1 class="mt-3 font-headline text-headline-md text-[#0F2942]">Tambah Berita / Pengumuman</h1>
  <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="mt-6 bg-white rounded-xl border border-light-outline-variant/20 p-6">@include('admin.posts._form')</form></div>
</x-admin.layouts.app>