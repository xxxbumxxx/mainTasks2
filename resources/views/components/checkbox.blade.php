@php($id=Str::uuid())

<div class="form-check">
    <input type="hidden" name="status" value="0">
    <input class="form-check-input" {{$attributes->merge([
    'value'=>1,
    'checked'=>false,
])}} type="checkbox"  id="{{$id}}">

    <label class="form-check-label" for="{{$id}}">
        {{$slot}}
    </label>
</div>
