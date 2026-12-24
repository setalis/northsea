const root = document.documentElement
const reduced = matchMedia('(prefers-reduced-motion: reduce)')
const toggle = document.querySelector('.motion-toggle')
const sections = [...document.querySelectorAll('.motion-section')]
const updates = []
let paused = false
try { paused = localStorage.getItem('ns-pause') === 'yes' } catch {}
const enabled = () => !paused && !reduced.matches
const canAnimate = section => enabled() && section.dataset.motion !== 'none'
const ease = 'cubic-bezier(.18,.78,.28,1)'
function animate(section, el, index = 0, from) {
    if (!el || !canAnimate(section) || !el.animate) return
    const initial = {fade: 'none', zoom: 'scale(.94)', rise: 'translateY(23px)'}
    el.animate([from || {opacity:0, transform:initial[section.dataset.motion] || 'none'}, {opacity:1,transform:'none',clipPath:'inset(0)'}],
        {duration:Number(section.dataset.speed)||650, delay:Number(section.dataset.delay)+index*75, easing:ease, fill:'backwards'})
}
function counter(el) {
    const start=performance.now(), value=Number(el.dataset.count)
    function tick(time) {
        const p=Math.max(0,Math.min(1,(time-start)/1050))
        el.textContent = enabled() ? Math.round(value*(1-(1-p)**3)) : value
        if (p<1 && enabled()) requestAnimationFrame(tick)
    }
    requestAnimationFrame(tick)
}
function reveal(section) {
    if(!canAnimate(section)) return
    if(section.querySelector('.hero')) {
        animate(section,section.querySelector('.hero-note'),5,{opacity:0,transform:'translateX(30px)'})
        return
    }
    const blocks=section.querySelectorAll('.tag,.title,.collage,.marks,.track .btn,.track p')
    blocks.forEach((el,i)=>animate(section,el,i,el.matches('.collage')?{clipPath:'inset(0 100% 0 0)'}:undefined))
    if(!blocks.length && !section.querySelector('.card,.ticker')) animate(section,section.firstElementChild)
    section.querySelectorAll('[data-count]').forEach(counter)
}
if ('IntersectionObserver' in window) {
    const observer=new IntersectionObserver(entries=>{
        for(const {target,isIntersecting} of entries){
            if(!isIntersecting) continue
            observer.unobserve(target)
            if(target.matches('.card'))animate(target.closest('.motion-section'),target,Number(target.dataset.order))
            else reveal(target)
        }
    },{rootMargin:'0px 0px -4% 0px'})
    sections.forEach(section=>{
        observer.observe(section)
        section.querySelectorAll('.card').forEach((card,i)=>{
            card.dataset.order=i%4
            observer.observe(card)
        })
    })
}
document.querySelectorAll('.hero').forEach(hero=>{
    const section=hero.closest('.motion-section')
    const copies=[...hero.querySelectorAll('.hero-copy')]
    const images=[...hero.querySelectorAll('.scene')]
    const controls=hero.querySelector('.slide-controls')
    let current=0, clock, hovered=false, seen=true, manual=false
    const pad=n=>String(n).padStart(2,'0')
    function intro(){
        const copy=copies[current]
        animate(section,copy.querySelector('.eyebrow'))
        animate(section,copy.querySelector('h1,h2'),1,{opacity:0,transform:'translateY(20px)',clipPath:'inset(0 0 100% 0)'})
        animate(section,copy.querySelector('p'),3)
        animate(section,copy.querySelector('.btn'),4)
    }
    intro()
    if(!controls) return
    const meter=controls.querySelector('.meter')
    function advance(step) {
        copies[current].classList.remove('active')
        copies[current].inert=true
        images[current].classList.remove('active')
        current=(current+step+copies.length)%copies.length
        copies[current].inert=false
        copies[current].classList.add('active')
        images[current].classList.add('active')
        controls.querySelector('span').textContent=pad(current+1)+' / '+pad(copies.length)
        intro()
        schedule()
    }
    function schedule() {
        clock?.cancel()
        if(!canAnimate(section)||manual||!seen||hovered||document.hidden||controls.dataset.auto!=='1'||hero.matches(':focus-within')||!meter.animate)return
        clock=meter.animate([{transform:'scaleX(0)'},{transform:'scaleX(1)'}],9000)
        clock.onfinish=()=>advance(1)
    }
    controls.querySelectorAll('button').forEach((btn,i)=>btn.onclick=()=>{manual=true;advance(i?1:-1)})
    controls.onmouseenter=()=>{hovered=true;schedule()}
    controls.onmouseleave=()=>{hovered=false;schedule()}
    hero.onfocusin=schedule
    hero.onfocusout=()=>requestAnimationFrame(schedule)
    if('IntersectionObserver' in window)new IntersectionObserver(([entry])=>{seen=entry.isIntersecting;schedule()}).observe(hero)
    document.addEventListener('visibilitychange',schedule)
    updates.push(schedule)
})
function setMotion(){
    root.classList.toggle('still',!enabled())
    if(!enabled()) document.getAnimations?.().filter(a=>a.effect?.target?.closest('.motion-section') && !('animationName' in a)).forEach(a=>a.cancel())
    const ru=root.lang==='ru'
    toggle.hidden=reduced.matches || !document.querySelector('.hero,.ticker,.track')
    toggle.textContent=paused?'▶':'Ⅱ'
    toggle.title=paused?(ru?'Включить анимацию':'Увімкнути анімацію'):(ru?'Пауза анимации':'Пауза анімації')
    toggle.setAttribute('aria-label',toggle.title)
    updates.forEach(fn=>fn())
}
toggle.onclick=()=>{
    paused=!paused
    try {localStorage.setItem('ns-pause',paused?'yes':'no')}catch{}
    setMotion()
}
reduced.addEventListener('change',setMotion)
setMotion()
const header=document.querySelector('header')
const topLink=document.querySelector('.back-up')
addEventListener('resize',()=>requestAnimationFrame(updateScroll))
const track=document.querySelector('.track')
let pending=false
function updateScroll(){
    const max=root.scrollHeight-innerHeight
    const progress=max>0?Math.min(1,scrollY/max):0
    topLink.style.setProperty('--progress',progress*360+'deg')
    header.classList.toggle('stuck',scrollY>90)
    topLink.classList.toggle('floating',innerWidth>900 && scrollY>600 && max-scrollY>220)
    if(track && canAnimate(track.closest('.motion-section')) && innerWidth>900){
        const rect=track.getBoundingClientRect()
        if(rect.top<innerHeight && rect.bottom>0)track.style.setProperty('--shift',(innerHeight/2-rect.top-rect.height/2)*.07+'px')
    }
    pending=false
}
addEventListener('scroll',()=>{if(!pending){pending=true;requestAnimationFrame(updateScroll)}},{passive:true})
updateScroll()


