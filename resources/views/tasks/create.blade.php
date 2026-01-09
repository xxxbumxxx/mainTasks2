@extends('layouts.card_base')

@section('page.title','Новая задача')

@section('card.content')
    <x-card>
        <x-card-header>
            <x-card-title>
                Новая задача
            </x-card-title>

            <x-slot name="right">
                <a href="{{route('tasks')}}"> Отмена </a>
            </x-slot>
        </x-card-header>

        <x-card-body>

            <x-form action="{{route('tasks.store')}}" method="POST">

                <x-form-item class="mb-3">
                    <x-label>Заголовок</x-label>
                    <x-input name="title" class="form-control" autofocus/>
                    <x-error name="title"/>
                </x-form-item>

                <x-form-item class="mb-3">
                    <x-label>Описание задачи</x-label>
                    <x-textarea name="description"  />
                    <x-error name="description"/>
                </x-form-item>

                <x-form-item class="mb-3">
                    <x-checkbox name="status" :checked="false">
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
