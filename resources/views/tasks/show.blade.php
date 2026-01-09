@extends('layouts.main')

@section('page.title',$task->title)

@section('main.content')

    <x-title>
        {{$task->title}}
    </x-title>
    <x-card>
        <x-card-body>
            <div>
                <div class="mb-3">
                    {{$task->description}}
                </div>

                <h2 class="h6 mb-0">Статус:</h2>
                @if($task->status)
                    <p class="text-success">Выполнена</p>
                @else
                    <p class="text-warning">В процессе</p>
                @endif



                <div>
                    <a href=" {{route('tasks.edit',$task->id)}} ">Редактировать</a>
                </div>
                <a href="{{route('tasks')}}">Назад</a>
                <a href="{{route('tasks.delete',$task->id)}}">Удалить</a>


            </div>
        </x-card-body>
    </x-card>

@endsection


