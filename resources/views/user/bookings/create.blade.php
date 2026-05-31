<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Booking {{ $field->name }}</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                        <h3 class="font-semibold text-gray-900 mb-6">Pilih Jadwal</h3>
                        <form id="booking-form" method="POST" action="{{ route('user.bookings.store', $field) }}">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <x-input-label for="booking_date" value="Tanggal Booking" />
                                    <x-text-input id="booking_date" name="booking_date" type="date" class="mt-1 block w-full" min="{{ date('Y-m-d') }}" value="{{ old('booking_date') }}" required />
                                    <x-input-error :messages="$errors->get('booking_date')" class="mt-2" />
                                </div>

                                <div id="slots-container" class="hidden">
                                    <x-input-label value="Pilih Jam" />
                                    <div id="slots-grid" class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3"></div>
                                    <input type="hidden" name="start_time" id="start_time" value="{{ old('start_time') }}" />
                                    <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
                                </div>

                                <div id="duration-container" class="hidden">
                                    <x-input-label for="duration" value="Durasi (jam)" />
                                    <x-text-input id="duration" name="duration" type="number" class="mt-1 block w-full" min="1" max="4" value="{{ old('duration', 1) }}" required />
                                    <x-input-error :messages="$errors->get('duration')" class="mt-2" />
                                </div>

                                <div id="price-info" class="hidden p-4 bg-emerald-50 rounded-lg">
                                    <p class="text-sm text-emerald-700">
                                        Harga: <strong>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</strong> per jam
                                    </p>
                                    <p id="total-price" class="text-lg font-bold text-emerald-600 mt-1"></p>
                                </div>

                                <div id="submit-container" class="hidden">
                                    <x-primary-button class="w-full justify-center py-3">
                                        Konfirmasi Booking
                                    </x-primary-button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Informasi Lapangan</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Nama</span>
                                <span class="font-medium">{{ $field->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Jenis</span>
                                <span class="font-medium">{{ $field->sportType->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Harga</span>
                                <span class="font-bold text-emerald-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Jam Operasional</span>
                                <span class="font-medium">{{ $field->opening_time }} - {{ $field->closing_time }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 mt-4">
                        <h3 class="font-semibold text-gray-900 mb-3">Legenda</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 rounded shrink-0 bg-green-100 border border-green-300"></div>
                                <span>Sangat Direkomendasikan</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 rounded shrink-0 bg-blue-100 border border-blue-300"></div>
                                <span>Direkomendasikan</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 rounded shrink-0 bg-gray-100 border border-gray-300"></div>
                                <span>Tersedia</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 rounded shrink-0 bg-orange-100 border border-orange-300"></div>
                                <span>Jam Ramai</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 rounded shrink-0 bg-red-100 border border-red-300"></div>
                                <span>Sudah Dibooking</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('booking_date').addEventListener('change', function() {
            const date = this.value;
            const fieldId = {{ $field->id }};

            if (!date) return;

            fetch(`/user/fields/${fieldId}/available-slots?date=${date}`)
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById('slots-container');
                    const grid = document.getElementById('slots-grid');
                    const durationContainer = document.getElementById('duration-container');
                    const priceInfo = document.getElementById('price-info');
                    const submitContainer = document.getElementById('submit-container');

                    grid.innerHTML = '';
                    container.classList.remove('hidden');
                    durationContainer.classList.remove('hidden');
                    priceInfo.classList.remove('hidden');
                    submitContainer.classList.remove('hidden');

                    data.slots.forEach(slot => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = `p-3 rounded-lg text-sm font-medium border transition text-left
                            ${slot.is_booked ? 'bg-red-50 border-red-200 text-red-500 cursor-not-allowed' :
                            slot.recommendation_score >= 80 ? 'bg-green-50 border-green-300 text-green-700 hover:bg-green-100' :
                            slot.recommendation_score >= 50 ? 'bg-blue-50 border-blue-300 text-blue-700 hover:bg-blue-100' :
                            slot.recommendation_score > 0 ? 'bg-gray-50 border-gray-300 text-gray-700 hover:bg-gray-100' :
                            'bg-orange-50 border-orange-300 text-orange-700 hover:bg-orange-100'}`;

                        if (slot.is_booked) {
                            btn.disabled = true;
                            btn.innerHTML = `${slot.start}<br><span class="text-xs">${slot.label}</span>`;
                        } else {
                            btn.innerHTML = `${slot.start}<br><span class="text-xs">${slot.label} (${slot.recommendation_score}%)</span>`;
                            btn.onclick = function() {
                                grid.querySelectorAll('button').forEach(b => {
                                    if (!b.disabled) b.classList.remove('ring-2', 'ring-emerald-500');
                                });
                                this.classList.add('ring-2', 'ring-emerald-500');
                                document.getElementById('start_time').value = slot.start;
                                updatePrice();
                            };
                        }

                        grid.appendChild(btn);
                    });
                });
        });

        document.getElementById('duration').addEventListener('input', updatePrice);

        function updatePrice() {
            const startTime = document.getElementById('start_time').value;
            const duration = parseInt(document.getElementById('duration').value) || 1;
            const pricePerHour = {{ $field->price_per_hour }};
            const total = pricePerHour * duration;
            document.getElementById('total-price').textContent = 'Total: Rp ' + total.toLocaleString('id-ID');
        }
    </script>
    @endpush
</x-app-layout>
