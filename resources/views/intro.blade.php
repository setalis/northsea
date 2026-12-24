@php
$isProduct=$page?->type==='product';
$parent=match($page?->type){'article'=>'articles','sport'=>'autosport','news'=>'news','category','product'=>'product',default=>null};
$heading=$page?->title??$search;
if(in_array($page?->type,['category','page']) && mb_strtoupper($heading)===$heading)$heading=Str::ucfirst(mb_strtolower($heading));
$background=match($parent??$path){
'product'=>'imgArticle/1/1.png','articles'=>'imgArticle/2/1.png','autosport','news'=>'imgSportGT4-6/11.jpg',default=>'imgFactory/factory3.jpg'};
@endphp
<section class="inside {{$isProduct?'detail-head':''}}" style="--scene:url('/assets/{{$background}}')">
<div class="wrap">
<nav class="crumbs"><a href="{{$prefix}}/">North Sea</a>
@if($parent)<a href="{{$prefix}}/{{$parent}}">{{$nav[$parent]??$t('Новини','Новости')}}</a>@endif
@if($isProduct)<a href="{{$prefix}}/{{dirname($path)}}">{{Str::ucfirst(mb_strtolower(\App\Models\Category::find($page->category_id)?->title??''))}}</a>
@else<span>{{Str::limit($heading,58)}}</span>@endif</nav>
@if(!$isProduct)<h1 class="title">{{$heading}}</h1>@endif
</div>
</section>
@if($isProduct)
<section class="wrap showcase">
<div class="packshot">@if($page->cover())<img src="{{$page->cover()}}" alt="{{$heading}}">@endif</div>
<div>
<span class="tag">North Sea Lubricants</span>
<h1 class="title">{{$heading}}</h1>
@if($page->grade)<strong class="grade">SAE {{$page->grade}}</strong>@endif
<p>{{$page->description}}</p>
<div class="flex flex-wrap gap-3 mt-6">
<a class="btn" href="{{$page->buy?:'https://zavgar.ua'}}">{{$buy}}<i>↗</i></a>
<a class="btn blue" href="{{$prefix}}/advisor">{{$advisor}}</a>
</div>
@if($page->tds)<a class="tds" href="{{$page->tds}}"><b>PDF</b> {{$t('Технічний паспорт','Технический паспорт')}} · TDS ↓</a>@endif
</div>
</section>
<nav class="wrap jumps"><a href="#overview">{{$t('Опис','Описание')}}</a>@if($page->technical)<a href="#technical">Характеристики ↓</a>@endif</nav>
@elseif($page?->cover() && !$items)
<img class="wrap mt-8 rounded-xl max-h-96 object-cover" src="{{$page->cover()}}" alt="">
@endif
