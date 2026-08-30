<div class="modal fade" id="{{ $modalId }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ $action }}">
                @csrf
                @if ($floor) @method('PUT') @endif
                <div class="modal-header">
                    <h5 class="modal-title">{{ $floor ? __('floor.edit_floor') : __('property.add_floor') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('floor.floor_name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ $floor->name ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('floor.floor_number') }} <span class="text-danger">*</span></label>
                        <input type="number" name="floor_number" class="form-control" value="{{ $floor->floor_number ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('common.description') }}</label>
                        <textarea name="description" rows="2" class="form-control">{{ $floor->description ?? '' }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">{{ __('common.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="active" @selected(($floor->status ?? 'active') === 'active')>{{ __('property.status.active') }}</option>
                            <option value="inactive" @selected(($floor->status ?? '') === 'inactive')>{{ __('property.status.inactive') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
