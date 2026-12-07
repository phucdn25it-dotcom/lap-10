@php
    $fieldId = $entry?->id ?? 'new';
    $wasSubmitted = (string) old('form_id') === (string) $fieldId;
@endphp
<form method="post" action="{{ $entry ? route('admin.taxonomies.update', [$type, $entry]) : route('admin.taxonomies.store', $type) }}">
    @csrf
    @if ($entry) @method('PATCH') @endif
    <input type="hidden" name="form_id" value="{{ $fieldId }}">
    <div class="row">
        <div class="form-group col-sm-4">
            <label for="name-{{ $fieldId }}">Tên</label>
            <input class="form-control" id="name-{{ $fieldId }}" name="name" value="{{ $wasSubmitted ? old('name') : $entry?->name }}" required maxlength="120">
        </div>
        <div class="form-group col-sm-4">
            <label for="slug-{{ $fieldId }}">Slug</label>
            <input class="form-control" id="slug-{{ $fieldId }}" name="slug" value="{{ $wasSubmitted ? old('slug') : $entry?->slug }}" maxlength="140">
        </div>
        <div class="form-group col-sm-4">
            <label for="visible-{{ $fieldId }}">Trạng thái</label>
            <select class="form-control" id="visible-{{ $fieldId }}" name="visible">
                <option value="1" @selected($wasSubmitted ? old('visible') == 1 : ($entry?->visible ?? true))>Hiển thị</option>
                <option value="0" @selected($wasSubmitted ? old('visible') == 0 : ($entry && !$entry->visible))>Ẩn</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="description-{{ $fieldId }}">Mô tả</label>
        <textarea class="form-control" id="description-{{ $fieldId }}" name="description" maxlength="2000">{{ $wasSubmitted ? old('description') : $entry?->description }}</textarea>
    </div>
    <div class="form-group"><button class="btn btn-primary" type="submit">{{ $entry ? 'Cập nhật' : 'Thêm' }}</button></div>
</form>
