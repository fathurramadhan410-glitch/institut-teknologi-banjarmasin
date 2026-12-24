<x-admin.layouts.app title="Tambah Halaman (Pages)">
  <div class="max-w-4xl"><a href="{{ route('admin.pages.index') }}" class="font-label text-label-md text-[#0F2942]">← Kembali</a><h1 class="mt-3 font-headline text-headline-md text-[#0F2942]">Tambah Halaman (Pages)</h1>
  <form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" class="mt-6 bg-white rounded-xl border border-light-outline-variant/20 p-6">@include('admin.pages._form')</form></div>
</x-admin.layouts.app>
