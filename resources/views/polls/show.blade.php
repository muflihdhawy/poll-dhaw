@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">{{ $poll->title }}</h4>
                    @if($poll->description)
                        <p class="text-muted mb-0">{{ $poll->description }}</p>
                    @endif
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($poll->status == 'active')
                        <form action="{{ route('polls.vote', $poll) }}" method="POST">
                            @csrf
                            
                            @foreach($poll->questions as $question)
                            <div class="mb-4">
                                <h5>{{ $loop->iteration }}. {{ $question->text }}</h5>
                                
                                @foreach($question->answers as $option)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[{{ $question->id }}]" 
                                           value="{{ $option->id }}" 
                                           id="option_{{ $option->id }}" required>
                                    <label class="form-check-label" for="option_{{ $option->id }}">
                                        {{ $option->text }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            <hr>
                            @endforeach

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('polls.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Submit Vote</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <h5>Polling ini tidak aktif</h5>
                            <p>Anda tidak dapat memberikan vote pada polling yang tidak aktif.</p>
                        </div>
                        
                        @foreach($poll->questions as $question)
                        <div class="mb-4">
                            <h5>{{ $loop->iteration }}. {{ $question->text }}</h5>
                            <ul class="list-group">
                                @foreach($question->answers as $option)
                                <li class="list-group-item">{{ $option->text }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endforeach

                        <div class="text-center">
                            <a href="{{ route('polls.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection