@extends('layouts.app')

@section('title', 'Mengerjakan Kuis')

@push('styles')
<style>
    .timer-fixed {
        position: sticky;
        top: 20px;
        z-index: 1000;
    }
    .question-card {
        transition: all 0.3s;
        background: var(--bg-card);
        border: 1px solid rgba(255,255,255,0.05) !important;
    }
    .question-card:hover {
        border-color: rgba(255,255,255,0.1) !important;
    }
    .option-label {
        cursor: pointer;
        padding: 15px;
        border: 2px solid rgba(255,255,255,0.1);
        border-radius: 10px;
        transition: all 0.2s;
        display: block;
        color: #cbd5e1;
        background: rgba(15,23,42,0.4);
    }
    .option-label:hover {
        background-color: rgba(255,255,255,0.05);
        border-color: rgba(255,255,255,0.2);
    }
    .form-check-input:checked ~ .option-label {
        border-color: var(--primary);
        background-color: rgba(249, 115, 22, 0.1);
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(249, 115, 22, 0.15);
    }
    .nav-btn {
        width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;
        border: 1px solid rgba(255,255,255,0.2); color: #cbd5e1; background: transparent;
        transition: all 0.2s; text-decoration: none; border-radius: 50%; font-family: 'Fira Code', monospace;
    }
    .nav-btn:hover { background: rgba(255,255,255,0.05); color: white; }
    .nav-btn.answered { background: var(--primary); border-color: var(--primary); color: white; }
</style>
@endpush

@section('content')
<div class="row">
    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card border-0 mb-4" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-1 text-white" style="font-family: 'Fira Code', monospace;">{{ $quiz->title }}</h4>
                    <span class="text-white opacity-75" style="font-family: 'Fira Code', monospace;"><i class="fas fa-book me-1"></i> {{ $quiz->material->title ?? 'Materi' }}</span>
                </div>
            </div>
        </div>

        <form id="quizForm" action="{{ route('student.quizzes.submit', $attempt->id) }}" method="POST">
            @csrf
            
            @foreach($quiz->questions as $index => $question)
                <div class="card mb-4 question-card" id="q-{{ $question->id }}">
                    <div class="card-header border-bottom-0 pt-4 px-4" style="background: transparent;">
                        <h5 class="fw-bold d-flex align-items-start text-white">
                            <span class="badge rounded-circle p-2 me-3 fs-6" style="background: rgba(249,115,22,0.2); color: var(--primary); border: 1px solid rgba(249,115,22,0.3); font-family: 'Fira Code', monospace;">{{ $index + 1 }}</span>
                            <span style="line-height: 1.5; font-family: 'Fira Code', monospace;">{{ $question->question_text }}</span>
                        </h5>
                    </div>
                    <div class="card-body px-5 pb-4">
                        <div class="row g-3">
                            @foreach($question->options as $option)
                                <div class="col-md-6">
                                    <div class="form-check p-0 m-0">
                                        <input class="form-check-input d-none" type="radio" 
                                               name="answers[{{ $question->id }}]" 
                                               id="option-{{ $option->id }}" 
                                               value="{{ $option->option_key }}">
                                        <label class="option-label m-0 w-100 h-100" for="option-{{ $option->id }}">
                                            <span class="fw-bold me-2 text-primary-custom" style="font-family: 'Fira Code', monospace;">{{ $option->option_key }}.</span> {{ $option->option_text }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="text-center mt-5 mb-5">
                <button type="button" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm fw-bold" onclick="confirmSubmit()" style="font-family: 'Fira Code', monospace;">
                    <i class="fas fa-paper-plane me-2"></i> Kumpulkan Jawaban
                </button>
            </div>
        </form>
    </div>

    <!-- Sidebar / Timer -->
    <div class="col-lg-3">
        <div class="timer-fixed">
            <div class="card border-0" style="border-top: 4px solid #ef4444 !important; background: var(--bg-card);">
                <div class="card-body text-center p-4">
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="letter-spacing: 1px;">Sisa Waktu</h6>
                    <div class="display-4 fw-bold mb-3 font-monospace" id="timerDisplay" style="color: #ef4444; text-shadow: 0 0 15px rgba(239,68,68,0.3);">
                        00:00
                    </div>
                    <div class="progress" style="height: 10px; background: rgba(255,255,255,0.05);">
                        <div class="progress-bar bg-danger" id="timerProgress" role="progressbar" style="width: 100%;"></div>
                    </div>
                    
                    <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
                    
                    <div class="text-start">
                        <h6 class="fw-bold mb-3 small text-muted text-center" style="letter-spacing: 1px;">NAVIGASI SOAL</h6>
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            @foreach($quiz->questions as $index => $question)
                                <a href="#q-{{ $question->id }}" class="nav-btn fw-bold shadow-sm">
                                    {{ $index + 1 }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let remainingSeconds = Math.floor({{ $remainingSeconds }});
    const totalSeconds = {{ $quiz->duration_minutes * 60 }};
    const timerDisplay = document.getElementById('timerDisplay');
    const timerProgress = document.getElementById('timerProgress');
    const quizForm = document.getElementById('quizForm');

    function updateTimer() {
        if (remainingSeconds <= 0) {
            timerDisplay.innerHTML = "00:00";
            timerProgress.style.width = "0%";
            Swal.fire({
                title: 'Waktu Habis!',
                text: 'Jawaban Anda akan dikumpulkan otomatis.',
                icon: 'warning',
                background: '#1e293b',
                color: '#fff',
                showConfirmButton: false,
                timer: 3000
            }).then(() => {
                quizForm.submit();
            });
            return;
        }

        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = Math.floor(remainingSeconds % 60);
        
        timerDisplay.innerHTML = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // Update progress bar
        const percentage = (remainingSeconds / totalSeconds) * 100;
        timerProgress.style.width = percentage + "%";
        
        if (percentage < 20) {
            timerProgress.classList.remove('bg-danger');
            timerProgress.classList.add('bg-danger', 'progress-bar-animated', 'progress-bar-striped');
        }

        remainingSeconds--;
        setTimeout(updateTimer, 1000);
    }

    // Start timer
    updateTimer();

    // Confirm submission
    function confirmSubmit() {
        // Count answered questions
        let answered = 0;
        const total = {{ $quiz->questions->count() }};
        
        const radioGroups = new Set();
        document.querySelectorAll('input[type="radio"]:checked').forEach(el => {
            radioGroups.add(el.name);
        });
        
        answered = radioGroups.size;

        if (answered < total) {
            Swal.fire({
                title: 'Anda yakin?',
                text: `Anda baru menjawab ${answered} dari ${total} soal. Soal yang tidak dijawab akan dianggap salah.`,
                icon: 'warning',
                background: '#1e293b',
                color: '#fff',
                showCancelButton: true,
                confirmButtonColor: '#f97316',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Ya, kumpulkan!',
                cancelButtonText: 'Kembali mengerjakan'
            }).then((result) => {
                if (result.isConfirmed) {
                    quizForm.submit();
                }
            });
        } else {
            Swal.fire({
                title: 'Kumpulkan Jawaban?',
                text: "Pastikan semua jawaban sudah benar.",
                icon: 'question',
                background: '#1e293b',
                color: '#fff',
                showCancelButton: true,
                confirmButtonColor: '#f97316',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Ya, kumpulkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    quizForm.submit();
                }
            });
        }
    }

    // Nav button color update
    document.querySelectorAll('.form-check-input').forEach(input => {
        input.addEventListener('change', function() {
            // Find corresponding nav button
            const questionCard = this.closest('.question-card');
            const qId = questionCard.id;
            const navBtn = document.querySelector(`a[href="#${qId}"]`);
            if(navBtn) {
                navBtn.classList.add('answered');
            }
        });
    });
</script>
@endpush
