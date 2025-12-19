@extends('layouts.admin')

@section('title', 'Admin - Refunds')

@section('content')
    <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-slate-900">Refunds</h1>
            <p class="mt-1 text-sm text-slate-600">Payments that have been refunded.</p>
        </div>

        @if(($refunds ?? collect())->count() === 0)
            <div class="rounded-xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">No refunds</h3>
                <p class="mt-1 text-sm text-slate-600">There are no refunded payments yet.</p>
            </div>
        @else
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Payment ID</th>
                                <th class="px-5 py-3">User</th>
                                <th class="px-5 py-3 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach($refunds as $payment)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        {{ optional($payment->refunded_at)->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap font-medium text-slate-900">
                                        {{ $payment->id }}
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        {{ $payment->user->name ?? '—' }}
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-right font-semibold text-slate-900">
                                        ${{ number_format($payment->amount, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(method_exists($refunds, 'links'))
                    <div class="border-t border-slate-200 bg-slate-50 px-5 py-4">
                        {{ $refunds->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
