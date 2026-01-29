<!-- resources/views/success-stories/create.blade.php -->
<form action="{{ route('success-stories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-4">
        <label for="name" class="block text-gray-700">Nama</label>
        <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
    </div>
    <div class="mb-4">
        <label for="position" class="block text-gray-700">Posisi</label>
        <input type="text" name="position" id="position" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
    </div>
    <div class="mb-4">
        <label for="location" class="block text-gray-700">Lokasi</label>
        <input type="text" name="location" id="location" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
    </div>
    <div class="mb-4">
        <label for="duration" class="block text-gray-700">Durasi</label>
        <input type="text" name="duration" id="duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
    </div>
    <div class="mb-4">
        <label for="testimonial" class="block text-gray-700">Testimonial</label>
        <textarea name="testimonial" id="testimonial" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required></textarea>
    </div>
    <div class="mb-4">
        <label for="image" class="block text-gray-700">Foto</label>
        <input type="file" name="image" id="image" class="mt-1 block w-full">
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
</form>