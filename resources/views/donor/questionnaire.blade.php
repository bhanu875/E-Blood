@extends('layouts.app')
@section('title', 'Health Questionnaire')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">📋 Pre-Donation Health Check</h1><p class="text-dark-400 text-sm mt-1">Please answer these questions honestly. Your safety and the recipient's safety is our priority.</p></div>
    <div class="glass rounded-2xl p-8 animate-scale-in border-t-4 border-blood-500">
        <form method="POST" action="{{ route('donor.questionnaire.submit') }}" class="space-y-6">
            @csrf
            
            @php
            $questions = [
                'feeling_ill' => 'Are you currently feeling ill, or have you had a fever, cold, or flu in the last 48 hours?',
                'antibiotics' => 'Are you currently taking any antibiotics or have you finished a course within the last 7 days?',
                'tattoos' => 'Have you had a tattoo, piercing, or acupuncture in the last 6 months?',
                'travel' => 'Have you traveled to a malaria-endemic region in the last 3 months?',
            ];
            @endphp

            <div class="space-y-5">
                @foreach($questions as $key => $q)
                <div class="p-4 rounded-xl bg-dark-900/30 border border-white/5">
                    <p class="text-sm font-semibold mb-3">{{ $q }}</p>
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="{{ $key }}" value="yes" class="peer sr-only" required>
                            <div class="px-4 py-2.5 rounded-lg border border-white/10 text-center peer-checked:bg-blood-500/10 peer-checked:border-blood-500 peer-checked:text-blood-400 transition-all text-sm font-medium hover:bg-white/5">Yes</div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="{{ $key }}" value="no" class="peer sr-only" required>
                            <div class="px-4 py-2.5 rounded-lg border border-white/10 text-center peer-checked:bg-emerald-500/10 peer-checked:border-emerald-500 peer-checked:text-emerald-400 transition-all text-sm font-medium hover:bg-white/5">No</div>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-500/5 border border-amber-500/20">
                <i class="fas fa-exclamation-circle text-amber-400 mt-0.5"></i>
                <p class="text-xs text-dark-300">By submitting this form, I declare that my answers are truthful and accurate. I understand that providing false information can endanger a patient's life.</p>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-check mr-2"></i>Submit & Verify Eligibility</button>
        </form>
    </div>
</div>
@endsection
