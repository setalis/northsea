@switch($kind)
@case('factory')
<section class="wrap plant-section">
<div class="collage">
<img class="plant" src="{{!empty($d['photo'])?'/storage/'.$d['photo']:'/assets/imgFactory/factory1.jpg'}}" alt="Dordrecht" loading="lazy">
<img class="lab" src="/assets/imgSite/laboratory1.jpg" loading="lazy" alt="">
<svg class="seal" viewBox="0 0 120 120" aria-hidden="true">
<defs><path id="ring-{{$loop->index}}" d="M60 60m-44 0a44 44 0 1 1 88 0a44 44 0 1 1-88 0"/></defs>
<text><textPath href="#ring-{{$loop->index}}" textLength="274">NORTH SEA • LUBRICANTS • DORDRECHT • </textPath></text>
<path d="M60 28c-9 17-22 27-22 41a22 22 0 0 0 44 0C82 55 69 45 60 28Z" fill="#003269"/>
<path d="M46 70q1 11 12 13" stroke="#ffd300" fill="none" stroke-width="3"/>
</svg>
</div>
<div><span class="tag">{{$t('Про компанію','О компании')}}</span>
<h2 class="title">{{$d['heading']}}</h2><p>{{$d['text']??''}}</p>
<a class="btn blue" href="{{$prefix}}/about">{{$t('Про виробництво','О производстве')}} <i>↗</i></a></div>
</section>
@break
@case('numbers')
@php($counts=\App\Models\Entry::visible()->where('locale',$ru?'ru':'uk')->groupBy('type')->selectRaw('type,count(*) as total')->pluck('total','type'))
<section class="wrap numbers">
@foreach(['product'=>['product',$t('Продуктів','Продуктов')],'category'=>['product',$t('Категорій','Категорий')],'article'=>['articles',$t('Статей','Статей')]] as $type=>$number)
<a href="{{$prefix}}/{{$number[0]}}"><b data-count="{{$counts[$type]??0}}">{{$counts[$type]??0}}</b><span>{{$number[1]}}</span></a>
@endforeach
</section>
@break
@case('brands')
<div class="ticker">
@for($copy=0;$copy<2;$copy++)
<div @if($copy) aria-hidden="true" @endif>
@foreach(explode(',',$d['lines']) as $line)<span>{{trim($line)}}</span>@endforeach
</div>
@endfor
</div>
@break
@case('approvals')
<section class="wrap approvals">
<div><span class="tag">OEM</span><h2 class="title">{{$d['heading']}}</h2>
<p>{{$d['text']??''}}</p>
<div class="flex gap-5 flex-wrap items-center"><a class="btn" href="{{$prefix}}/advisor">{{$advisor}}<i>↗</i></a>
<a class="font-bold" href="{{$prefix}}/certificates">{{$t('Сертифікати','Сертификаты')}} →</a></div></div>
<a class="marks" href="{{$prefix}}/certificates">
@foreach(['bmw/bmw'=>'BMW','mercedes/mb'=>'Mercedes-Benz','vw/vw'=>'Volkswagen','volvo/volvo'=>'Volvo','man/man'=>'MAN','ge/ge'=>'GE'] as $src=>$alt)
<div><img loading="lazy" src="/assets/certif/{{$src}}logo.png" alt="{{$alt}}"></div>
@endforeach
</a></section>
@break
@case('racing')
<section class="track">
<img class="track-photo" loading="lazy" src="{{!empty($d['photo'])?'/storage/'.$d['photo']:'/assets/imgSportGT4-6/14.jpg'}}" alt="">
<div class="wrap"><span class="eyebrow">{{$nav['autosport']}}</span>
<h2 class="title">{{$d['heading']}}</h2><p>{{$d['text']??''}}</p>
<a class="btn" href="{{$prefix}}/autosport">{{$t('Усі репортажі','Все репортажи')}}<i>↗</i></a>
</div>
<span aria-hidden="true" class="outline-text">MOTORSPORT</span>
</section>
@break
@endswitch
