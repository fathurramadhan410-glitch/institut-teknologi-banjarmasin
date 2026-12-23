<x-admin.layouts.app title="Edit Tautan Situs">
  <div class="max-w-4xl"><a href="{{ route('admin.site-links.index') }}" class="font-label text-label-md text-[#0F2942]">← Kembali</a><h1 class="mt-3 font-headline text-headline-md text-[#0F2942]">Edit Tautan Situs</h1>
  <form method="POST" action="{{ route('admin.site-links.update',$link) }}" class="mt-6 bg-white rounded-xl border border-light-outline-variant/20 p-6">@method('PUT')@include('admin.site-links._form')</form></div>
</x-admin.layouts.app>
