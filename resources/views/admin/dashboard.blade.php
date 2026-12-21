@extends('layouts.admin')

@section('title', 'Admin Dashboard - Trademarkapply')

@section('headscript')
@vite('resources/js/admin.js')
@endsection

@section('content')
<div class="wrap max-w-7xl space-y-8 py-8 md:py-10">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="t-section">Leads</h1>
            <p class="mt-1 muted">Form submissions from the website, newest first.</p>
        </div>
        <button type="button" data-open-modal="createModal" class="btn btn-action">
            <i class="fa-solid fa-plus text-sm" aria-hidden="true"></i> Add lead
        </button>
    </div>

    @include('partials.alerts')

    {{-- Key numbers --}}
    <dl class="panel grid divide-y divide-rule sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        @foreach([
            ['All submissions', $totalLeads, 'text-ink'],
            ['Received today', $todayLeads, 'text-ink'],
            ['Waiting for a call', $pendingLeads, $pendingLeads > 0 ? 'text-saffron-deep' : 'text-seal'],
        ] as [$label, $value, $color])
            <div class="p-6">
                <dt class="text-[0.9375rem] text-ink-soft">{{ $label }}</dt>
                <dd class="mt-2 font-display text-4xl font-bold {{ $color }}">{{ number_format($value) }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Charts --}}
    <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section class="panel p-6">
            <h2 class="t-sub">Submissions, last 7 days</h2>
            @if($leadsByDate->isEmpty())
                <p class="mt-6 rounded-lg bg-paper p-6 text-center muted">No submissions in the last 7 days. New leads will show here as they arrive.</p>
            @else
                <div class="relative mt-4 h-72"><canvas id="dateChart" aria-label="Submissions per day over the last 7 days" role="img"></canvas></div>
            @endif
        </section>
        <section class="panel p-6">
            <h2 class="t-sub">Top states</h2>
            @if($leadsByState->isEmpty())
                <p class="mt-6 rounded-lg bg-paper p-6 text-center muted">No submissions yet, so there are no states to compare.</p>
            @else
                <div class="relative mt-4 h-72"><canvas id="stateChart" aria-label="Share of submissions by state, top 5" role="img"></canvas></div>
            @endif
        </section>
    </div>

    {{-- Leads table --}}
    <section class="panel overflow-hidden">
        <div class="flex items-center justify-between gap-4 border-b border-rule p-5">
            <h2 class="t-sub">Recent submissions</h2>
            <span class="text-sm text-ink-soft">{{ $leads->total() }} in total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Applicant</th>
                        <th scope="col">Service</th>
                        <th scope="col">Phone</th>
                        <th scope="col">State</th>
                        <th scope="col">Received</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td class="font-semibold text-ink">{{ $lead->name }}</td>
                            <td class="text-ink-soft">{{ \App\Models\Lead::CATEGORIES[$lead->category] ?? ($lead->category ?: 'Not set') }}</td>
                            <td><a href="tel:{{ $lead->phone }}" class="link whitespace-nowrap">{{ $lead->phone }}</a></td>
                            <td class="text-ink-soft">{{ $lead->state }}</td>
                            <td class="whitespace-nowrap text-ink-soft">{{ $lead->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <form action="{{ route('admin.leads.toggle', $lead->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        title="{{ $lead->is_contacted ? 'Mark as not called' : 'Mark as called' }}"
                                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1 text-sm font-semibold transition-colors {{ $lead->is_contacted ? 'bg-seal-wash text-seal hover:bg-seal/20' : 'bg-saffron-wash text-saffron-deep hover:bg-saffron/30' }}">
                                        @if($lead->is_contacted)
                                            <i class="fa-solid fa-check text-xs" aria-hidden="true"></i> Called
                                        @else
                                            <i class="fa-regular fa-clock text-xs" aria-hidden="true"></i> Not called yet
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <button type="button"
                                        data-open-modal="editModal" data-lead="{{ json_encode($lead->only(['id', 'category', 'name', 'phone', 'state'])) }}"
                                        class="icon-btn" title="Edit lead" aria-label="Edit {{ $lead->name }}">
                                        <i class="fa-solid fa-pen text-xs" aria-hidden="true"></i>
                                    </button>
                                    <form action="{{ route('admin.leads.destroy', $lead->id) }}" method="POST" data-confirm="Delete this lead? This cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete lead" aria-label="Delete {{ $lead->name }}">
                                            <i class="fa-solid fa-trash text-xs" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center">
                                <p class="font-semibold text-ink">No submissions yet</p>
                                <p class="mt-1 muted">Leads from the website forms appear here. You can also add one by hand.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leads->hasPages())
            <div class="border-t border-rule bg-paper p-4">
                {{ $leads->links() }}
            </div>
        @endif
    </section>

    {{-- Admin users --}}
    <section class="panel overflow-hidden">
        <div class="flex flex-col gap-3 border-b border-rule p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="t-sub">Admin accounts</h2>
                <p class="mt-0.5 text-sm text-ink-soft">Everyone listed here can sign in and manage all leads.</p>
            </div>
            <button type="button" data-open-modal="createUserModal" class="btn btn-ink px-4 py-2 text-[0.9375rem]">
                <i class="fa-solid fa-user-plus text-sm" aria-hidden="true"></i> Add admin
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Added</th>
                        <th scope="col" class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="font-semibold text-ink">
                                {{ $user->name }}
                                @if(auth()->id() === $user->id)
                                    <span class="ml-2 rounded-full bg-paper-deep px-2 py-0.5 text-xs font-semibold text-ink-soft">You</span>
                                @endif
                            </td>
                            <td class="text-ink-soft">{{ $user->email }}</td>
                            <td class="whitespace-nowrap text-ink-soft">{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="flex justify-end">
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" data-confirm="Remove admin access for {{ $user->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn icon-btn-danger" title="Remove admin" aria-label="Remove admin access for {{ $user->name }}">
                                                <i class="fa-solid fa-user-minus text-xs" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-sm text-ink-faint">Signed in</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Dialogs --}}
<x-modal id="createModal" title="Add a lead">
    <form action="{{ route('admin.leads.store') }}" method="POST" class="mt-5 space-y-4">
        @csrf
        @include('admin.partials.lead-fields', ['prefix' => 'create'])
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-close-modal class="btn btn-line">Cancel</button>
            <button type="submit" class="btn btn-action">Save lead</button>
        </div>
    </form>
</x-modal>

<x-modal id="editModal" title="Edit lead">
    <form id="editForm" method="POST" data-base-action="{{ url('/admin/leads') }}" class="mt-5 space-y-4">
        @csrf
        @method('PUT')
        @include('admin.partials.lead-fields', ['prefix' => 'edit'])
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-close-modal class="btn btn-line">Cancel</button>
            <button type="submit" class="btn btn-ink">Save changes</button>
        </div>
    </form>
</x-modal>

<x-modal id="createUserModal" title="Add an admin" intro="This person will be able to sign in and manage all leads and admins.">
    <form action="{{ route('admin.users.store') }}" method="POST" class="mt-5 space-y-4">
        @csrf
        <div>
            <label for="user_name" class="field-label">Full name</label>
            <input id="user_name" type="text" name="name" required class="field">
        </div>
        <div>
            <label for="user_email" class="field-label">Email address</label>
            <input id="user_email" type="email" name="email" required autocomplete="off" class="field">
        </div>
        <div>
            <label for="user_password" class="field-label">Password</label>
            <input id="user_password" type="password" name="password" required minlength="10" autocomplete="new-password" placeholder="At least 10 characters, letters and numbers" class="field">
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-close-modal class="btn btn-line">Cancel</button>
            <button type="submit" class="btn btn-action">Add admin</button>
        </div>
    </form>
</x-modal>

<script type="application/json" id="chart-data">@json(['byDate' => $leadsByDate, 'byState' => $leadsByState])</script>
@endsection
