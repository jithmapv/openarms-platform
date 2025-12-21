@extends('layouts.app')

@php
  $fullBleed = true;

  $status = $report->status ?? 'pending';

  $statusBadge = match ($status) {
    'resolved' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
    'investigating' => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200',
    'dismissed' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
    default => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
  };
@endphp

@section('title', 'Report #'.$report->id)

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div class="min-w-0">
        <a href="{{ route('reports.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
          Back to my reports
        </a>

        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
          Report #{{ $report->id }}
        </h1>
        <p class="mt-1 text-sm text-slate-600">Submitted {{ optional($report->created_at)->diffForHumans() ?? '—' }}</p>
      </div>

      <div class="shrink-0">
        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusBadge }}">
          {{ ucfirst(str_replace('_', ' ', $status)) }}
        </span>
      </div>
    </div>

    {{-- Details --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
          <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Category</p>
          <p class="mt-1 text-sm font-semibold text-slate-900">
            {{ ucfirst(str_replace('_', ' ', $report->category ?? 'other')) }}
          </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
          <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last updated</p>
          <p class="mt-1 text-sm font-semibold text-slate-900">
            {{ optional($report->updated_at)->format('d M Y · h:i A') ?? '—' }}
          </p>
        </div>
      </div>

      <div class="mt-6">
        <p class="text-sm font-semibold text-slate-900">Description</p>
        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $report->description }}</p>
      </div>

      @if(!empty($report->evidence_path))
        <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
          <p class="text-sm font-semibold text-slate-900">Attachment</p>
          <a href="{{ Storage::url($report->evidence_path) }}"
             class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 9.828a4 4 0 00-5.656-5.656L5.757 10.757a6 6 0 108.486 8.486L20.5 13"/>
            </svg>
            View attachment
          </a>
        </div>
      @endif
    </div>

    {{-- Admin response --}}
    @if(!empty($report->resolution_notes) && in_array($status, ['resolved','dismissed'], true))
      <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">Admin response</h2>
        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $report->resolution_notes }}</p>
      </div>
    @endif

    {{-- Tip --}}
    <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
      <div class="flex items-start gap-3">
        <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
          </svg>
        </div>
        <p class="text-sm leading-6">
          <span class="font-bold">Note:</span> Reports are reviewed in order. If this is urgent, use crisis support resources.
        </p>
      </div>
    </div>

  </div>
</div>
@endsection
