@extends('backend.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-content wrapper">
        <div class="container-fluid">
            <div class="row">
                <!-- Users Card -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm rounded-2xl p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>Total Users</h5>
                                <h2>{{ $totalUsers }}</h2>
                            </div>
                            <i class="las la-users la-3x text-primary"></i>
                        </div>
                        <small>Active: {{ $activeUsers }}</small>
                    </div>
                </div>

                <!-- Contacts Card -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm rounded-2xl p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>Total Contacts</h5>
                                <h2>{{ $totalContacts }}</h2>
                            </div>
                            <i class="las la-address-book la-3x text-success"></i>
                        </div>
                        <small>Active: {{ $activeContacts }}</small>
                    </div>
                </div>

                <!-- Settings Card -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm rounded-2xl p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>System Settings</h5>
                                <h2>{{ $settingsCount }}</h2>
                            </div>
                            <i class="las la-cogs la-3x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Contacts Table -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm rounded-2xl p-3">
                        <h5 class="mb-3">Recent Contacts</h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentContacts as $contact)
                                    <tr>
                                        <td>{{ $contact->name }}</td>
                                        <td>{{ $contact->phone_number }}</td>
                                        <td>{{ ucfirst($contact->status) }}</td>
                                        <td>{{ $contact->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No contacts found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
