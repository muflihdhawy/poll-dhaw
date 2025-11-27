@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Hasil Polling: {{ $poll->title }}</h4>
                    @if($poll->description)
                        <p class="text-muted mb-0">{{ $poll->description }}</p>
                    @endif
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Status:</strong> 
                                <span class="badge bg-{{ $poll->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ $poll->status == 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </div>
                            <div class="col-md-6 text-end">
                                <strong>Total Responden:</strong> {{ $totalVoters }}
                            </div>
                        </div>
                    </div>

                    @foreach($results as $result)
                    <div class="mb-5">
                        <h5>{{ $loop->iteration }}. {{ $result['question'] }}</h5>
                        <p class="text-muted">Total Votes: {{ $result['total_votes'] }}</p>
                        
                        @foreach($result['options'] as $option)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $option['text'] }}</span>
                                <span>{{ $option['votes'] }} votes ({{ $option['percentage'] }}%)</span>
                            </div>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $option['percentage'] }}%;" 
                                     aria-valuenow="{{ $option['percentage'] }}" 
                                     aria-valuemin="0" aria-valuemax="100">
                                    {{ $option['percentage'] }}%
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <hr>
                    @endforeach

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('polls.show', $poll) }}" class="btn btn-primary">Vote Lagi</a>
                        <a href="{{ route('polls.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection