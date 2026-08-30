<div>
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center gap-3">
            <span class="fw-semibold">ইউজার তালিকা</span>
            <div class="position-relative" style="max-width:280px">
                <input type="search" wire:model.live.debounce.400ms="search"
                       class="form-control form-control-sm" placeholder="নাম বা ইমেইল খুঁজুন...">
                <span wire:loading wire:target="search" class="spinner-border spinner-border-sm position-absolute top-50 end-0 translate-middle-y me-2"></span>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success mb-0 rounded-0">{{ session('status') }}</div>
        @endif

        <div class="table-responsive" wire:loading.class="opacity-50">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>নাম</th>
                        <th>ইমেইল</th>
                        <th>ফোন</th>
                        <th style="width:220px">রোল</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr wire:key="user-{{ $user->id }}">
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '—' }}</td>
                            <td>
                                <select class="form-select form-select-sm"
                                        wire:change="updateRole({{ $user->id }}, $event.target.value)"
                                        @disabled(! auth()->user()->can('users.manage'))>
                                    <option value="">— নির্বাচন করুন —</option>
                                    @foreach ($this->roles as $role)
                                        <option value="{{ $role }}" @selected($user->hasRole($role))>{{ $role }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">কোনো ইউজার পাওয়া যায়নি।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
