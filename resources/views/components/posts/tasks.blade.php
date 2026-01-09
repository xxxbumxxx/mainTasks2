<h2 class="h6">
    <a href="{{route('tasks.show',$task->id)}}">
        {{$task->title}}
    </a>
</h2>
<div class="small text-muted">
    {{$task->updated_at}}
</div>
