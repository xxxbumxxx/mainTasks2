<textarea {{$attributes->class([
    'form-control',
])->merge([
    'type'=>'text',
])}}>{{$slot}}</textarea>
