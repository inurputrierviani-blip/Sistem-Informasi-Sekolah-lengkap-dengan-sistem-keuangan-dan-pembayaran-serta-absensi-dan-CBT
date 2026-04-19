<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .timer-warning { animation: blink 1s infinite; background-color: #ef4444 !important; }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-white shadow-md sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
                <div>
                    <h1 class="text-xl font-bold text-gray-800"><?php echo $ujian->nama_ujian; ?></h1>
                    <p class="text-sm text-gray-500"><?php echo $ujian->mata_pelajaran; ?> | Kelas <?php echo $ujian->kelas; ?></p>
                </div>
                <div class="text-right">
                    <div id="timer" class="text-3xl font-bold font-mono text-blue-600">
                        <?php echo gmdate("H:i:s", $sisa_waktu); ?>
                    </div>
                    <p class="text-xs text-gray-500">Sisa Waktu</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Sidebar Soal -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-4 sticky top-20">
                        <h3 class="font-semibold text-gray-800 mb-3">Daftar Soal</h3>
                        <div class="grid grid-cols-5 gap-2">
                            <?php foreach($soal_list as $index => $soal): ?>
                            <button onclick="goToQuestion(<?php echo $index + 1; ?>)" 
                                    id="nav_<?php echo $index + 1; ?>"
                                    class="nav-btn w-10 h-10 rounded-lg font-semibold transition
                                           <?php 
                                           $jawaban = isset($jawaban_saved[$index + 1]) ? $jawaban_saved[$index + 1] : '';
                                           if (!empty($jawaban)) {
                                               echo 'bg-green-500 text-white';
                                           } else {
                                               echo 'bg-gray-200 text-gray-700 hover:bg-gray-300';
                                           }
                                           ?>">
                                <?php echo $index + 1; ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4 pt-3 border-t">
                            <div class="flex items-center gap-2 text-sm">
                                <div class="w-4 h-4 bg-green-500 rounded"></div>
                                <span>Terjawab</span>
                                <div class="w-4 h-4 bg-gray-200 rounded ml-3"></div>
                                <span>Belum Dijawab</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Area Soal -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <form id="ujianForm">
                            <input type="hidden" id="id_hasil" value="<?php echo $id_hasil; ?>">
                            <input type="hidden" id="total_soal" value="<?php echo count($soal_list); ?>">
                            
                            <div id="question-container">
                                <?php foreach($soal_list as $index => $soal): 
                                    $nomor = $index + 1;
                                    $jawaban_siswa = isset($jawaban_saved[$nomor]) ? $jawaban_saved[$nomor] : '';
                                ?>
                                <div id="question_<?php echo $nomor; ?>" class="question-item <?php echo $nomor != 1 ? 'hidden' : ''; ?>">
                                    <div class="mb-4">
                                        <span class="text-sm text-gray-500">Soal <?php echo $nomor; ?> dari <?php echo count($soal_list); ?></span>
                                        <h3 class="text-lg font-semibold mt-2"><?php echo $soal->pertanyaan; ?></h3>
                                    </div>
                                    <div class="space-y-3 mt-4">
                                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="jawaban_<?php echo $nomor; ?>" value="A" class="mr-3" <?php echo $jawaban_siswa == 'A' ? 'checked' : ''; ?>>
                                            <span>A. <?php echo $soal->pilihan_a; ?></span>
                                        </label>
                                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="jawaban_<?php echo $nomor; ?>" value="B" class="mr-3" <?php echo $jawaban_siswa == 'B' ? 'checked' : ''; ?>>
                                            <span>B. <?php echo $soal->pilihan_b; ?></span>
                                        </label>
                                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="jawaban_<?php echo $nomor; ?>" value="C" class="mr-3" <?php echo $jawaban_siswa == 'C' ? 'checked' : ''; ?>>
                                            <span>C. <?php echo $soal->pilihan_c; ?></span>
                                        </label>
                                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="jawaban_<?php echo $nomor; ?>" value="D" class="mr-3" <?php echo $jawaban_siswa == 'D' ? 'checked' : ''; ?>>
                                            <span>D. <?php echo $soal->pilihan_d; ?></span>
                                        </label>
                                        <?php if($soal->pilihan_e): ?>
                                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="jawaban_<?php echo $nomor; ?>" value="E" class="mr-3" <?php echo $jawaban_siswa == 'E' ? 'checked' : ''; ?>>
                                            <span>E. <?php echo $soal->pilihan_e; ?></span>
                                        </label>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex justify-between mt-6 pt-4 border-t">
                                <button type="button" id="prevBtn" onclick="prevQuestion()" class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 disabled:opacity-50" disabled>
                                    <i class="fas fa-chevron-left mr-2"></i>Sebelumnya
                                </button>
                                <button type="button" id="nextBtn" onclick="nextQuestion()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Selanjutnya<i class="fas fa-chevron-right ml-2"></i>
                                </button>
                            </div>

                            <div class="mt-6 text-center">
                                <button type="button" onclick="submitUjian()" class="px-8 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold">
                                    <i class="fas fa-check-circle mr-2"></i>Selesai & Kirim Jawaban
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentQuestion = 1;
        let totalQuestions = <?php echo count($soal_list); ?>;
        let timeLeft = <?php echo $sisa_waktu; ?>;
        let timerInterval;
        let autoSaveInterval;

        function startTimer() {
            timerInterval = setInterval(function() {
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    clearInterval(autoSaveInterval);
                    submitUjian();
                } else {
                    timeLeft--;
                    updateTimerDisplay();
                    
                    const timerDiv = document.getElementById('timer');
                    if (timeLeft <= 300) {
                        timerDiv.classList.add('timer-warning');
                    }
                }
            }, 1000);
        }

        function updateTimerDisplay() {
            const hours = Math.floor(timeLeft / 3600);
            const minutes = Math.floor((timeLeft % 3600) / 60);
            const seconds = timeLeft % 60;
            document.getElementById('timer').textContent = 
                `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        function autoSave() {
            const currentNomor = currentQuestion;
            const selectedValue = document.querySelector(`input[name="jawaban_${currentNomor}"]:checked`);
            
            if (selectedValue) {
                saveJawaban(currentNomor, selectedValue.value);
            }
        }

        function saveJawaban(nomor, jawaban) {
            const idHasil = document.getElementById('id_hasil').value;
            
            fetch('<?php echo base_url("siswa/save_jawaban"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id_hasil=${idHasil}&nomor=${nomor}&jawaban=${jawaban}`
            });
            
            const navBtn = document.getElementById(`nav_${nomor}`);
            navBtn.classList.remove('bg-gray-200', 'text-gray-700');
            navBtn.classList.add('bg-green-500', 'text-white');
        }

        function goToQuestion(nomor) {
            const currentSelected = document.querySelector(`input[name="jawaban_${currentQuestion}"]:checked`);
            if (currentSelected) {
                saveJawaban(currentQuestion, currentSelected.value);
            }
            
            document.querySelectorAll('.question-item').forEach(el => {
                el.classList.add('hidden');
            });
            
            document.getElementById(`question_${nomor}`).classList.remove('hidden');
            currentQuestion = nomor;
            
            document.getElementById('prevBtn').disabled = (currentQuestion === 1);
            document.getElementById('nextBtn').innerHTML = currentQuestion === totalQuestions ? 
                'Selesai<i class="fas fa-check-circle ml-2"></i>' : 
                'Selanjutnya<i class="fas fa-chevron-right ml-2"></i>';
        }

        function nextQuestion() {
            const selectedValue = document.querySelector(`input[name="jawaban_${currentQuestion}"]:checked`);
            if (selectedValue) {
                saveJawaban(currentQuestion, selectedValue.value);
            }
            
            if (currentQuestion < totalQuestions) {
                goToQuestion(currentQuestion + 1);
            } else {
                submitUjian();
            }
        }

        function prevQuestion() {
            if (currentQuestion > 1) {
                goToQuestion(currentQuestion - 1);
            }
        }

        function submitUjian() {
            if (confirm('Apakah Anda yakin ingin mengakhiri ujian? Jawaban yang sudah diisi akan disimpan.')) {
                for (let i = 1; i <= totalQuestions; i++) {
                    const selectedValue = document.querySelector(`input[name="jawaban_${i}"]:checked`);
                    if (selectedValue) {
                        saveJawaban(i, selectedValue.value);
                    }
                }
                
                const idHasil = document.getElementById('id_hasil').value;
                
                fetch('<?php echo base_url("siswa/submit_ujian"); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id_hasil=${idHasil}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(`Ujian selesai! Nilai Anda: ${data.nilai}`);
                        window.location.href = '<?php echo base_url("siswa/hasil_ujian"); ?>';
                    } else {
                        alert('Gagal menyimpan ujian');
                    }
                });
            }
        }

        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const match = this.name.match(/jawaban_(\d+)/);
                if (match) {
                    const nomor = match[1];
                    saveJawaban(nomor, this.value);
                }
            });
        });

        window.addEventListener('beforeunload', function(e) {
            e.preventDefault();
            e.returnValue = 'Anda sedang mengerjakan ujian. Apakah yakin ingin meninggalkan halaman?';
        });

        startTimer();
        autoSaveInterval = setInterval(autoSave, 30000);
    </script>
</body>
</html>