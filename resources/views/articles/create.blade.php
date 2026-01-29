<!-- resources/views/articles/create.blade.php -->
<form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-4">
        <label for="title" class="block text-gray-700">Judul</label>
        <input type="text" name="title" id="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
    </div>
    <div class="mb-4">
        <label for="excerpt" class="block text-gray-700">Kutipan (excerpt)</label>
        <textarea name="excerpt" id="excerpt" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required></textarea>
    </div>
    <div class="mb-4">
        <label for="content" class="block text-gray-700">Konten</label>
        <textarea name="content" id="content" rows="10" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required></textarea>
    </div>
    <div class="mb-4">
        <label for="category" class="block text-gray-700">Kategori</label>
        <input type="text" name="category" id="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
    </div>
    <div class="mb-4">
        <label for="image" class="block text-gray-700">Gambar</label>
        <input type="file" name="image" id="image" class="mt-1 block w-full">
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
</form>