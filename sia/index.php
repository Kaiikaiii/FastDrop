<?php
// Load products from JSON file
$products = json_decode(file_get_contents('products.json'), true);
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>FastDrop</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <style>
        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#f2690d",
                        "background-light": "#f8f7f5",
                        "background-dark": "#181411",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-[#181411] dark:text-background-light">
<div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">

    <!-- Header -->
    <header class="flex items-center justify-between border-b border-[#f5f2f0] dark:border-background-dark px-4 sm:px-6 lg:px-10 py-3">
        <div class="flex items-center gap-4 text-[#181411] dark:text-white">
            <div class="size-6 text-primary">
                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path d="M6 6H42L36 24L42 42H6L12 24L6 6Z" fill="currentColor"/></svg>
            </div>
            <h2 class="text-xl font-bold">FastDrop</h2>
        </div>

        <nav class="hidden md:flex items-center gap-9">
            <a href="#" class="hover:text-primary">Shop</a>
            <a href="#" class="hover:text-primary">About</a>
            <a href="#" class="hover:text-primary">Contact</a>
        </nav>

        <div class="flex items-center gap-4 sm:gap-6">
            <label class="hidden sm:flex flex-col min-w-40 !h-10 max-w-64">
                <div class="flex w-full items-stretch rounded-lg h-full">
                    <div class="text-[#8a7160] flex bg-[#f5f2f0] items-center justify-center pl-4 rounded-l-lg">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input class="form-input w-full rounded-r-lg bg-[#f5f2f0] px-4" placeholder="Search" />
                </div>
            </label>
            <button class="flex items-center justify-center rounded-lg h-10 bg-[#f5f2f0] text-[#181411] gap-2 px-2.5">
                <span class="material-symbols-outlined">shopping_cart</span>
            </button>
            <div class="bg-center bg-no-repeat bg-cover rounded-full size-10"
                 style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDB6w54xwJI1ucAPSEgo0I9gQwreVctYOlrP2xW5pekR7nLIOWF7esRZR8MU22TQXTPydLckP5NoSbm0rcddFTCXcNao_flwfYZD_LCDK6ug8E5l9kve4vgGBmc6TpU2T-N8ubcnXDkavdvhHp8DUbtPnysJvSCJmuQt43oXcFc9dA2A_GrP8XlWg4FV7CohtmPNlXP-jG9nWXDOVJvaJmUX23pvCBAu5X08GGt8Lu2kZFSem-Z80dfa-hl-AZ6m5D7ERHMhk6T4Oo");'></div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex flex-col flex-1">
        <div class="p-4">
            <div class="flex flex-col gap-6 bg-cover bg-center rounded-xl items-start justify-end p-10"
                 style='background-image: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0,0,0,0.5)), url("https://lh3.googleusercontent.com/aida-public/AB6AXuAN-VGJHlZkvT5yWVfRhmuJhag76ITavE0moU3WaT0HwvE6a48bzW3SDORriJ3fdCAzYh4hTjV5y0DCEFyXjlisubuNpc4Qv1ytKl4Fw3WydMaWQ_sUDnGpu4GlUiRdhru0swn9QA2oB_GM6Mx8s0-t-Gop9bPchp6dcOEcSK8gROEfCQ2nlqlzM7OG2ZrdYdxA3JFLAhf8NZk59Ok73KxmXWuB2IlIP0HD688VOZSVM8pvGGv5LWzTqp1dmK90zhMASx3RD_pJBuQ");'>
                <h1 class="text-white text-5xl font-black">Fresh groceries, delivered fast.</h1>
                <h2 class="text-white text-lg">Get your favorite groceries delivered to your door in minutes.</h2>
                <button class="mt-4 rounded-lg bg-primary text-white h-12 px-6 font-bold hover:bg-opacity-90 transition-all">Shop Now</button>
            </div>
        </div>

        <!-- Product List -->
        <h2 class="text-[22px] font-bold px-4 pt-8 pb-3">All Products</h2>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-6 p-4">
            <?php foreach ($products as $product): ?>
                <div class="flex flex-col gap-3 pb-3 rounded-lg overflow-hidden group">
                    <div class="w-full bg-center bg-cover aspect-square rounded-lg transition-transform duration-300 group-hover:scale-105"
                         style="background-image: url('<?= htmlspecialchars($product['image']) ?>');"></div>
                    <div class="px-2">
                        <p class="text-base font-medium"><?= htmlspecialchars($product['name']) ?></p>
                        <p class="text-[#8a7160] text-sm">$<?= htmlspecialchars($product['price']) ?></p>
                        <button class="w-full mt-2 flex items-center justify-center rounded-md h-9 px-3 bg-primary/20 text-primary text-sm font-bold hover:bg-primary hover:text-white transition-colors">Add to Cart</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-16 border-t border-[#f5f2f0] pt-10 pb-6 px-4 text-[#8a7160] text-sm">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div><h3 class="text-[#181411] font-bold mb-2">FastDrop</h3><a href="#">About Us</a><br><a href="#">Careers</a></div>
            <div><h3 class="text-[#181411] font-bold mb-2">Help</h3><a href="#">FAQ</a><br><a href="#">Contact Us</a></div>
            <div><h3 class="text-[#181411] font-bold mb-2">Follow Us</h3><a href="#">Facebook</a><br><a href="#">Instagram</a></div>
            <div><h3 class="text-[#181411] font-bold mb-2">Contact</h3><p>contact@fastdrop.com</p></div>
        </div>
        <div class="mt-10 text-center">
            <p>© 2024 FastDrop. All rights reserved.</p>
        </div>
    </footer>
</div>
</body>
</html>
