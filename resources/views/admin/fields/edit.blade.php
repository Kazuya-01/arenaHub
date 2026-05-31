<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Lapangan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <form method="POST" action="{{ route('admin.fields.update', $field) }}" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="sport_type_id" value="Jenis Olahraga" />
                            <select id="sport_type_id" name="sport_type_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                                @foreach($sportTypes as $st)
                                    <option value="{{ $st->id }}" {{ $field->sport_type_id == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('sport_type_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="name" value="Nama Lapangan" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name', $field->name) }}" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="location" value="Lokasi" />
                            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" value="{{ old('location', $field->location) }}" required />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="price_per_hour" value="Harga per Jam (Rp)" />
                            <x-text-input id="price_per_hour" name="price_per_hour" type="number" class="mt-1 block w-full" value="{{ old('price_per_hour', $field->price_per_hour) }}" required />
                            <x-input-error :messages="$errors->get('price_per_hour')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="opening_time" value="Jam Buka" />
                            <x-text-input id="opening_time" name="opening_time" type="time" class="mt-1 block w-full" value="{{ old('opening_time', $field->opening_time) }}" required />
                            <x-input-error :messages="$errors->get('opening_time')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="closing_time" value="Jam Tutup" />
                            <x-text-input id="closing_time" name="closing_time" type="time" class="mt-1 block w-full" value="{{ old('closing_time', $field->closing_time) }}" required />
                            <x-input-error :messages="$errors->get('closing_time')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="description" value="Deskripsi" />
                            <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500" rows="3">{{ old('description', $field->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="facilities" value="Fasilitas" />
                            <div id="facilities-container">
                                @if($field->facilities)
                                    @foreach($field->facilities as $facility)
                                    <div class="flex gap-2 mb-2">
                                        <input type="text" name="facilities[]" value="{{ $facility }}" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm" />
                                        <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg text-sm">X</button>
                                    </div>
                                    @endforeach
                                @endif
                                <div class="flex gap-2 mb-2">
                                    <input type="text" name="facilities[]" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm" placeholder="Contoh: AC" />
                                    <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg text-sm">X</button>
                                </div>
                            </div>
                            <button type="button" onclick="addFacility()" class="text-sm text-emerald-600 hover:text-emerald-800">+ Tambah Fasilitas</button>
                            <x-input-error :messages="$errors->get('facilities')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="photo" value="Foto Lapangan" />
                            <input id="photo" name="photo" type="file" accept="image/jpg,image/jpeg,image/png" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100" />
                            <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                            @if($field->photo)
                                <p class="mt-2 text-sm text-gray-500">Foto saat ini:</p>
                                <img src="{{ $field->photoUrl() }}" alt="{{ $field->name }}" class="mt-1 w-48 h-32 object-cover rounded-lg">
                            @endif
                        </div>
                    </div>
                    <div class="mt-6 flex gap-2">
                        <x-primary-button>Update</x-primary-button>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1" {{ $field->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500">
                            <span class="text-sm text-gray-700">Aktif</span>
                        </label>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function addFacility() {
            const container = document.getElementById('facilities-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2 mb-2';
            div.innerHTML = '<input type="text" name="facilities[]" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm" placeholder="Contoh: AC" /><button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg text-sm">X</button>';
            container.appendChild(div);
        }
    </script>
    @endpush
</x-app-layout>
