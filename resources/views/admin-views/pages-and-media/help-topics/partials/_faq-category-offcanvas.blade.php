<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCategory">
    <div class="offcanvas-header">
        <h2>{{ translate('FAQ_Categories') }}</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

        <form action="{{ route('admin.helpTopic.category.store') }}" method="post" id="categoryForm">
            @csrf
            <input type="hidden" name="id" id="category_id">

            <div class="mb-3">
                <label class="form-label">{{ translate('Category_Name') }}</label>
                <input type="text" name="name" id="category_name"
                       class="form-control"
                       placeholder="{{ translate('Enter_category_name') }}"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                {{ translate('Save') }}
            </button>
        </form>

        <hr>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Category') }}</th>
                    <th class="text-center">{{ translate('Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $key => $category)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary"
                                    onclick="editCategory({{ $category->id }}, '{{ $category->name }}')">
                                <i class="fi fi-sr-pencil"></i>
                            </button>

                            <a href="{{ route('admin.helpTopic.category.delete', $category->id) }}"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete category?')">
                                <i class="fi fi-rr-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
