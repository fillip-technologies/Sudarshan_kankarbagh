<nav class="fixed top-0 left-0 w-full bg-white border-b border-gray-200 z-50">
    <div class="container mx-auto lg:px-14 py-4 ">
        <div class="flex items-center justify-between">
            <!-- Logo + Text -->
            <a href="/" class="flex items-center space-x-2 whitespace-nowrap">
                <img src="/image/LVS_logo.png" alt="Logo" class="h-16 w-auto" />
                <img src="/image/lv.jpg" alt="Logo" class="h-16 w-auto" />

                {{-- <span class="text-2xl  text-[#0045B5]">SUDARSHAN CENTRAL SCHOOL</span> --}}
            </a>

            <!-- Mobile Toggle Button -->
            <button id="menu-toggle" type="button"
                class="lg:hidden text-gray-700 hover:text-[#0045B5] focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <!-- Navbar Links -->
            <div id="nav-menu" class="hidden lg:flex items-center space-x-8">
                <a href="#" class="text-gray-800 hover:text-[#0045B5]">Home</a>

                <!-- About Us Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('dropdown-about')"
                        class="flex items-center space-x-1 text-gray-800 hover:text-[#0045B5] focus:outline-none cursor-pointer">
                        <span>About Us</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="dropdown-about"
                        class="dropdown-menu hidden absolute rounded-xl lg:shadow-lg lg:bg-white top-full w-max mt-3 z-50">
                        <ul class="py-2">
                            <li><a class="block px-6 py-2 hover:bg-gray-100 text-gray-900" href="/about-school">About School</a>
                            </li>
                            <li><a class="block px-6 py-2 hover:bg-gray-100 text-gray-900" href="#">Saved
                                    Files</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Academic Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('dropdown-academic')"
                        class="flex items-center space-x-1 text-gray-800 hover:text-[#0045B5] focus:outline-none cursor-pointer">
                        <span>Academic</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="dropdown-academic"
                        class="dropdown-menu hidden absolute rounded-xl lg:shadow-lg lg:bg-white top-full w-max mt-3 z-50">
                        <ul class="py-2">
                            <li><a class="block px-6 py-2 hover:bg-gray-100 text-gray-900" href="#">Curriculum</a>
                            </li>
                            <li><a class="block px-6 py-2 hover:bg-gray-100 text-gray-900" href="#">Exams</a></li>
                        </ul>
                    </div>
                </div>


                <a href="#" class="text-gray-800 hover:text-[#0045B5]">Facilities</a>
                {{-- <a href="#" class="text-gray-800 hover:text-[#0045B5]">Admission</a> --}}
                <!-- Admission Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('dropdown-admission')"
                        class="flex items-center space-x-1 text-gray-800 hover:text-[#0045B5] focus:outline-none cursor-pointer">
                        <span>Admission</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="dropdown-admission"
                        class="dropdown-menu hidden absolute rounded-xl lg:shadow-lg lg:bg-white top-full w-max mt-3 z-50">
                        <ul class="py-2">
                            <li><a class="block px-6 py-2 hover:bg-gray-100 text-gray-900" href="/admission-overview">Admission Overview</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <a href="/gallery" class="text-gray-800 hover:text-[#0045B5]">Gallery</a>

                <!-- Contact Button -->
                <a href="/contact"
                    class="ml-4 px-4 py-2 bg-[#0045B5] text-white rounded hover:bg-[#2c167adc] transition-all">
                    Enquiry Now
                </a>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mt-4 hidden lg:hidden space-y-4">
            <a href="#" class="block text-gray-800 hover:text-[#0045B5]">Home</a>
            <a href="#" class="block text-gray-800 hover:text-[#0045B5]">About Us</a>
            <a href="#" class="block text-gray-800 hover:text-[#0045B5]">Academic</a>
            <a href="#" class="block text-gray-800 hover:text-[#0045B5]">Facilities</a>
            <a href="#" class="block text-gray-800 hover:text-[#0045B5]">Admission</a>
            <a href="/gallery" class="block text-gray-800 hover:text-[#0045B5]">Gallery</a>
            <a href="/contact" class="block text-white bg-[#0045B5] px-4 py-2 rounded text-center">Enquiry Now</a>
        </div>
    </div>
</nav>

<script>
    // Toggle mobile menu
    document.getElementById('menu-toggle').addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });
</script>

<script>
    function toggleDropdown(id) {
        const dropdown = document.getElementById(id);

        // Close all other dropdowns first
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu.id !== id) {
                menu.classList.add('hidden');
            }
        });

        // Toggle the current dropdown
        dropdown.classList.toggle('hidden');
    }

    // Optional: Close all dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        const isDropdownButton = event.target.closest("button[onclick^='toggleDropdown']");
        const isInsideDropdown = event.target.closest(".dropdown-menu");

        if (!isDropdownButton && !isInsideDropdown) {
            document.querySelectorAll(".dropdown-menu").forEach(menu => {
                menu.classList.add("hidden");
            });
        }
    });
</script>
