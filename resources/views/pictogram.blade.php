@php
$symbols=[
'passenger-car-motor-oil'=>'M6 39V27l7-4 7-12h23l9 12 6 4v12h-6M37 39H24M15 23h35M31 12v11M7 29h7m36 0h7 M24 39a7 7 0 1 1-14 0 7 7 0 0 1 14 0 M52 39a7 7 0 1 1-14 0 7 7 0 0 1 14 0',
'heavy-duty-engine-oil'=>'M4 39V10h34v29H23M38 19h12l10 13v7h-4M45 20v10h13M4 39h5M38 39h4M23 39a7 7 0 1 1-14 0 7 7 0 0 1 14 0M56 39a7 7 0 1 1-14 0 7 7 0 0 1 14 0',
'agricultural-oil'=>'M30 34a13 13 0 1 1-26 0 13 13 0 0 1 26 0M21 34a4 4 0 1 1-8 0 4 4 0 0 1 8 0M59 39a8 8 0 1 1-16 0 8 8 0 0 1 16 0M30 38h13M16 21V8h15l5 14h18v8M12 8h22M46 22V12',
'boat-oil'=>'M5 26h54L47 39H17ZM15 26l6-12h21l7 12M31 14V6M5 45q6-5 13 0t14 0 14 0 13 0M29 20h5',
'motorbike-oil'=>'M23 36a9 9 0 1 1-18 0 9 9 0 1 1 18 0M60 36a9 9 0 1 1-18 0 9 9 0 1 1 18 0M51 36 39 9h-8M44 20H25L14 36h18L44 20M25 20l7 16M8 16l17 4',
'industrial-oil'=>'M6 45V24L21 15V25L36 15V25L46 20L48 6H55L58 45ZM14 34H20M29 34H35M44 34H50',
'antifreeze'=>'M32 4v44M13 15l38 22M13 37l38-22M25 8l7 7 7-7M25 44l7-7 7 7M14 24l9-3-2-9M43 40l-2-9 9-3M14 28l9 3-2 9M43 12l-2 9 9 3',
'brake-fluid'=>'M52 26a20 20 0 1 1-40 0 20 20 0 1 1 40 0M32 15v12m0 8v1M10 10q-12 16 0 32M54 10q12 16 0 32',
'automotive-gear-oil'=>'M12 9v34M32 9v34M52 9v17H12M8 8h8M28 8h8M48 8h8M8 44h8M28 44h8',
'automatic-transmission-fluid'=>'M49 26a17 17 0 1 1-34 0 17 17 0 1 1 34 0M26 33l6-15 6 15m-10-5h8M8 22A24 24 0 0 1 48 8M56 30A24 24 0 0 1 16 44',
'hand-cleaner'=>'M20 47V22l6-6h12l6 6v25ZM32 16V6M24 6h20l6 5M26 32h12m-6-6v12',
'grease'=>'M9 21h46v24H9ZM7 15h50v6H7ZM20 33h24',
'hydraulic-oil'=>'M32 4C27 13 15 23 15 31a17 17 0 1 0 34 0C49 23 37 13 32 4ZM23 31q0 8 8 9',
];
@endphp
<svg viewBox="0 0 64 52" width="68" height="56" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="{{$symbols[$key]??$symbols['hydraulic-oil']}}"/></svg>
