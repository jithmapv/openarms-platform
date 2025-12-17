@extends('layouts.admin')

@section('title', 'Admin - Reports & Moderation')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $typeBadge = 'bg-gray-100 text-gray-700 ring-1 ring-gray-200';
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Moderation</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">
            Reports & Moderation
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Review user reports and manage platform safety.
        </p>
    </div>
</div>

{{-- Success message --}}
@if(session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        {{ session('success') }}
    </div>
@endif

{{-- Active Reports --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm mb-8 overflow-hidden">
    <div class="border-b border-gray-200 px-5 py-4">
        <h2 class="text-base font-semibold text-gray-900">Active Reports</h2>
        <p class="mt-1 text-sm text-gray-500">
            Reports that require review or action.
        </p>
    </div>

    @if($activeReports->isEmpty())
        <div class="p-12 text-center text-sm text-gray-500">
            No active reports at the moment.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Reporter</th>
                        <th class="px-6 py-3">Reported User</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($activeReports as $report)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                #{{ $report->id }}
                            </td>

                            <td class="px-6 py-4 text-gray-900">
                                {{ $report->reporter->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-900">
                                {{ $report->reportedUser->name }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $typeBadge }}">
                                    {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $report->created_at->format('M j, Y') }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.reports.show', $report) }}"
                                   class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2
                                          text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                    Review
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $activeReports->links() }}
        </div>
    @endif
</div>

{{-- Resolved Reports --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <div class="border-b border-gray-200 px-5 py-4">
        <h2 class="text-base font-semibold text-gray-900">Resolved Reports</h2>
        <p class="mt-1 text-sm text-gray-500">
            Previously reviewed and closed reports.
        </p>
    </div>

    @if($resolvedReports->isEmpty())
        <div class="p-12 text-center text-sm text-gray-500">
            No resolved reports yet.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Reporter</th>
                        <th class="px-6 py-3">Reported User</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Resolved At</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($resolvedReports as $report)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                #{{ $report->id }}
                            </td>

                            <td class="px-6 py-4 text-gray-900">
                                {{ $report->reporter->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-900">
                                {{ $report->reportedUser->name }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $typeBadge }}">
                                    {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ optional($report->resolved_at)->format('M j, Y') }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.reports.show', $report) }}"
                                   class="text-sm font-semibold text-gray-600 hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $resolvedReports->links() }}
        </div>
    @endif
</div>
@endsection
