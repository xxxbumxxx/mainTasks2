@props(['color'=>'primary','size'=>''])
<div>
    <button {{$attributes->class([
    "btn btn-{$color}",($size ? "btn-{$size}" : ''),
])->merge([
    'type'=>'button',
])}} >
        {{$slot}}
    </button>
</div>
