@if($errors->any())
    <div class="alert alert-danger small p-2">
        <ui class="mb-0">
            @foreach($errors->all() as $message)
                <li>
                    {{$message}}
                </li>
            @endforeach
        </ui>
    </div>
@endif
