<x-admin.layouts.app title="Edit Dosen & Peneliti">
  <div class="max-w-4xl"><a href="{{ route('admin.researchers.index') }}" class="font-label text-label-md text-[#0F2942]">← Kembali</a><h1 class="mt-3 font-headline text-headline-md text-[#0F2942]">Edit Dosen & Peneliti</h1>
  <form method="POST" action="{{ route('admin.researchers.update',$researcher) }}" enctype="multipart/form-data" class="mt-6 bg-white rounded-xl border border-light-outline-variant/20 p-6">@method('PUT')@include('admin.researchers._form')</form></div>
</x-admin.layouts.app>
