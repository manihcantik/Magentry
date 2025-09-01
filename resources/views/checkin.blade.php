<x-layouts.app title="Check In">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar -->
    <x-sidebar.magang />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
             <!-- Tombol Kembali -->
              <div class="mb-6">
                <a href="{{ route('dashboard') }}" 
                class="inline-flex items-center text-blue-600 hover:text-blue-800 hover:underline font-medium transition duration-200 group">
                    <svg class="h-5 w-5 mr-1 group-hover:-translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali
                </a>
            </div>
            <!-- Notifikasi -->
            <div id="notifJs" class="hidden mb-4 p-4 rounded text-white font-semibold text-center"></div>

            <!-- Card Utama -->
            <div class="bg-white rounded-xl shadow-md p-6 max-w-4xl mx-auto">
                <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Check In</h2>
                <p class="text-center text-gray-700 mb-4">
                    <strong>Nama:</strong> {{ Auth::user()->nama ?? 'Tidak tersedia' }}
                </p>
                <p class="text-center text-gray-600 mb-6" id="checkinTime">Waktu belum tersedia</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Selfie -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg text-center mb-3">Foto Selfie</h3>
                        <div id="selfieContainer" class="text-center">
                            <img id="selfiePreview" src="#" alt="Selfie Preview"
                                 class="max-w-full h-auto mx-auto rounded border" style="display: none;">
                            <button type="button" onclick="takeSelfie()"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded mt-3">
                                Buka Kamera
                            </button>
                            <button type="button" onclick="hapusFoto()"
                                    class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded mt-2 hidden"
                                    id="hapusFotoBtn">
                                Hapus Foto
                            </button>
                            <input type="hidden" id="selfieData">
                        </div>
                    </div>

                    <!-- Lokasi -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg text-center mb-3">Lokasi</h3>
                        <p><strong>Alamat:</strong></p>
                        <p id="address" class="text-gray-700">Alamat belum tersedia</p>
                        <div class="mt-3 space-y-1">
                            <p><strong>Latitude:</strong> <span id="latitude"></span></p>
                            <p><strong>Longitude:</strong> <span id="longitude"></span></p>
                            <p id="distance-info" class="text-sm mt-1 hidden"></p>
                        </div>
                        <button type="button" onclick="getLocation()"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded mt-3 w-full">
                            Perbarui Lokasi
                        </button>
                    </div>
                </div>

                <!-- Form Check In -->
                <form id="formCheckin" onsubmit="submitCheckin(event)">
                    @csrf
                    <input type="hidden" name="selfieData" id="finalSelfieData">
                    <input type="hidden" name="latitude" id="finalLatitude">
                    <input type="hidden" name="longitude" id="finalLongitude">
                    <input type="hidden" name="alamat" id="finalAlamat">
                    <input type="hidden" name="waktu_checkin" id="finalWaktu">
                    <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg transition">
                        Check In Sekarang
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Script Toggle Sidebar -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle');
            const overlay = document.getElementById('overlay');
            const mainContent = document.getElementById('main-content');

            if (!sidebar || !toggleBtn || !overlay) return;

            const openSidebar = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.style.display = 'block';
                mainContent.style.filter = 'blur(2px)';
            };

            const closeSidebar = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.style.display = 'none';
                mainContent.style.filter = 'none';
            };

            toggleBtn.addEventListener('click', openSidebar);
            overlay.addEventListener('click', closeSidebar);
        });
    </script>

    <!-- Script Kamera, Lokasi & Submit -->
    <script>
        const checkinUrl = "{{ route('checkin.store') }}";
        const csrfToken = "{{ csrf_token() }}";

        // Koordinat kantor (radius 200 meter)
        const kantorLat = -0.997799;
        const kantorLon = 100.369424;

        function getLocation() {
            const addressEl = document.getElementById('address');
            addressEl.textContent = 'Mendapatkan lokasi...';

            if (!navigator.geolocation) {
                addressEl.innerHTML = '<span class="text-red-600 font-medium">❌ Browser tidak mendukung geolocation.</span>';
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const long = position.coords.longitude;

                    document.getElementById('latitude').textContent = lat.toFixed(6);
                    document.getElementById('longitude').textContent = long.toFixed(6);

                    // Hitung jarak
                    const distance = getDistanceFromLatLonInKm(lat, long, kantorLat, kantorLon);
                    const distanceInfo = document.getElementById('distance-info');
                    distanceInfo.textContent = `Jarak dari kantor: ${distance.toFixed(2)} km`;
                    distanceInfo.className = distance > 0.2 ? 'text-red-600 text-sm mt-1' : 'text-green-600 text-sm mt-1';
                    distanceInfo.classList.remove('hidden');

                    // Reverse geocoding via backend Laravel
                    fetch(`/api/reverse-geocode?lat=${lat}&lon=${long}`)
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById('address').textContent = data.display_name || 'Alamat tidak ditemukan';
                        })
                        .catch(err => {
                            console.error("Gagal muat alamat:", err);
                            document.getElementById('address').textContent = 'Gagal muat alamat';
                        });
                },
                (error) => {
                    let msg = '';
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            msg = '❌ Izin lokasi ditolak. Klik ikon gembok → izinkan lokasi.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            msg = '📍 Lokasi tidak tersedia.';
                            break;
                        case error.TIMEOUT:
                            msg = '⏰ Timeout: gagal mendapatkan lokasi.';
                            break;
                        default:
                            msg = '❌ Gagal mendapatkan lokasi.';
                    }
                    document.getElementById('address').innerHTML = `<span class="text-red-600 font-medium">${msg}</span>`;
                    document.getElementById('distance-info').classList.add('hidden');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        function takeSelfie() {
            const container = document.getElementById('selfieContainer');
            container.innerHTML = '';

            const video = document.createElement('video');
            video.setAttribute('autoplay', '');
            video.style.maxWidth = '100%';
            video.classList.add('rounded', 'border');
            container.appendChild(video);

            navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
                .then(stream => {
                    video.srcObject = stream;
                    const btn = document.createElement('button');
                    btn.textContent = 'Ambil Foto';
                    btn.className = 'bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded mt-2';
                    container.appendChild(btn);

                    btn.addEventListener('click', () => {
                        const canvas = document.createElement('canvas');
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        canvas.getContext('2d').drawImage(video, 0, 0);
                        const dataURL = canvas.toDataURL('image/png');

                        stream.getTracks().forEach(track => track.stop());

                        container.innerHTML = '';
                        const img = document.createElement('img');
                        img.src = dataURL;
                        img.classList.add('max-w-full', 'h-auto', 'mx-auto', 'rounded', 'border');
                        container.appendChild(img);

                        const delBtn = document.createElement('button');
                        delBtn.textContent = 'Hapus Foto';
                        delBtn.className = 'bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded mt-2';
                        delBtn.onclick = hapusFoto;
                        container.appendChild(delBtn);

                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.id = 'selfieData';
                        hiddenInput.value = dataURL;
                        container.appendChild(hiddenInput);

                        // Update final input
                        document.getElementById('finalSelfieData').value = dataURL;

                        // Auto-update lokasi
                        getLocation();

                        // Simpan waktu
                        const now = new Date();
                        const waktu = now.toLocaleString('id-ID');
                        document.getElementById('checkinTime').textContent = waktu;
                        document.getElementById('finalWaktu').value = now.toISOString();
                    });
                })
                .catch(err => {
                    console.error("Gagal buka kamera:", err);
                    alert('Gagal membuka kamera. Pastikan izin diberikan dan kamera tersedia.');
                });
        }

        function hapusFoto() {
            const container = document.getElementById('selfieContainer');
            container.innerHTML = `
                <img id="selfiePreview" src="#" alt="Selfie Preview" class="max-w-full h-auto mx-auto rounded border" style="display: none;">
                <button type="button" onclick="takeSelfie()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded mt-3">
                    Buka Kamera
                </button>
                <button type="button" onclick="hapusFoto()" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded mt-2 hidden" id="hapusFotoBtn">
                    Hapus Foto
                </button>
                <input type="hidden" id="selfieData">
            `;

            // Reset semua input tersembunyi
            document.getElementById('finalSelfieData').value = '';
            document.getElementById('finalLatitude').value = '';
            document.getElementById('finalLongitude').value = '';
            document.getElementById('finalAlamat').value = '';
            document.getElementById('finalWaktu').value = '';

            // Reset tampilan
            document.getElementById('checkinTime').textContent = 'Waktu belum tersedia';
            document.getElementById('address').textContent = 'Alamat belum tersedia';
            document.getElementById('latitude').textContent = '';
            document.getElementById('longitude').textContent = '';
            document.getElementById('distance-info').classList.add('hidden');
        }

        function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = deg2rad(lat2 - lat1);
            const dLon = deg2rad(lon2 - lon1);
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }

        function deg2rad(deg) {
            return deg * (Math.PI / 180);
        }

        function submitCheckin(e) {
            e.preventDefault();
            const btn = e.target.querySelector('button[type="submit"]');
            if (btn.disabled) return;

            const selfie = document.getElementById('selfieData')?.value;
            const latText = document.getElementById('latitude')?.textContent;
            const longText = document.getElementById('longitude')?.textContent;
            const alamat = document.getElementById('address')?.textContent;
            const lat = parseFloat(latText);
            const long = parseFloat(longText);

            if (!selfie) {
                alert("Silakan ambil foto terlebih dahulu.");
                return;
            }
            if (isNaN(lat) || isNaN(long)) {
                alert("Lokasi belum berhasil didapatkan. Klik 'Perbarui Lokasi'.");
                return;
            }
            if (!alamat || alamat === 'Alamat belum tersedia') {
                alert("Alamat belum tersedia. Perbarui lokasi.");
                return;
            }

            const distance = getDistanceFromLatLonInKm(lat, long, kantorLat, kantorLon);
            if (distance > 0.2) {
                alert(`Anda berada di luar radius check-in (${distance.toFixed(2)} km). Maksimal 200 meter.`);
                return;
            }

            // Update final inputs
            document.getElementById('finalLatitude').value = lat;
            document.getElementById('finalLongitude').value = long;
            document.getElementById('finalAlamat').value = alamat;

            const formData = new FormData(e.target);

            btn.disabled = true;
            btn.textContent = "Mengirim...";

            fetch(checkinUrl, {
                method: "POST",
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(res => res.json())
            .then(data => {
                const notif = document.getElementById("notifJs");
                notif.classList.remove('hidden', 'bg-green-600', 'bg-red-600');
                if (data.success) {
                    notif.textContent = data.message || "Berhasil check in!";
                    notif.classList.add("bg-green-600");
                    hapusFoto(); // reset form setelah sukses
                } else {
                    notif.textContent = data.message || "Gagal check in.";
                    notif.classList.add("bg-red-600");
                }
                notif.classList.remove('hidden');
                setTimeout(() => notif.classList.add('hidden'), 4000);
            })
            .catch(err => {
                console.error("Error submit:", err);
                const notif = document.getElementById("notifJs");
                notif.textContent = "Gagal kirim data. Coba lagi.";
                notif.className = "bg-red-600 mb-4 p-4 rounded text-white font-semibold text-center";
                notif.classList.remove('hidden');
                setTimeout(() => notif.classList.add('hidden'), 4000);
            })
            .finally(() => {
                btn.disabled = false;
                btn.textContent = "Check In Sekarang";
            });
        }
    </script>
</x-layouts.app>