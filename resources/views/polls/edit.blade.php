@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Polling: {{ $poll->title }}</h4>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('polls.update', $poll) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Judul Polling -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">Judul Polling *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="{{ old('title', $poll->title) }}" required>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $poll->description) }}</textarea>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Status *</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" 
                                           id="status_active" value="active" 
                                           {{ old('status', $poll->status) == 'active' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_active">Aktif</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" 
                                           id="status_inactive" value="inactive"
                                           {{ old('status', $poll->status) == 'inactive' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_inactive">Tidak Aktif</label>
                                </div>
                            </div>
                        </div>

                        <!-- Pertanyaan -->
                        <div id="questions-container">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Pertanyaan</label>
                                
                                @foreach($poll->questions as $index => $question)
                                <div class="question-item card mb-3" data-index="{{ $index }}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <label class="form-label">Pertanyaan #{{ $loop->iteration }}</label>
                                            <button type="button" class="btn btn-sm btn-danger remove-question">Hapus</button>
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" class="form-control question-text" 
                                                   name="questions[{{ $index }}][text]" 
                                                   value="{{ old('questions.'.$index.'.text', $question->text) }}" 
                                                   placeholder="Tulis pertanyaan di sini" required>
                                        </div>
                                        
                                        <div class="options-container">
                                            <label class="form-label">Pilihan Jawaban (minimal 2)</label>
                                            @foreach($question->options as $optIndex => $answer)
                                            <div class="option-item mb-2 {{ $optIndex >= 2 ? 'd-flex align-items-center' : '' }}">
                                                <input type="text" class="form-control {{ $optIndex >= 2 ? 'me-2' : '' }}" 
                                                       name="questions[{{ $index }}][options][]" 
                                                       value="{{ old('questions.'.$index.'.options.'.$optIndex, $answer->text) }}" 
                                                       placeholder="Pilihan {{ $optIndex + 1 }}" required>
                                                @if($optIndex >= 2)
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-option">Hapus</button>
                                                @endif
                                            </div>
                                            @endforeach
                                        </div>
                                        
                                        <button type="button" class="btn btn-sm btn-outline-primary add-option mt-2">
                                            + Tambah Pilihan Jawaban
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Tombol Tambah Pertanyaan -->
                        <div class="mb-4">
                            <button type="button" id="add-question" class="btn btn-outline-success">
                                + Tambah Pertanyaan
                            </button>
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('polls.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update Polling</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let questionCount = {{ $poll->questions->count() }};

    // Tambah pertanyaan
    document.getElementById('add-question').addEventListener('click', function() {
        questionCount++;
        
        const newQuestion = document.createElement('div');
        newQuestion.className = 'question-item card mb-3';
        newQuestion.setAttribute('data-index', questionCount - 1);
        newQuestion.innerHTML = `
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="form-label">Pertanyaan #${questionCount}</label>
                    <button type="button" class="btn btn-sm btn-danger remove-question">Hapus</button>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control question-text" 
                           name="questions[${questionCount - 1}][text]" 
                           placeholder="Tulis pertanyaan di sini" required>
                </div>
                
                <div class="options-container">
                    <label class="form-label">Pilihan Jawaban (minimal 2)</label>
                    <div class="option-item mb-2">
                        <input type="text" class="form-control" 
                               name="questions[${questionCount - 1}][options][]" 
                               placeholder="Pilihan 1" required>
                    </div>
                    <div class="option-item mb-2">
                        <input type="text" class="form-control" 
                               name="questions[${questionCount - 1}][options][]" 
                               placeholder="Pilihan 2" required>
                    </div>
                </div>
                
                <button type="button" class="btn btn-sm btn-outline-primary add-option mt-2">
                    + Tambah Pilihan Jawaban
                </button>
            </div>
        `;
        
        document.getElementById('questions-container').appendChild(newQuestion);
    });

    // Event delegation untuk semua dynamic elements
    document.addEventListener('click', function(e) {
        // Tambah pilihan jawaban
        if (e.target && e.target.classList.contains('add-option')) {
            const container = e.target.closest('.question-item');
            const questionIndex = container.getAttribute('data-index');
            const optionsContainer = container.querySelector('.options-container');
            const optionCount = optionsContainer.querySelectorAll('.option-item').length;
            
            const newOption = document.createElement('div');
            newOption.className = 'option-item mb-2 d-flex align-items-center';
            newOption.innerHTML = `
                <input type="text" class="form-control me-2" 
                       name="questions[${questionIndex}][options][]" 
                       placeholder="Pilihan ${optionCount + 1}" required>
                <button type="button" class="btn btn-sm btn-outline-danger remove-option">Hapus</button>
            `;
            
            optionsContainer.appendChild(newOption);
        }

        // Hapus pilihan jawaban
        if (e.target && e.target.classList.contains('remove-option')) {
            const optionsContainer = e.target.closest('.options-container');
            if (optionsContainer.querySelectorAll('.option-item').length > 2) {
                e.target.closest('.option-item').remove();
            } else {
                alert('Minimal 2 pilihan jawaban!');
            }
        }

        // Hapus pertanyaan
        if (e.target && e.target.classList.contains('remove-question')) {
            if (document.querySelectorAll('.question-item').length > 1) {
                e.target.closest('.question-item').remove();
                reindexQuestions();
            } else {
                alert('Minimal 1 pertanyaan!');
            }
        }
    });

    function reindexQuestions() {
        const questions = document.querySelectorAll('.question-item');
        questions.forEach((question, index) => {
            question.setAttribute('data-index', index);
            const questionInput = question.querySelector('.question-text');
            questionInput.name = `questions[${index}][text]`;
            questionInput.placeholder = `Pertanyaan #${index + 1}`;
            
            const options = question.querySelectorAll('.option-item input');
            const optionsContainer = question.querySelector('.options-container');
            
            // Clear dan rebuild options
            const optionElements = Array.from(options);
            optionsContainer.innerHTML = '<label class="form-label">Pilihan Jawaban (minimal 2)</label>';
            
            optionElements.forEach((option, optIndex) => {
                const newOption = document.createElement('div');
                newOption.className = 'option-item mb-2' + (optIndex >= 2 ? ' d-flex align-items-center' : '');
                newOption.innerHTML = `
                    <input type="text" class="form-control ${optIndex >= 2 ? 'me-2' : ''}" 
                           name="questions[${index}][options][]" 
                           value="${option.value}" 
                           placeholder="Pilihan ${optIndex + 1}" required>
                    ${optIndex >= 2 ? '<button type="button" class="btn btn-sm btn-outline-danger remove-option">Hapus</button>' : ''}
                `;
                optionsContainer.appendChild(newOption);
            });
        });
    }
});
</script>
@endsection