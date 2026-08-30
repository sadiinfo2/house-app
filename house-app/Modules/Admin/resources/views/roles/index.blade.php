@extends('admin::layouts.admin')

@section('title', 'রোল')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">রোল তালিকা</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>রোল</th>
                    <th>ইউজার সংখ্যা</th>
                    <th>পারমিশন সংখ্যা</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr>
                        <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $role->name }}</span></td>
                        <td>{{ $role->users_count }}</td>
                        <td>{{ $role->permissions_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
