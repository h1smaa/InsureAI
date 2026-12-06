<?php

namespace App\Http\Controllers;

use App\InsuranceKnowledge;
use Illuminate\Http\Request;

class ConsultantController extends Controller
{
    public function index(Request $request, InsuranceKnowledge $knowledge)
    {
        $exchanges = $request->user()->chatExchanges()->latest('id')->simplePaginate(30);

        return view('consultant', [
            'exchanges' => $exchanges,
            'suggestions' => $knowledge->suggestions($exchanges->first()?->context ?? []),
        ]);
    }

    public function send(Request $request, InsuranceKnowledge $knowledge)
    {
        if ($request->has('example')) {
            $request->merge(['question' => $request->input('example')]);
        }
        $data = $request->validate(['question' => ['required', 'string', 'max:300']]);
        $history = $request->user()->chatExchanges();
        $reply = $knowledge->answer($data['question'], $history->latest('id')->first()?->context ?? []);
        $exchange = $history->create([
            'question' => $data['question'],
            'answer' => $reply['answer'],
            'context' => $reply['context'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'question' => $exchange->question,
                'answer' => $exchange->answer,
                'suggestions' => $reply['suggestions'],
            ], 201);
        }

        return redirect()->route('consultant');
    }

    public function clear(Request $request)
    {
        $request->user()->chatExchanges()->delete();

        return redirect()->route('consultant')->with('notice', 'История переписки очищена.');
    }
}
