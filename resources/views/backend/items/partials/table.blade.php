<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name }}</td>
            <td>
                <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-warning btn-sm"> Edit</a>
                <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this item?')"> Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" class="text-center">No items found.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {!! $items->links() !!}
</div>
