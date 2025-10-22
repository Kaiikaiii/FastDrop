<?php
// Load order summary data from JSON
$orderData = json_decode(file_get_contents('order.json'), true);

// Calculate totals
$subtotal = 0;
foreach ($orderData['items'] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$deliveryFee = 5.00;
$tax = round($subtotal * 0.09, 2);
$total = $subtotal + $deliveryFee + $tax;
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>FastDrop - Secure Payment</title>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#007BFF",
                        "primary-subtle": "rgba(0, 123, 255, 0.1)",
                        "background-light": "#f5f5f5",
                        "background-dark": "#1a1a1a",
                        "text-light": "#333333",
                        "text-dark": "#e0e0e0",
                        "card-light": "#ffffff",
                        "card-dark": "#2c2c2c",
                        "border-light": "#e0e0e0",
                        "border-dark": "#444444",
                        "success": "#28A745",
                        "error": "#DC3545",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-text-light dark:text-text-dark">
<div class="flex flex-col min-h-screen">

    <!-- Header -->
    <header class="bg-card-light dark:bg-card-dark shadow-sm">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="text-primary" fill="none" height="32" viewBox="0 0 48 48" width="32">
                    <path d="M6 6H42L36 24L42 42H6L12 24L6 6Z" fill="currentColor"></path>
                </svg>
                <h1 class="text-2xl font-bold">FastDrop</h1>
            </div>
            <div class="flex items-center gap-2 text-success">
                <span class="material-symbols-outlined">lock</span>
                <span class="font-semibold">Secure Payment</span>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1 container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <!-- Payment Form -->
            <div class="lg:col-span-2 bg-card-light dark:bg-card-dark p-8 rounded-xl shadow-md">
                <h2 class="text-3xl font-extrabold mb-8">Choose a payment method</h2>

                <div class="flex h-12 items-center justify-center rounded-lg bg-background-light dark:bg-background-dark p-1.5 mb-8">
                    <label class="flex grow justify-center cursor-pointer h-full items-center rounded-md px-3 has-[:checked]:bg-card-light dark:has-[:checked]:bg-card-dark has-[:checked]:shadow-md has-[:checked]:text-primary text-sm font-semibold">
                        <span>Credit/Debit Card</span>
                        <input checked name="payment-method" type="radio" value="card" class="invisible w-0"/>
                    </label>
                    <label class="flex grow justify-center cursor-pointer h-full items-center rounded-md px-3 has-[:checked]:bg-card-light dark:has-[:checked]:bg-card-dark has-[:checked]:shadow-md has-[:checked]:text-primary text-sm font-semibold">
                        <span>Express Checkout</span>
                        <input name="payment-method" type="radio" value="express" class="invisible w-0"/>
                    </label>
                </div>

                <!-- Card Payment Form -->
                <div class="space-y-6">
                    <label class="flex flex-col">
                        <p class="pb-2 font-medium">Card Number</p>
                        <div class="relative">
                            <input placeholder="**** **** **** ****" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark p-4 h-14"/>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                                <span class="material-symbols-outlined">credit_card</span>
                            </div>
                        </div>
                    </label>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <label class="flex flex-col">
                            <p class="pb-2 font-medium">Expiry Date</p>
                            <input placeholder="MM / YY" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark p-4 h-14"/>
                        </label>
                        <label class="flex flex-col">
                            <p class="pb-2 font-medium">CVC</p>
                            <input placeholder="***" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark p-4 h-14"/>
                        </label>
                    </div>

                    <label class="flex flex-col">
                        <p class="pb-2 font-medium">Name on Card</p>
                        <input placeholder="John Doe" class="form-input w-full rounded-lg border border-border-light dark:border-border-dark bg-card-light dark:bg-card-dark p-4 h-14"/>
                    </label>
                </div>

                <!-- Express Checkout (hidden by default) -->
                <div class="hidden space-y-4 mt-6">
                    <h3 class="text-lg font-semibold text-center">Express Checkout</h3>
                    <button class="w-full flex items-center justify-center gap-3 bg-black text-white h-14 rounded-lg font-semibold hover:bg-gray-800">
                        <img class="h-6" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-3ZvKFBYh_rHq_9eOZpv4GRoyJYlFQ05iNKOn2s_A7vZuJn08oa6KFJE8b5TDFNHeHcZhSZKS85r3-H8a_-v7CvRba_jOKHZsgy_bWp0SK66lZR8VSrccoyvt2LBoZDT-uMuHwXPsrcPx_dWMBjKoUMIO2P5npngrneTnZ9jAPl-BO2YUKwO7a1Y_sry4UoVYrbLQ0LXkZhIxdljvXfplcPhL09sup602soURM-b8G8cBCLlIK4Hp32b1if0F5gWdvnbYvErIgos"/> Pay
                    </button>
                    <button class="w-full flex items-center justify-center gap-3 bg-white border border-border-light h-14 rounded-lg font-semibold text-text-light hover:bg-gray-50">
                        <img class="h-6" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBOSUIeo0Cpjz_eANxsMI_ZpfwoKS7qVc-Eur1z_jdMCsdbF5t76aZhUu7YA-D8gpBLtQI4q_nee66mhec7P1VKVAS4aDhTB-fLsi-QL4VvSoMKyouT9H-1jpKiYM5EBJSqX0yAI7ieh8AOAb3l5XpQp0zmpvrR4Qq8cAdQLix8sUpWWesIqohZrrxwf1GFe8QH0L35OdAwT8iMNyCmIhngSnBncBqnqSWGp_IUR60cFhcbQl5sEM_fMNFZWPGExfHkNWDJX3SovI4"/> Google Pay
                    </button>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1 bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-md sticky top-12">
                <h3 class="text-xl font-bold mb-6 border-b border-border-light pb-4">Order Summary</h3>

                <div class="space-y-4">
                    <?php foreach ($orderData['items'] as $item): ?>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-4">
                                <img class="w-16 h-16 rounded-lg object-cover" src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"/>
                                <div>
                                    <p class="font-semibold"><?= htmlspecialchars($item['name']) ?></p>
                                    <p class="text-sm opacity-70">Qty: <?= $item['qty'] ?></p>
                                </div>
                            </div>
                            <p class="font-semibold">$<?= number_format($item['price'] * $item['qty'], 2) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-6 pt-6 border-t border-border-light space-y-3 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>$<?= number_format($subtotal, 2) ?></span></div>
                    <div class="flex justify-between"><span>Delivery Fee</span><span>$<?= number_format($deliveryFee, 2) ?></span></div>
                    <div class="flex justify-between"><span>Taxes</span><span>$<?= number_format($tax, 2) ?></span></div>
                </div>

                <div class="mt-6 pt-4 border-t border-border-light text-lg font-bold flex justify-between">
                    <span>Total</span>
                    <span>$<?= number_format($total, 2) ?></span>
                </div>

                <button class="w-full mt-8 bg-primary text-white h-14 rounded-lg font-bold text-lg hover:bg-primary/90">
                    Pay $<?= number_format($total, 2) ?>
                </button>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-card-light dark:bg-card-dark mt-12 border-t border-border-light">
        <div class="container mx-auto px-6 py-6 text-center text-sm opacity-70">
            <p>© 2024 FastDrop. All rights reserved.</p>
            <div class="mt-2">
                <a href="#" class="hover:text-primary">Privacy Policy</a>
                <span class="mx-2">|</span>
                <a href="#" class="hover:text-primary">Terms of Service</a>
            </div>
        </div>
    </footer>
</div>

<script>
const radios = document.querySelectorAll('input[name="payment-method"]');
const cardForm = document.querySelector('.space-y-6');
const expressForm = document.querySelector('.hidden.space-y-4');
radios.forEach(r => {
    r.addEventListener('change', e => {
        if(e.target.value === 'card') {
            cardForm.style.display = 'block';
            expressForm.style.display = 'none';
        } else {
            cardForm.style.display = 'none';
            expressForm.style.display = 'block';
        }
    });
});
</script>

</body>
</html>
