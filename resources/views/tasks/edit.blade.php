@extends('layouts.card_base')

@section('page.title','Редактирование')

@section('card.content')
    <x-card>
        <x-card-header>
            <x-card-title>
                Редактирование
            </x-card-title>

            <x-slot name="right">
                <a href="{{route('tasks.show',$task->id)}}"> Отмена </a>
            </x-slot>
        </x-card-header>

        <x-card-body>
            <x-form action="{{route('tasks.update',$task->id)}}" method="PUT">

                <x-form-item class="mb-3">
                    <x-label>Заголовок</x-label>
                    <x-input name="title" value="{{$task->title ?? ''}}" class="form-control" autofocus/>
                    <x-error name="title"/>
                </x-form-item>

                <x-form-item class="mb-3">
                    <x-label>Описание задачи</x-label>
                    <x-textarea name="description" >
                        {{$task->description ?? ''}}
                    </x-textarea>
                    <x-error name="description"/>
                </x-form-item>

                <x-form-item class="mb-3">
                    <x-checkbox name="status" :checked="$task->status ? true : false">
                        Задача выполнена
                    </x-checkbox>
                </x-form-item>

                <x-button type="submit" size="sm">
                    Создать
                </x-button>

            </x-form>

        </x-card-body>
    </x-card>
@endsection
