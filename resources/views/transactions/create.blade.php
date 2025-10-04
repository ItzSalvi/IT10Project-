@extends('layouts.app')

@section('content')
<div class="container-responsive py-responsive-lg">
    <div class="max-w-responsive-sm mx-auto">
        <div class="mb-responsive-md">
            <h1 class="text-responsive-2xl font-bold text-earth-800">Add New Transaction</h1>
            <p class="mt-2 text-responsive-sm text-eco-600">Record your bottle deposit to earn points</p>
        </div>

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 p-responsive-sm rounded-responsive mb-responsive-sm text-responsive-sm">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('transactions.store') }}" id="transaction-form">
            @csrf
            <!-- Hidden input to store number of bottles -->
            <input type="hidden" name="total_bottles" id="total_bottles" >

            <div class="mt-4 p-responsive-sm bg-eco-50 border border-eco-200 rounded-responsive text-center">
                <p class="text-base sm:text-lg font-semibold" id="transaction-status">
                    Waiting for bottles...
                </p>
                <p class="mt-2 text-sm sm:text-base text-earth-700">
                    User: <span id="userName">-</span>
                </p>
            </div>

            <div class="mt-4 text-center">
                <p class="text-xs sm:text-sm text-eco-600">
                    Points per bottle: <span class="font-semibold">{{ $pointsPerBottle }}</span>
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 mt-4 sm:mt-6">
                <a href="{{ route('transactions.index') }}"
                    class="btn-eco-outline text-center order-2 sm:order-1">
                    Cancel
                </a>
                <button type="submit"
                    class="btn-eco-primary order-1 sm:order-2">
                    Record Transaction
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusText = document.getElementById('transaction-status');
    const totalBottlesInput = document.getElementById('total_bottles');
    const userNameSpan = document.getElementById('userName');
    const pointsPerBottle = {{ $pointsPerBottle }};

    async function fetchCurrentPoints() {
        try {
            const res = await fetch('/api/session-status', {
                credentials: 'same-origin'
            });
            const data = await res.json();
            console.log("Fetched:", data); // for debugging

            if (data.logged_in) {
                const bottles = data.current_bottles || 0;
                const totalPoints = data.points || 0;

                statusText.textContent = `Bottles: ${bottles} | Points: ${totalPoints}`;
                totalBottlesInput.value = bottles;
                userNameSpan.textContent = data.user_name;
            } else {
                statusText.textContent = 'No user logged in';
                totalBottlesInput.value = 0;
                userNameSpan.textContent = '-';
            }
        } catch (err) {
            console.error('Error fetching points:', err);
        }
    }

    fetchCurrentPoints(); // run immediately
    setInterval(fetchCurrentPoints, 1000); // then keep polling
});
</script>

@endsection