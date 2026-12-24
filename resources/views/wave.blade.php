<svg class="tide" aria-hidden="true" viewBox="0 0 1200 190" preserveAspectRatio="none" fill="none">
@for($j=0;$j<9;$j++)
<path stroke="currentColor" d="M-50 {{40+$j*10}} C260 {{250-$j*6}} 345 {{-90+$j*23}} 610 {{90+$j*7}} S930 {{170-$j*30}} 1300 {{35+$j*12}}"/>
@endfor
</svg>
