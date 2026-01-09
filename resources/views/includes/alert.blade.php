@if($alert=session()->pull('alert'))
    <div class="alert alert-success rounded-0 text-center" role="alert">
        {{$alert}}
    </div>
@endif
