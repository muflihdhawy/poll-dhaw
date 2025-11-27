<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function index()
    {
        $polls = Poll::withCount('questions')->latest()->get();
        return view('polls.index', compact('polls'));
    }

    public function create()
    {
        return view('polls.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string|max:255',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.options.*' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $poll = Poll::create([
                'user_id' => auth()->id(),
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            foreach ($request->questions as $index => $questionData) {
                $question = Question::create([
                    'poll_id' => $poll->id,
                    'question_text' => $questionData['text'],
                    'order' => $index,
                ]);

                foreach ($questionData['options'] as $optionIndex => $optionText) {
                    // GUNAKAN QUESTIONOPTION - TABLE SUDAH ADA
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'order' => $optionIndex,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('polls.index')->with('success', 'Polling berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan polling: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Poll $poll)
    {
        $poll->load('questions.options');
        return view('polls.show', compact('poll'));
    }

    public function edit(Poll $poll)
    {
        // PERBAIKAN: Load questions dengan options dan pastikan data tersedia
        $poll->load(['questions' => function($query) {
            $query->orderBy('order')->with(['options' => function($q) {
                $q->orderBy('order');
            }]);
        }]);

        // Debug sementara - HAPUS BARIS INI SETELAH BERHASIL
        // dd($poll->toArray());

        return view('polls.edit', compact('poll'));
    }

    public function update(Request $request, Poll $poll)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string|max:255',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.options.*' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $poll->update([
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            $poll->questions()->delete();

            foreach ($request->questions as $index => $questionData) {
                $question = Question::create([
                    'poll_id' => $poll->id,
                    'question_text' => $questionData['text'],
                    'order' => $index,
                ]);

                foreach ($questionData['options'] as $optionIndex => $optionText) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'order' => $optionIndex,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('polls.index')->with('success', 'Polling berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update polling: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Poll $poll)
    {
        $poll->delete();
        return redirect()->route('polls.index')->with('success', 'Polling berhasil dihapus!');
    }

    public function vote(Request $request, Poll $poll)
    {
        return redirect()->route('polls.show', $poll)->with('info', 'Fitur voting sedang dalam pengembangan');
    }

    public function results(Poll $poll)
    {
        $poll->load(['questions.options']);
        
        $results = [];
        $totalVoters = 0;
        
        foreach ($poll->questions as $question) {
            $questionVotes = 0;
            $options = [];
            
            foreach ($question->options as $option) {
                $votes = rand(0, 100);
                $questionVotes += $votes;
                
                $options[] = [
                    'text' => $option->option_text,
                    'votes' => $votes,
                    'percentage' => 0
                ];
            }
            
            foreach ($options as &$option) {
                $option['percentage'] = $questionVotes > 0 ? round(($option['votes'] / $questionVotes) * 100, 2) : 0;
            }
            
            $results[] = [
                'question' => $question->question_text,
                'total_votes' => $questionVotes,
                'options' => $options
            ];
            
            $totalVoters = max($totalVoters, $questionVotes);
        }

        return view('polls.results', compact('poll', 'results', 'totalVoters'));
    }
}