
<style>
    /* ================= Hero Banner ================= */
.hero {
    position: relative;
    min-height: 70vh; /* height adjust कर सकते हैं */
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
}

/* Background Image */
.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: var(--hero-bg) center/cover no-repeat;
    z-index: -2;
    filter: brightness(0.75); /* हल्का dark effect */
    transition: transform 0.5s ease;
}

/* Overlay */
.hero .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: -1;
}

/* Hero Content */
.hero__content {
    max-width: 800px;
    padding: 0 20px;
    z-index: 2;
}

.hero__eyebrow {
    display: block;
    font-size: 1.2rem;
    font-weight: 600;
    color: #ffd700; /* golden highlight */
    margin-bottom: 10px;
    letter-spacing: 1px;
}

.hero__title {
    font-size: 3rem;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 20px;
    text-shadow: 0 2px 8px rgba(0,0,0,0.4);
}

.hero__subtitle {
    font-size: 1.2rem;
    line-height: 1.6;
    color: #f0f0f0;
    max-width: 600px;
    margin: 0 auto;
}

/* Hover zoom effect on background */
.hero:hover::before {
    transform: scale(1.05);
}

/* Responsive */
@media (max-width: 992px) {
    .hero__title {
        font-size: 2.5rem;
    }
    .hero__subtitle {
        font-size: 1.1rem;
    }
}

@media (max-width: 768px) {
    .hero {
        min-height: 55vh;
    }
    .hero__title {
        font-size: 2rem;
    }
    .hero__subtitle {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .hero {
        min-height: 50vh;
        padding: 0 10px;
    }
    .hero__title {
        font-size: 1.5rem;
    }
    .hero__subtitle {
        font-size: 0.9rem;
    }
    .hero__eyebrow {
        font-size: 1rem;
    }
}

</style>
<section class="hero hero-section" 
    style="--hero-bg: url('{{ $service && $service->image 
        ? asset('storage/' . $service->image) 
        : asset('assets/default-hero.jpg') }}')">
    <div class="overlay"></div>
    <div class="hero__content">
      <span class="hero__eyebrow">Professional Cleaning</span>
      <h1 class="hero__title">{{ $service->title ?? 'Default Service' }}</h1>
      <p class="hero__subtitle">
        @if($service)
          @foreach(['point1','point2','point3','point4'] as $point)
            @if(!empty($service->$point))
               {{ $service->$point }}<br>
            @endif
          @endforeach
        @else
          Full house, kitchen, bathroom, sofa—expert cleaners, safe products, and on-time service at fair prices.
        @endif
      </p>
    </div>
</section>


