<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kotak Saran Savoria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm border-l-4 border-green-500">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('suggestions.store') }}" method="POST">
                    @csrf
                    <div class="mb-5">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Topik Saran</label>
                        <input type="text" name="subject" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Misal: Perbaikan Fasilitas Area Produksi" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Detail Masukan</label>
                        <textarea name="message" rows="6" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Tuliskan ide atau keluhan Anda di sini..." required></textarea>
                    </div>

                    <div class="mb-6 p-3 bg-gray-50 rounded-lg flex items-center">
                        <input type="checkbox" name="is_anonymous" id="is_anonymous" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <label for="is_anonymous" class="ml-2 text-sm text-gray-600 italic">Kirim sebagai Anonim (Identitas Anda tidak akan terlihat oleh HRGS)</label>
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-8 rounded-full transition duration-150 shadow-md">
                            Kirim Sekarang 🚀
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>