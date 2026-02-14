<table class="table table-hover table-borderless">
    <thead>
        <tr>
            <th>SL</th>
            @foreach($fields as $field)
            <th>{{ ucfirst(str_replace('_', ' ', $field)) }}</th>
            @endforeach
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            @foreach($fields as $field)
            <td>{{ $item->$field }}</td>
            @endforeach
            <td>
                <span class="badge bg-{{ $item->status ? 'success' : 'danger' }}">
                    {{ $item->status ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td>
                <button class="btn btn-sm btn-outline-primary edit-btn"
                    data-id="{{ $item->id }}"
                    data-model="{{ $model }}"
                    data-status="{{ $item->status ?? 1 }}"
                    @foreach($fields as $field)
                    data-{{ $field }}="{{ $item->$field }}"
                    @endforeach
                    @if(!empty($extraFields))
                    @foreach($extraFields as $ef)
                    data-{{ $ef['name'] }}="{{ $item->{$ef['name']} ?? '' }}"
                    @endforeach
                    @endif>
                    <i class="fi fi-sr-pencil"></i>
                </button>

                <button class="btn btn-sm btn-outline-danger delete-btn"
                    data-id="{{ $item->id }}"
                    data-model="{{ $model }}"
                    @foreach($fields as $field)
                    data-{{ $field }}="{{ $item->$field }}"
                    @endforeach
                    @if(!empty($extraFields))
                    @foreach($extraFields as $ef)
                    data-{{ $ef['name'] }}="{{ $item->{$ef['name']} ?? '' }}"
                    @endforeach
                    @endif>
                    <i class="fi fi-rr-trash"></i>
                </button>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="{{ count($fields) + 3 }}" class="text-center py-4">No records found</td>
        </tr>
        @endforelse
    </tbody>
</table>