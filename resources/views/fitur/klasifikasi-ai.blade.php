<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>AI Klasifikasi - GreenBin</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans text-gray-800">

    <!-- Navbar -->
    <nav class="w-full p-4 shadow-md border-b border-gray-200 flex justify-between items-center bg-white z-[1000]" x-data="{ openFitur: false }">
        <div class="text-xl font-bold text-green-600 ml-4">GreenBin</div>

        <div class="flex space-x-8 mr-4 text-gray-700 font-medium items-center relative">

            <a href="{{ url('/') }}" class="hover:text-green-600 transition">Beranda</a>
            <a href="{{ url('/tentang') }}" class="hover:text-green-600 transition">Tentang Kami</a>

            <!-- Dropdown Fitur Toggle by Click -->
            <div class="relative">
                <button @click="openFitur = !openFitur" class="text-green-600 font-semibold flex items-center space-x-1 focus:outline-none transition">
                    <span>Fitur</span>
                    <svg class="w-4 h-4 transform" :class="{ 'rotate-180': openFitur }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown Content -->
                <div x-show="openFitur"
                    @click.outside="openFitur = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2"
                    class="absolute top-8 left-0 mt-2 bg-white shadow-md rounded-md border border-gray-200 w-42 z-[1000] overflow-hidden">
                    <a href="{{ url('/fitur/pemetaan') }}" class="block px-4 py-2 hover:bg-green-100 hover:text-green-700 text-sm transition-all">Pemetaan Lokasi</a>
                    <a href="{{ url('/fitur/klasifikasi-ai') }}" class="block px-4 py-2 hover:bg-green-100 hover:text-green-700 text-sm transition-all">AI Klasifikasi</a>
                    <a href="{{ url('/fitur/penjadwalan') }}" class="block px-4 py-2 hover:bg-green-100 hover:text-green-700 text-sm transition-all">Penjadwalan</a>
                    <a href="{{ url('/fitur/daur-ulang') }}" class="block px-4 py-2 hover:bg-green-100 hover:text-green-700 text-sm transition-all">Panduan Daur Ulang</a>
                </div>
            </div>

            <a href="{{ route('kontak') }}" class="hover:text-green-600 transition">Kontak</a>
        </div>
    </nav>

    <!-- Judul -->
    <h1 class="text-4xl font-bold text-gray-800 text-center mt-8 mb-4">Classify Your Waste</h1>
    <p class="text-center text-green-600 mb-8">
        Upload an image or take a photo to classify your waste using <span class="text-green-800 font-semibold">AI</span>.
    </p>

    <!-- Kotak Upload dengan max-width 20cm (~320px) -->
    <div class="border-2 border-dashed border-green-300 rounded-lg p-8 text-center mb-6 bg-white mx-auto" style="max-width: 20cm;">
        <p class="text-lg font-semibold text-gray-800 mb-2">Upload Image or Take Photo</p>
        <p class="text-sm text-gray-500 mb-4">
            Click here to upload an image from your device or take a photo using your camera.
        </p>
        <input type="file" id="gambar" accept="image/*" class="hidden" />
        <label for="gambar" class="cursor-pointer bg-green-100 text-green-800 py-2 px-4 rounded-md font-semibold hover:bg-green-200 inline-block">
            Choose File
        </label>
    </div>

    <!-- Tombol Klasifikasi -->
    <div class="text-center">
        <button id="klasifikasiBtn"
            class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-md transition">
            Classify Waste
        </button>
    </div>

    <!-- Hasil Klasifikasi -->
    <div class="mt-12 hidden" id="hasilBox">
        <h2 class="text-xl font-bold text-gray-800 mb-2 text-center">Classification Result</h2>
        <p class="text-center text-gray-700">The AI has classified the waste as:</p>
        <p id="hasilTeks" class="text-center text-green-700 text-2xl font-bold mt-2">[Classification Result]</p>
        <p class="text-center text-sm text-green-600 mt-2">
            Please provide feedback on the classification accuracy.
        </p>

        <!-- Feedback -->
        <div class="flex justify-center items-center space-x-12 mt-4">
            <button class="flex items-center text-green-700 hover:underline text-sm">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                        d="M14 9l-3 3m0 0l-3-3m3 3V4m0 16v-4m-7 0a9 9 0 1118 0 9 9 0 01-18 0z" /></svg>
                Accurate
            </button>
            <button class="flex items-center text-red-500 hover:underline text-sm">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                        d="M10 14l2-2m0 0l2-2m-2 2l2 2m-2-2l-2 2m0-8a9 9 0 110 18 9 9 0 010-18z" /></svg>
                Inaccurate
            </button>
        </div>
    </div>

    <!-- Simulasi JS -->
    <script>
        document.getElementById('klasifikasiBtn').addEventListener('click', function () {
            document.getElementById('hasilBox').classList.remove('hidden');
            document.getElementById('hasilTeks').innerText = "Plastic Waste - Non-Organic";
        });
    </script>

</body>
</html>
