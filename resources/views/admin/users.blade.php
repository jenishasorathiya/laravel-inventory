@extends('layouts.main')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h2>Users</h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Index</th>
                        <th class="d-none d-md-table-cell">Name</th>
                        <th>Email</th>
                        <th class="d-none d-md-table-cell">Role</th>
                        <th class="text-center" style="width: 70px;">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        @if($user->role->name != 'admin')
                        <tr>
                            <td> {{ $loop->iteration }} </td>

                            <td class="d-none d-md-table-cell">
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>
                                <span class="text-muted">{{ $user->email }}</span>
                            </td>

                            <td class="d-none d-md-table-cell">
                                <span class="text-muted">{{ $user->role->name }}</span>
                            </td>

                            {{-- Status --}}
                            <td class="text-center">
                                <form action="{{ route('users.toggle', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <div class="form-check form-switch m-0">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                                name="is_active"
                                                onchange="this.form.submit()"
                                                {{ $user->is_active ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endif

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection