
<?php

// BAKERY PRODUCT ARRAY
$products = [
    [
        "name" => "Butter Croissant",
        "category" => "Pastries",
        "description" => "Flaky, golden layers with a rich buttery center.",
        "price" => 85,
        "stock" => 12,
        "image" => "https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=600"
    ],
    [
        "name" => "Chocolate Muffin",
        "category" => "Muffins",
        "description" => "Soft chocolate muffin filled with chocolatey goodness.",
        "price" => 75,
        "stock" => 4,
        "image" => "https://images.unsplash.com/photo-1607958996333-41aef7caefaa?w=600"
    ],
    [
        "name" => "Cinnamon Roll",
        "category" => "Pastries",
        "description" => "Warm cinnamon swirls topped with sweet vanilla glaze.",
        "price" => 95,
        "stock" => 0,
        "image" => "https://images.unsplash.com/photo-1509365465985-25d11c17e812?w=600"
    ],
    [
        "name" => "Chocolate Chip Cookie",
        "category" => "Cookies",
        "description" => "Classic chewy cookies loaded with chocolate chips.",
        "price" => 45,
        "stock" => 15,
        "image" => "https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=600"
    ],
    [
        "name" => "Strawberry Shortcake",
        "category" => "Cakes",
        "description" => "Fluffy cake layered with cream and fresh strawberries.",
        "price" => 145,
        "stock" => 3,
        "image" => "https://images.unsplash.com/photo-1464305795204-6f5bbfc7fb81?w=600"
    ],
    [
        "name" => "Glazed Donut",
        "category" => "Donuts",
        "description" => "Light and fluffy donut coated in a sweet glaze.",
        "price" => 75,
        "stock" => 8,
        "image" => "https://images.unsplash.com/photo-1551024601-bec78aea704b?w=600"
    ]
];

// FUNCTION 1: Format prices in Philippine peso
function formatPrice($amount) {
    return "₱" . number_format($amount, 2);
}

// FUNCTION 2: Calculate total available items
function totalAvailableItems($products) {
    $total = 0;

    foreach ($products as $product) {
        $total += $product["stock"];
    }

    return $total;
}

// FUNCTION 3: Calculate total inventory value
function totalInventoryValue($products) {
    $total = 0;

    foreach ($products as $product) {
        $total += $product["price"] * $product["stock"];
    }

    return $total;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Butter & Bloom Bakery</title>

    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #FFF9E8;
            color: #79552C;
        }

        h1, h2, h3, .brand {
            font-family: 'Playfair Display', serif;
        }

        .hero {
            background-color: #F8E8AD;
            background-image: radial-gradient(
                #e4ce8b 1px,
                transparent 1px
            );
            background-size: 22px 22px;
        }

        .product-card {
            transition: transform 0.3s ease,
                        box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px #79552c15;
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

    </style>
</head>

<body>

    <!-- NAVIGATION BAR -->
    <nav class="bg-[#FFFDF5] border-b border-[#EADDB5]">

        <div class="max-w-7xl mx-auto px-6 py-5
                    flex flex-wrap items-center
                    justify-between gap-4">

            <a href="#" class="brand text-2xl font-bold">
                🥐 Butter & Bloom
            </a>

            <div class="flex gap-6 text-sm font-medium">

                <a href="#home" class="hover:text-[#C49A45]">
                    Home
                </a>

                <a href="#catalog" class="hover:text-[#C49A45]">
                    Catalog
                </a>

                <a href="#inventory" class="hover:text-[#C49A45]">
                    Inventory
                </a>

            </div>

        </div>

    </nav>

    <!-- HERO SECTION -->
    <header id="home" class="hero">

        <div class="max-w-4xl mx-auto text-center px-6 py-20">

            <span class="inline-block bg-[#FFF9E8]
                         rounded-full px-5 py-2 text-xs
                         font-semibold tracking-widest mb-5">

                ✿ FRESHLY BAKED WITH LOVE ✿

            </span>

            <h1 class="text-4xl md:text-6xl font-bold leading-tight">

                A little sweetness
                <br>
                in every bite.

            </h1>

            <p class="mt-5 text-base md:text-lg
                      max-w-xl mx-auto leading-relaxed">

                Welcome to Butter & Bloom, where every
                pastry is made with love, a little butter,
                and a whole lot of happiness.

            </p>

            <a href="#catalog"
               class="inline-block mt-8 bg-[#79552C]
                      text-white px-7 py-3 rounded-full
                      hover:bg-[#5C3D20] transition">

                Explore Our Bakery ♡

            </a>

        </div>

    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <!-- INVENTORY SUMMARY -->
        <section id="inventory" class="mb-14">

            <p class="text-xs font-bold tracking-widest
                      text-[#A88646] mb-2">

                THE BAKERY AT A GLANCE

            </p>

            <h2 class="text-3xl font-bold mb-6">
                Inventory Overview
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2
                        lg:grid-cols-3 gap-5">

                <!-- TOTAL PRODUCTS -->
                <div class="bg-white border border-[#EADDB5]
                            rounded-2xl p-6">

                    <div class="text-3xl mb-3">🧺</div>

                    <p class="text-sm text-[#9B805B]">
                        Total Products
                    </p>

                    <h3 class="text-3xl font-bold mt-2">
                        <?= count($products) ?>
                    </h3>

                    <p class="text-xs text-[#9B805B] mt-2">
                        Different bakery products
                    </p>

                </div>

                <!-- TOTAL AVAILABLE ITEMS -->
                <div class="bg-white border border-[#EADDB5]
                            rounded-2xl p-6">

                    <div class="text-3xl mb-3">🥖</div>

                    <p class="text-sm text-[#9B805B]">
                        Total Available Items
                    </p>

                    <h3 class="text-3xl font-bold mt-2">
                        <?= totalAvailableItems($products) ?>
                    </h3>

                    <p class="text-xs text-[#9B805B] mt-2">
                        Total units currently in stock
                    </p>

                </div>

                <!-- TOTAL INVENTORY VALUE -->
                <div class="bg-white border border-[#EADDB5]
                            rounded-2xl p-6">

                    <div class="text-3xl mb-3">🪙</div>

                    <p class="text-sm text-[#9B805B]">
                        Total Inventory Value
                    </p>

                    <h3 class="text-3xl font-bold mt-2">

                        <?= formatPrice(
                            totalInventoryValue($products)
                        ) ?>

                    </h3>

                    <p class="text-xs text-[#9B805B] mt-2">
                        Combined value of available stock
                    </p>

                </div>

            </div>

        </section>

        <!-- PRODUCT CATALOG -->
        <section id="catalog">

            <div class="text-center mb-9">

                <p class="text-xs font-bold tracking-widest
                          text-[#A88646] mb-2">

                    FROM OUR OVEN TO YOUR TABLE

                </p>

                <h2 class="text-3xl md:text-4xl font-bold">

                    Our Freshly Baked Favorites

                </h2>

                <p class="mt-3 text-[#9B805B]">

                    A little treat for every kind of day.

                </p>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2
                        lg:grid-cols-3 gap-7">

                <?php foreach ($products as $product): ?>

                    <?php

                    // DYNAMIC STOCK AVAILABILITY
                    if ($product["stock"] == 0) {

                        $status = "Out of Stock";
                        $badge = "bg-red-100 text-red-700";

                    } elseif ($product["stock"] <= 5) {

                        $status = "Low Stock";
                        $badge = "bg-amber-100 text-amber-700";

                    } else {

                        $status = "In Stock";
                        $badge = "bg-green-100 text-green-700";

                    }

                    ?>

                    <!-- PRODUCT CARD -->
                    <article class="product-card bg-white
                                    border border-[#EADDB5]
                                    rounded-2xl overflow-hidden">

                        <div class="relative">

                            <img
                                src="<?= htmlspecialchars($product["image"]) ?>"
                                alt="<?= htmlspecialchars($product["name"]) ?>"
                                class="product-image"
                                loading="lazy"
                            >

                            <!-- AVAILABILITY BADGE -->
                            <span class="absolute top-4 right-4
                                         px-3 py-1.5 rounded-full
                                         text-xs font-bold <?= $badge ?>">

                                <?= $status ?>

                            </span>

                        </div>

                        <div class="p-6">

                            <!-- CATEGORY -->
                            <span class="bg-[#FFF1C9]
                                         text-[#927044]
                                         text-xs px-3 py-1
                                         rounded-full font-medium">

                                <?= htmlspecialchars($product["category"]) ?>

                            </span>

                            <!-- PRODUCT NAME -->
                            <h3 class="text-2xl font-bold mt-4">

                                <?= htmlspecialchars($product["name"]) ?>

                            </h3>

                            <!-- DESCRIPTION -->
                            <p class="text-sm text-[#9B805B]
                                      mt-2 leading-relaxed min-h-12">

                                <?= htmlspecialchars($product["description"]) ?>

                            </p>

                            <div class="border-t border-[#F0E5C9]
                                        mt-5 pt-4 flex items-center
                                        justify-between gap-2">

                                <!-- PRICE -->
                                <p class="text-xl font-bold">

                                    <?= formatPrice($product["price"]) ?>

                                </p>

                                <!-- STOCK QUANTITY -->
                                <p class="text-sm text-[#9B805B]">

                                    Stock: <?= $product["stock"] ?>

                                </p>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- BOTTOM MESSAGE -->
        <section class="bg-[#F8E8AD] rounded-3xl
                        text-center mt-14 px-6 py-10">

            <p class="text-3xl mb-3">♡</p>

            <h2 class="text-3xl font-bold">
                Happiness is homemade.
            </h2>

            <p class="mt-3 text-[#927044]">
                Life is sweeter with a little Butter & Bloom.
            </p>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-[#F5E7BE] border-t
                   border-[#EADDB5] text-center py-9 px-6">

        <h2 class="text-2xl font-bold">
            🥐 Butter & Bloom
        </h2>

        <p class="text-sm mt-2">
            Baked with love, served with happiness.
        </p>

        <p class="text-xs text-[#9B805B] mt-5">

            &copy; <?= date("Y") ?> Butter & Bloom Bakery.
            All rights reserved.

        </p>

        <p class="text-xs text-[#9B805B] mt-2">
            PHP Product Inventory Catalog
        </p>

    </footer>

</body>
</html>
