<section class="hero">
@php
$scenes=['oils'=>'/assets/imgArticle/1/1.png','plant'=>'/assets/imgFactory/factory1.jpg','race'=>'/assets/imgSportGT4-6/11.jpg'];
$slides=array_merge([['heading'=>$d['heading'],'photo'=>$d['photo']??null,'text'=>$d['text']??'','scene'=>'race','target'=>'product','label'=>$t('Каталог продукції','Каталог продукции')]],$d['slides']??[]);
@endphp
@foreach($slides as $slide)
<img class="scene {{$loop->first?'active':''}}" src="{{!empty($slide['photo'])?'/storage/'.$slide['photo']:$scenes[$slide['scene']??'oils']}}" alt="" fetchpriority="{{$loop->first?'high':'low'}}">
@endforeach
@include('wave')
<div class="wrap relative">
<div class="slide-stack">
@foreach($slides as $slide)
<div class="hero-copy {{$loop->first?'active':''}}" @if(!$loop->first) inert @endif>
<span class="eyebrow">North Sea Lubricants</span>
@if($loop->first)<h1>{{$slide['heading']}}</h1>@else<h2>{{$slide['heading']}}</h2>@endif
<p>{{$slide['text']??''}}</p>
<a class="btn" href="{{$prefix}}/{{ltrim($slide['target'],'/')}}">{{$slide['label']}}<i>↗</i></a>
</div>
@endforeach
</div>
@if(count($slides)>1)
<div class="slide-controls" data-auto="{{(int)($d['autoplay']??false)}}">
<button aria-label="{{$t('Попередній слайд','Предыдущий слайд')}}">←</button>
<span>01 / {{sprintf('%02d',count($slides))}}</span><div class="meter"></div>
<button aria-label="{{$t('Наступний слайд','Следующий слайд')}}">→</button>
</div>
@endif
<a class="hero-note" href="{{$prefix}}/advisor">
<svg width="86" height="86" viewBox="0 0 80 80" fill="none" stroke="#ffd300" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
<path d="M32 16h18M41 16v10M24 26h26l13-9 9 3-22 23H27L15 30H8v-7h10l6 6zM69 30c-6 9-7 12-7 15a7 7 0 0 0 14 0c0-3-2-7-7-15Z"/>
<circle cx="27" cy="56" r="13"/><path d="m36 66 9 9m-24-19 4 4 8-8"/>
</svg>
<span>{{$advisor}} ↗</span>
<small>{{$t('За маркою та моделлю автомобіля','По марке и модели автомобиля')}}</small>
</a>
</div>
</section>






