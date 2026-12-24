<x-admin.layouts.app title="Edit Program Studi">
  <div class="max-w-4xl"><a href="{{ route('admin.study-programs.index') }}" class="font-label text-label-md text-[#0F2942]">← Kembali</a><h1 class="mt-3 font-headline text-headline-md text-[#0F2942]">Edit Program Studi</h1>
  <form method="POST" action="{{ route('admin.study-programs.update',$program) }}" enctype="multipart/form-data" class="mt-6 bg-white rounded-xl border border-light-outline-variant/20 p-6">@method('PUT')@include('admin.study-programs._form')</form></div>
</x-admin.layouts.app>
