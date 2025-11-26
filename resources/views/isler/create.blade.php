<x-app-layout>
    <div class="max-w-3xl mx-auto py-10 sm:px-6 lg:px-8">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">Yeni İş Ekle</h1>

        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <strong class="font-bold">Hata!</strong>
                <ul class="mt-2 ml-4 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <strong class="font-bold">Hata!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('isler.store') }}" class="space-y-6 bg-white p-6 rounded shadow">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">İş No</label>
                <input type="text" name="is_no" value="{{ old('is_no', $yeniIsNo) }}" readonly required class="mt-1 block w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('is_no') border-red-500 @enderror">
                @error('is_no')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Müşteri</label>
                <select name="musteri_id" required class="mt-1 block w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('musteri_id') border-red-500 @enderror">
                    <option value="">Müşteri Seçiniz</option>
                    @foreach($musteriler as $musteri)
                        <option value="{{ $musteri->id }}" {{ old('musteri_id') == $musteri->id ? 'selected' : '' }}>{{ $musteri->ad }}</option>
                    @endforeach
                </select>
                @error('musteri_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Müşteri Referans No</label>
                <input type="text" name="musteri_referans_no" value="{{ old('musteri_referans_no') }}" class="mt-1 block w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('musteri_referans_no') border-red-500 @enderror">
                @error('musteri_referans_no')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Sistem ID No</label>
                <input type="text" name="sistem_id_no" value="{{ old('sistem_id_no') }}" class="mt-1 block w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('sistem_id_no') border-red-500 @enderror">
                @error('sistem_id_no')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Kaydet
                </button>
            </div>
        </form>

    </div>
</x-app-layout>