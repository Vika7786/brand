@extends('layouts.base')
@section('content')

<div class="text-center mt-10 text-3xl">{{$product->name}}</div>
 
 
    <!-- Первая карточка -->
     <div class="py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row -mx-4">
            <div class="md:flex-1 px-4">
                <div class="h-[460px] rounded-lg bg-gray-300 dark:bg-gray-700 mb-4">
                    <img class="w-full h-full object-cover" src="{{asset('storage/'.$product->picture)}}" alt="Product Image">
                </div>
                
            </div>
            <div class="md:flex-1 px-4">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">{{$product->name}}</h2>
                            <h3 class="text-lg font-semibold mb-2">
                <a href="/product/{{$product->id}}">{{$product->name}}</a>
            </h3>
            <span class="text-right block text-base font-bold text-green-600">от 6.00 ₽</span>

            <div class="mt-4">
                <p class="font-semibold">Состав:</p>
                <p class="text-gray-700">{!!$product->description!!}</p>
            </div>
            <div class="mt-4">
                <p class="font-semibold">Срок хранения:</p>
                <p class="text-gray-700">2 года</p>
            </div>
            
            <a href="#" class="block w-full mt-6 py-2 text-center text-white uppercase font-semibold tracking-widest bg-yellow-500 hover:bg-yellow-600 rounded-md">В корзину</a>
                <div class="flex mb-4">
                   
                    
                </div>
                
              
              
            </div>
        </div>
    </div>
</div>

    <div class="w-full rounded-lg overflow-hidden flex flex-wrap justify-center gap-2">
<iframe width="80%" height="615" src="{{$product->video}}"></iframe> 

    </div>
 
 
 







@endsection