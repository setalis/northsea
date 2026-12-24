@php
$t=fn($uk,$rus)=>$ru?$rus:$uk;
$nav=['product'=>$t('Продукція','Продукция'),'about'=>'Про North Sea','certificates'=>$t('Документи','Документы'),'articles'=>$t('Статті','Статьи'),'autosport'=>'Автоспорт','contacts'=>$t('Контакти','Контакты')];
$search=$t('Пошук','Поиск');
$buy=$t('Купити','Купить');
$advisor=$t('Підібрати оливу','Подобрать масло');
$uri='/'.($path=='home'?'':$path);
@endphp
<!doctype html><html lang="{{ $ru?'ru':'uk' }}"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $page?->title??$search }} · North Sea Lubricants</title>
<meta name="description" content="{{ $page?->description }}">
<link rel="canonical" href="{{ url($prefix.$uri) }}">
<link rel="alternate" hreflang="uk" href="{{url($uri)}}"><link rel="alternate" hreflang="ru" href="{{url('/ru'.$uri)}}">
<link rel="icon" href="/logo.svg">
@vite(['resources/css/app.css','resources/js/app.js'])
</head><body id="top">
<div class="contact-bar"><div class="wrap flex gap-6 items-center justify-between"><a href="tel:+380676200879">☎　+38 (067) 620 08 79</a><a class="hidden md:block" href="mailto:tig.northsea@gmail.com">✉　tig.northsea@gmail.com</a><a class="hidden lg:block" href="{{$prefix}}/contacts">{{$t('Київ, вул. Зрошувальна 7','Киев, ул. Оросительная 7')}}</a><span class="hidden sm:block">◷　Пн – Пт　08:30 – 17:00</span><a href="{{($ru?'':'/ru').$uri}}">{{$ru?'Українська':'Русский'}} ⌄</a></div></div>
<header>
<div class="wrap flex items-center justify-between gap-4 py-4">
<a href="{{$prefix}}/"><img src="/logo.svg" width="165" alt="North Sea Lubricants"></a>
<nav class="hidden lg:flex gap-6">@foreach($nav as $key=>$label)<a @if($path===$key || ($key==="product" && str_starts_with($path,"product/"))) aria-current="page" @endif href="{{$prefix}}/{{$key}}">{{$label}}</a>@endforeach</nav>
<div class="flex items-center gap-4">
<button class="motion-toggle" hidden aria-label="{{$t('Пауза анімації','Пауза анимации')}}" title="{{$t('Пауза анімації','Пауза анимации')}}">Ⅱ</button>
<a aria-label="{{$search}}" href="{{$prefix}}/search"><svg width="23" height="23" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none"><circle cx="10" cy="10" r="7"/><path d="m15 15 7 7"/></svg></a>

<a class="btn blue purchase" href="https://zavgar.ua">{{$buy}} <i>↗</i></a>
<details class="lg:hidden"><summary aria-label="Menu" class="cursor-pointer list-none text-2xl">☰</summary><nav class="absolute top-full text-blue-950 inset-x-0 z-20 bg-white flex flex-col gap-5 p-7 shadow-xl">@foreach($nav as $key=>$label)<a @if($path===$key || ($key==="product" && str_starts_with($path,"product/"))) aria-current="page" @endif href="{{$prefix}}/{{$key}}">{{$label}}</a>@endforeach<a href="{{$prefix}}/advisor">{{$advisor}}</a><a href="https://zavgar.ua">{{$buy}}</a></nav></details>
</div></div></header>
<main>
@if($path!='home')
@include('intro')
@if($items)
<div class="wrap results">
<form class="filters">
<label><svg width="21" height="21" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none"><circle cx="10" cy="10" r="7"/><path d="m15 15 7 7"/></svg>
<input type="search" name="q" aria-label="{{$search}}" placeholder="{{$page?$t('Назва або специфікація','Название или спецификация'):$search}}…" value="{{$q}}"></label>
@if($grades)<select aria-label="SAE" name="grade"><option value="">{{$t('В’язкість','Вязкость')}} SAE</option>@foreach($grades as $g)<option @selected($grade==$g)>{{$g}}</option>@endforeach</select>@endif
<button class="btn blue">{{$search}} <i>→</i></button>
@if($q || $grade)<a href="{{$prefix.$uri}}">{{$t('Скинути','Сбросить')}} ×</a>@endif
</form>
<div class="results-count">{{$t('Знайдено','Найдено')}} <b>{{$items->total()}}</b></div>
@include('cards',['rows'=>$items])
<div class="mt-8">{{$items->links()}}</div>
</div>
@endif
@endif
@if($page?->body)
<article class="wrap prose mt-8" id="overview">{!! str($page->body)->sanitizeHtml() !!}</article>
@endif
@if($page?->technical)
<section class="wrap prose mt-6" id="technical">{!! str($page->technical)->sanitizeHtml() !!}</section>
@endif
@foreach($page?->blocks??[] as $block)
@php($d=$block['data']??[])
@continue($d['hidden']??false)
<div class="motion-section" data-motion="{{$d['motion']??'rise'}}" data-speed="{{$d['duration']??650}}" data-delay="{{$d['delay']??0}}">
@switch($block['type'])
@case('factory')
@case('numbers')
@case('brands')
@case('approvals')
@case('racing')
@include('feature',['kind'=>$block['type']])
@break
@case('hero')
@include('hero')
@break
@case('feed')
<section class="wrap collection feed-{{$d['kind']}}">
@if(!empty($d['heading']))<div class="flex justify-between items-end gap-3 mb-6"><div><small class="tag">{{['category'=>$t('За типом техніки','По типу техники'),'product'=>'North Sea Lubricants','news'=>$t('Події','События'),'article'=>$t('Корисні матеріали','Полезные материалы')][$d['kind']]??'North Sea'}}</small><h2 class="title">{{$d['heading']}}</h2></div>
<a class="font-bold text-blue-800" href="{{$prefix}}/{{['category'=>'product','product'=>'product','article'=>'articles','news'=>'news','sport'=>'autosport'][$d['kind']]??''}}">{{$t('Усі','Все')}} →</a></div>@endif
@include('cards',['rows'=>$feed($d['kind'],$d['limit'])])
</section>
@break
@case('advisor')
<div class="wrap mt-8"><a class="btn" href="https://northsealubricants.lubricantadvisor.com/" target="_blank">{{$advisor}} ↗</a><iframe class="w-full h-[80vh] mt-6" title="{{$advisor}}" src="https://northsealubricants.lubricantadvisor.com/"></iframe></div>
@break
@default
<section class="wrap prose mt-8">
@if(!empty($d['heading']))<h2>{{$d['heading']}}</h2>@endif
@if(!empty($d['photos']))
<div class="grid gap-5 sm:grid-cols-3">@foreach($d['photos'] as $photo)<a href="/storage/{{$photo}}"><img loading="lazy" src="/storage/{{$photo}}" alt="{{$d['heading']??''}}"></a>@endforeach</div>
@endif
@foreach($d['questions']??[] as $faq)
<details class="border-b border-slate-200 py-4"><summary class="cursor-pointer font-bold">{{$faq['question']}}</summary><p>{{$faq['answer']}}</p></details>
@endforeach
@if(!empty($d['pdf']))<a href="/storage/{{$d['pdf']}}" class="btn">PDF ↓</a>@endif
@if(!empty($d['photo']))<img src="/storage/{{$d['photo']}}" alt="">@endif
@if(!empty($d['body'])){!! str($d['body'])->sanitizeHtml() !!}@endif
@if(!empty($d['text']))<p class="whitespace-pre-line">{{$d['text']}}</p>@endif
@if(!empty($d['url']))<a class="btn" href="{{$d['url']}}">{{$d['label']}}</a>@endif
</section>
@endswitch
</div>
@endforeach
@if($path==="contacts")<iframe class="wrap block h-96 mt-8" loading="lazy" title="Map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3594.2550710165515!2d30.682509818480593!3d50.43137932606316!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xfc23297fd5949644!2z0J7QntCeICLQotCY0JMi!5e0!3m2!1sru!2sua!4v1490947040824"></iframe>@endif
@if($page?->type==='product')
@php($related=\App\Models\Product::visible()->where('category_id',$page->category_id)->whereKeyNot($page->id)->ordered()->limit(4)->get())
@if($related->isNotEmpty())
<section class="wrap collection"><h2 class="title mb-8">{{$t('У цій категорії','В этой категории')}}</h2>@include('cards',['rows'=>$related])</section>
@endif
@endif
</main>

<footer class="mt-20 py-12">
@include('wave')
<div class="wrap footer-main"><a href="{{$prefix}}/"><img width="165" src="/logo.svg" alt="North Sea"></a>
<nav>@foreach($nav as $key=>$label)<a href="{{$prefix}}/{{$key}}">{{$label}}</a>@endforeach</nav>
<a class="back-up" href="#top" aria-label="{{$t('Угору','Наверх')}}">↑</a></div><div class="wrap flex flex-wrap justify-between gap-7">
<div><b>© {{date('Y')}} North Sea Lubricants</b><p>{{$t('ТОВ «Т.І.Г.» · Київ, вул. Зрошувальна 7','ООО «Т.И.Г.» · Киев, ул. Оросительная 7')}}</p></div>
<div class="grid gap-2"><a href="{{$prefix}}/news">{{$t('Новини','Новости')}}</a><a href="{{$prefix}}/vacancies">{{$t('Вакансії','Вакансии')}}</a><a href="{{$prefix}}/advisor">{{$advisor}}</a></div>
<div class="grid gap-2"><a href="tel:+380676200879">+38 (067) 620 08 79</a><a href="mailto:tig.northsea@gmail.com">tig.northsea@gmail.com</a><a href="https://www.instagram.com/zavgar_nsl">Instagram ↗</a></div>
</div></footer></body></html>











