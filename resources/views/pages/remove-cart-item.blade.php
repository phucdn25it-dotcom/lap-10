<form method="post" action="{{ route('cart.destroy', $id) }}">
    @csrf
    @method('DELETE')
    <button class="btn btn-link text-danger" type="submit">Xóa</button>
</form>
