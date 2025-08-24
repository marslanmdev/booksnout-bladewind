@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <div class="space-y-8">

        <section class="bg-blue-600 text-white py-20 rounded-lg shadow-md text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to BooksNout</h1>
            <p class="text-lg md:text-xl mb-6">Explore a wide range of books and enhance your knowledge.</p>
            <x-bladewind::button color="white" text-color="blue-600" size="small" onclick="window.location.href='#'">Get
                Started</x-bladewind::button>
        </section>

        <div class="grid grid-cols-1 gap-6">

            <x-bladewind::card>
                <x-slot name="title">Welcome</x-slot>
                <p>This is the homepage using Bladewind UI components.</p>
            </x-bladewind::card>

            <x-bladewind::button onclick="showModal('example-modal')">Open Modal</x-bladewind::button>

            <x-bladewind::modal name="example-modal" title="Hello World">
                <p>This is a sample modal content.</p>
            </x-bladewind::modal>

        </div>
        <x-bladewind::modal name="example-modal" title="Hello World">
            <p>This is a sample modal content.</p>
        </x-bladewind::modal>
    </div>
@endsection
