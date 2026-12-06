<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InsuranceController extends Controller
{
    public function calculator(Request $request)
    {
        $type = $request->query('type');

        return view('calculator', [
            'type' => is_string($type) && array_key_exists($type, config('insurance')) ? $type : 'auto',
        ]);
    }

    public function quote(Request $request)
    {
        $quote = $this->calculate($request);

        return view('calculator', ['type' => $quote['type'], 'quote' => $quote]);
    }

    public function store(Request $request)
    {
        $request->user()->applications()->create($this->calculate($request));

        return redirect()->route('dashboard')->with('notice', 'Заявка сохранена.');
    }

    public function dashboard(Request $request)
    {
        return view('account.dashboard', [
            'applications' => $request->user()->applications()->latest('id')->simplePaginate(10),
        ]);
    }

    private function calculate(Request $request): array
    {
        $types = config('insurance');
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys($types))],
            'amount' => ['required', 'integer', 'between:10000,10000000'],
            'months' => ['required', 'integer', 'between:1,12'],
        ]);
        $data['premium'] = (int) round($data['amount'] * $types[$data['type']]['rate'] * $data['months'] / 12000);

        return $data;
    }
}

