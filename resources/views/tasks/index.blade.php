@extends('layouts.main')

@section('page.title','Список задач')


@section('main.content')

    <div class="row">
        <div class="col-12">
            <x-title>
                Список задач
            </x-title>

            @if(empty($tasks))
                <h6>Нет ни одной задачи</h6>
            @else
                <div class="row">
                    @foreach($tasks as $task)
                        <div class="col-12">
                            <x-card>
                                <x-card-body>
                                    <x-posts.tasks :task="$task"/>
                                </x-card-body>
                            </x-card>
                        </div>
                    @endforeach
                </div>
                {{$tasks->links()}}
            @endif
        </div>
    </div>

@endsection
