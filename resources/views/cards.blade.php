<div class="{{count($rows)===1?'single-result':''}} grid sm:grid-cols-2 {{in_array($rows->first()?->type,['news','sport','article'])?'lg:grid-cols-3':'lg:grid-cols-4'}} gap-5">
@forelse($rows as $row)
@php
$story=in_array($row->type,['article','sport','news']);
$cover=$row->cover();
if(!$cover && $story && preg_match('~src="(/assets/[^"]+)"~',$row->body??'',$photo))$cover=$photo[1];
$label=match($row->type){'article'=>$nav['articles'],'news'=>$t('Новини','Новости'),'sport'=>'Автоспорт',default=>''};
@endphp
<a class="card {{$story?'story':$row->type}}" href="{{$row->link()}}">
@if($story)
@if($cover)<img loading="lazy" src="{{$cover}}" alt="">@else<div class="editorial-art"><b>NS</b><em>North Sea Lubricants</em></div>@endif
<small>{{$label}}　/　{{max(1,(int)ceil(mb_strlen(strip_tags($row->body??''))/1100))}} {{$t('хв','мин')}}</small>
@elseif($row->type==='category')
<div class="category-mark">@include('pictogram',['key'=>basename($row->path)])<span>{{sprintf('%02d',$loop->iteration)}}</span></div>
@elseif($cover)
<div class="shelf"><img loading="lazy" src="{{$cover}}" alt="">@if($row->grade)<strong>SAE {{$row->grade}}</strong>@endif</div>
@endif
<h3>{{ $row->type==='category'?Str::ucfirst(mb_strtolower($row->title)):$row->title }}</h3>
@if($story)<p>{{Str::limit($row->description?:strip_tags($row->body??''),120)}}</p>@endif
<div class="card-link">{{$story?$t('Читати','Читать'):($row->type==='category'?$nav['product']:$t('Детальніше','Подробнее'))}}<span class="arrow">↗</span></div>
</a>
@empty<p>{{$t('Нічого не знайдено','Ничего не найдено')}}</p>@endforelse</div>

