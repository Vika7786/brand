@extends('layouts.base')
@section('content')

<div class="text-center text-3xl">{{$catalog->name}}</div>

<main class="w-fit max-w-full mx-auto bg-gray-100 shadow-md rounded-none p-6 md:p-12 my-8">
 <div class="grid grid-cols-[repeat(auto-fit,400px)] justify-center gap-2 max-w-full mx-auto px-4"> 
<div class="col-span-full">
        <p class="text-left text-base text-gray-700 dark:text-gray-300 leading-relaxed mb-2">
            Слайд-шоу — это динамический видеоролик, созданный на основе последовательности статичных изображений (фотографий, графики, рендеров) или коротких видеофрагментов, объединенных общим художественным замыслом, музыкальным сопровождением и монтажными переходами.
 Подготовка и оптимизация исходников (Пре-продакшн)
Перед тем как собрать проект, каждый кадр проходит глубокую ручную обработку:
• Кадрирование и рекомпозиция: Перевод горизонтальных фото в вертикальный формат (для Reels/Shorts) или наоборот без потери ключевых смысловых элементов.
• Цветокоррекция (Color Grading): Приведение разнородных фотографий (снятых на разные телефоны, камеры, при разном освещении) к единой цветовой гамме и контрасту, чтобы ролик смотрелся цельно.
• Реставрация (при необходимости): Программное увеличение разрешения (Upscaling с помощью ИИ), удаление шумов и царапин со старых архивных снимков.
        </p>
    </div>
</div>
<div class="flex flex-wrap justify-center gap-2">


@foreach($catalog->products as $product)
    <!-- Первая карточка -->
    <div class="w-[1000px] shadow-lg rounded-lg overflow-hidden">
<iframe width="100%" height="{{($catalog->url == 'shorts')?800:500}}px" src="{{$product->video}}"></iframe>
        <div class="p-4">
            
            
            <div class="mt-4">
              <!-- Контейнер для списка цен -->
<div class="space-y-1 mb-3">
    <p class="text-gray-700">Создание слайд-шоу (до 50 фотографий) — 40,00 руб.</p>
    <p class="text-gray-700">Создание слайд-шоу (до 80 фотографий) — 50,00 руб.</p>
    <p class="text-gray-700">Создание слайд-шоу (до 100 фотографий) — 60,00 руб.</p>
    <p class="text-gray-700">Создание слайд-шоу по индивидуальному сценарию заказчика — 120,00 руб.</p>
</div>

<!-- Дополнительная информация -->
<p class="text-gray-700">Разрешение Full HD. Хронометраж: любой</p>
            </div>
            <div class="mt-4">
                <p class="font-semibold">Срок реализации:</p>
                <p class="text-gray-700">1-3 дня</p>
            </div>
            <a href="#" class="block w-full mt-6 py-2 text-center text-white uppercase font-semibold tracking-widest bg-yellow-500 hover:bg-yellow-600 rounded-md">В корзину</a>
        </div>
    </div>

@endforeach




</div>

</main>






@endsection