<section class="relative overflow-hidden bg-white mt-24 ">
    <div class="relative mx-auto">
        <!-- Carousel Wrapper -->
        <div id="carousel" class="relative w-full overflow-hidden shadow-lg">
            <!-- Slides -->
            <div class="carousel-slides flex transition-transform duration-700 ease-in-out">
                <div class="carousel-slide min-w-full">
                    <img src="/image/lv-carousel-1.jpg" class="w-full h-[600px] object-cover" alt="Slide 1">
                </div>
                <div class="carousel-slide min-w-full">
                    <img src="/image/lv-highlights-2.jpg" class="w-full h-[600px] object-cover" alt="Slide 2">
                </div>
                <div class="carousel-slide min-w-full">
                    <img src="/image/lv-highlights-3.jpg" class="w-full h-[600px] object-cover" alt="Slide 3">
                </div>
            </div>

            <!-- Controls -->
            {{-- <button id="prev" class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-white text-gray-800 p-2 rounded-full shadow hover:bg-gray-100 z-10">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="next" class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-white text-gray-800 p-2 rounded-full shadow hover:bg-gray-100 z-10">
                <i class="fas fa-chevron-right"></i>
            </button> --}}

            <!-- Indicators -->
            <div class="absolute bottom-5 left-1/2 transform -translate-x-1/2 flex space-x-2">
                <button class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-600" data-slide="0"></button>
                <button class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-600" data-slide="1"></button>
                <button class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-600" data-slide="2"></button>
            </div>
        </div>
    </div>
</section>


<script>
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('[data-slide]');
    const slideContainer = document.querySelector('.carousel-slides');
    const prevBtn = document.getElementById('prev');
    const nextBtn = document.getElementById('next');

    let currentSlide = 0;

    function showSlide(index) {
        currentSlide = index;
        slideContainer.style.transform = `translateX(-${index * 100}%)`;

        indicators.forEach((btn, i) => {
            btn.classList.toggle('bg-gray-800', i === index);
            btn.classList.toggle('bg-gray-300', i !== index);
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }

    indicators.forEach((btn, index) => {
        btn.addEventListener('click', () => showSlide(index));
    });

    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);

    // Auto slide
    setInterval(nextSlide, 5000);

    // Init
    showSlide(0);
</script>
