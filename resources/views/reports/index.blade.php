@extends('layouts.app')

@php $fullBleed = true; @endphp

@section('title', 'My Reports')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="mx-auto w-full max-w-6xl px-4 py-8 lg:py-10">

    {{-- Header --}}
    <div class="mb-6">
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">My reports</h1>
      <p class="mt-1 text-sm text-slate-600">View the status of reports you've submitted.</p>
    </div>

    @if(session('success'))
      <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
        <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <div class="text-sm leading-6">{{ session('success') }}</div>
      </div>
    @endif

    @if($reports->isEmpty())
      <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-700 ring-1 ring-slate-200">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-900">No reports yet</p>
        <p class="mt-1 text-sm text-slate-600">When you submit a report, it will appear here.</p>
      </div>
    @else
      <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
              <tr>
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Submitted</th>
                <th class="px-6 py-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
              @foreach($reports as $report)
                @php
                  $status = $report->status ?? 'pending';
                  $statusBadge = match ($status) {
                    'resolved' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
                    'investigating' => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200',
                    'dismissed' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
                    default => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
                  };
                @endphp
                <tr class="hover:bg-slate-50">
                  <td class="px-6 py-4 font-semibold text-slate-900">#{{ $report->id }}</td>
                  <td class="px-6 py-4 text-slate-700">
                    {{ ucfirst(str_replace('_', ' ', $report->category ?? 'other')) }}
                  </td>
                  <td class="px-6 py-4">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge }}">
                      {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 text-slate-700">
                    {{ optional($report->created_at)->format('d M Y') ?? '—' }}
                  </td>
                  <td class="px-6 py-4 text-right">
                    <a href="{{ route('reports.show', $report) }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                      View
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      @if($reports->hasPages())
        <div class="mt-6">
          {{ $reports->links() }}
        </div>
      @endif
    @endif

  </div>
</div>
@endsection
