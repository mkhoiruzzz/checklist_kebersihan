<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist Kebersihan - Outlet Cafe</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-4xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <i class="fas fa-coffee text-2xl text-green-600"></i>
                    <div>
                        <h1 class="text-xl font-bold text-[#5E3B1A]">Checklist Kebersihan</h1>
                        <p class="text-sm text-gray-600">Outlet Cafe - Kontrol Harian</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600">Tanggal</p>
                    <p class="font-semibold text-[#5E3B1A]">Selasa, 19 Agustus 2025</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 py-6">
        <!-- Progress Hari Ini -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-chart-bar text-gray-600"></i>
                <h2 class="text-lg font-semibold text-gray-800">Progress Hari Ini</h2>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-green-100 text-center p-4 rounded-xl shadow-sm border border-green-200">
                    <p class="text-2xl font-bold text-green-700">0</p>
                    <p class="text-sm text-gray-600">Selesai</p>
                </div>
                <div class="bg-yellow-100 text-center p-4 rounded-xl shadow-sm border border-yellow-200">
                    <p class="text-2xl font-bold text-yellow-700">4</p>
                    <p class="text-sm text-gray-600">Belum Selesai</p>
                </div>
                <div class="bg-[#E8D8C3] text-center p-4 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-2xl font-bold text-[#5E3B1A]">0%</p>
                    <p class="text-sm text-gray-600">Progress</p>
                </div>
            </div>
        </div>

        <!-- Taman Depan -->
        <div class="bg-green-50 p-6 rounded-xl mb-6 shadow-sm border border-green-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-leaf text-green-600"></i>
                    <div>
                        <h2 class="font-semibold text-green-800 text-lg">Taman Depan</h2>
                        <p class="text-sm text-gray-600">Area luar dan taman</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500">0/2</span>
                    <i class="fas fa-chevron-up text-gray-400"></i>
                </div>
            </div>

            <!-- Item Checklist -->
            <div class="space-y-4">
                <div class="bg-white p-4 rounded-lg border border-green-100">
                    <div class="flex items-start gap-3">
                        <input type="checkbox" class="mt-1 w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 mb-1">Siram Taman</p>
                            <p class="text-sm text-gray-600 mb-3">Pastikan semua tanaman mendapat air yang cukup</p>
                            
                            <!-- Upload Foto -->
                            <div class="bg-gray-50 p-3 rounded-lg border-2 border-dashed border-gray-300">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fas fa-camera text-gray-500"></i>
                                    <span class="text-sm font-medium text-gray-700">Upload Foto</span>
                                </div>
                                <input type="file" accept=".jpg,.jpeg,.png" class="hidden" id="upload-taman-1">
                                <label for="upload-taman-1" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm rounded-lg cursor-pointer hover:bg-blue-700">
                                    <i class="fas fa-upload mr-1"></i>
                                    Pilih Foto
                                </label>
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 5MB)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-lg border border-green-100">
                    <div class="flex items-start gap-3">
                        <input type="checkbox" class="mt-1 w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 mb-1">Bersihkan Sampah Berserakan</p>
                            <p class="text-sm text-gray-600 mb-3">Buang sampah dan bersihkan area taman dari kotoran</p>
                            
                            <!-- Upload Foto -->
                            <div class="bg-gray-50 p-3 rounded-lg border-2 border-dashed border-gray-300">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fas fa-camera text-gray-500"></i>
                                    <span class="text-sm font-medium text-gray-700">Upload Foto</span>
                                </div>
                                <input type="file" accept=".jpg,.jpeg,.png" class="hidden" id="upload-taman-2">
                                <label for="upload-taman-2" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm rounded-lg cursor-pointer hover:bg-blue-700">
                                    <i class="fas fa-upload mr-1"></i>
                                    Pilih Foto
                                </label>
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 5MB)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Area Kafe Depan -->
        <div class="bg-blue-50 p-6 rounded-xl mb-6 shadow-sm border border-blue-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-chair text-blue-600"></i>
                    <div>
                        <h2 class="font-semibold text-blue-800 text-lg">Area Kafe Depan</h2>
                        <p class="text-sm text-gray-600">Area pelanggan dan display</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500">0/2</span>
                    <i class="fas fa-chevron-down text-gray-400"></i>
                </div>
            </div>

            <!-- Item Checklist -->
            <div class="space-y-4">
                <div class="bg-white p-4 rounded-lg border border-blue-100">
                    <div class="flex items-start gap-3">
                        <input type="checkbox" class="mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 mb-1">Meja Teratur dan Tersusun Rapi</p>
                            <p class="text-sm text-gray-600 mb-3">Pastikan semua meja bersih dan kursi tersusun rapi</p>
                            
                            <!-- Upload Foto -->
                            <div class="bg-gray-50 p-3 rounded-lg border-2 border-dashed border-gray-300">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fas fa-camera text-gray-500"></i>
                                    <span class="text-sm font-medium text-gray-700">Upload Foto</span>
                                </div>
                                <input type="file" accept=".jpg,.jpeg,.png" class="hidden" id="upload-kafe-1">
                                <label for="upload-kafe-1" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm rounded-lg cursor-pointer hover:bg-blue-700">
                                    <i class="fas fa-upload mr-1"></i>
                                    Pilih Foto
                                </label>
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 5MB)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-lg border border-blue-100">
                    <div class="flex items-start gap-3">
                        <input type="checkbox" class="mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 mb-1">Rak Tanaman Depan Bar Bersih dari Debu</p>
                            <p class="text-sm text-gray-600 mb-3">Bersihkan debu pada rak dan tanaman hias</p>
                            
                            <!-- Upload Foto -->
                            <div class="bg-gray-50 p-3 rounded-lg border-2 border-dashed border-gray-300">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fas fa-camera text-gray-500"></i>
                                    <span class="text-sm font-medium text-gray-700">Upload Foto</span>
                                </div>
                                <input type="file" accept=".jpg,.jpeg,.png" class="hidden" id="upload-kafe-2">
                                <label for="upload-kafe-2" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm rounded-lg cursor-pointer hover:bg-blue-700">
                                    <i class="fas fa-upload mr-1"></i>
                                    Pilih Foto
                                </label>
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 5MB)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="text-center mb-8">
            <button class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-8 rounded-xl shadow-lg transition-colors duration-200">
                <i class="fas fa-save mr-2"></i>
                Simpan Checklist Hari Ini
            </button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t mt-auto">
        <div class="max-w-4xl mx-auto px-4 py-4">
            <p class="text-center text-sm text-gray-500">
                © 2024 Checklist Kebersihan Outlet Cafe - Sistem Kontrol Harian
            </p>
        </div>
    </footer>

    <script>
        // File upload preview functionality
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const label = this.nextElementSibling;
                    const originalText = label.innerHTML;
                    label.innerHTML = `<i class="fas fa-check mr-1"></i>${file.name}`;
                    label.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                    label.classList.add('bg-green-600', 'hover:bg-green-700');
                }
            });
        });

        // Checkbox functionality
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateProgress();
            });
        });

        function updateProgress() {
            const totalCheckboxes = document.querySelectorAll('input[type="checkbox"]').length;
            const checkedCheckboxes = document.querySelectorAll('input[type="checkbox"]:checked').length;
            const progress = Math.round((checkedCheckboxes / totalCheckboxes) * 100);
            
            // Update progress cards
            document.querySelector('.bg-green-100 p').textContent = checkedCheckboxes;
            document.querySelector('.bg-yellow-100 p').textContent = totalCheckboxes - checkedCheckboxes;
            document.querySelector('.bg-gray-100 p').textContent = progress + '%';
        }
    </script>
</body>
</html>