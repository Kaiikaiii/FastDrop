<?php
// Optional: start session for future user registration or login handling
session_start();
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign Up - FastDrop</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#f2690d",
                        "background-light": "#f8f7f5",
                        "background-dark": "#221710",
                    },
                    fontFamily: {
                        display: ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display">
<div class="relative flex min-h-screen w-full flex-col items-center justify-center bg-background-light dark:bg-background-dark group/design-root overflow-x-hidden" style='font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;'>

    <div class="w-full max-w-md px-4 py-8">
        <!-- HEADER -->
        <header class="flex justify-center mb-8">
            <a class="flex items-center gap-2" href="index.php">
                <svg class="h-8 w-8 text-primary" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm3.32 14.68L12 15.45l-3.32 1.23.64-3.69-2.68-2.61 3.7-.54L12 6l1.66 3.32 3.7.54-2.68 2.61.64 3.69z"></path>
                </svg>
                <span class="text-2xl font-bold text-gray-800 dark:text-white">FastDrop</span>
            </a>
        </header>

        <!-- MAIN CONTENT -->
        <main class="w-full">
            <div class="flex flex-col gap-8">
                <div class="text-center">
                    <p class="text-gray-800 dark:text-white text-3xl font-bold leading-tight tracking-[-0.03em] font-display">
                        Create Your FastDrop Account
                    </p>
                    <p class="text-gray-500 dark:text-gray-400 text-base font-normal leading-normal mt-2">
                        Start your journey with us.
                    </p>
                </div>

                <!-- SIGN UP FORM -->
                <form action="signup_process.php" method="POST" class="flex flex-col gap-6">
                    <!-- FULL NAME -->
                    <label class="flex flex-col">
                        <p class="text-gray-800 dark:text-white text-base font-medium leading-normal pb-2 font-display">Full Name</p>
                        <input name="fullname" type="text" required
                               class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-gray-800 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 h-14 placeholder:text-gray-400 dark:placeholder-gray-500 p-[15px] text-base font-normal leading-normal font-display"
                               placeholder="Enter your full name"/>
                    </label>

                    <!-- EMAIL -->
                    <label class="flex flex-col">
                        <p class="text-gray-800 dark:text-white text-base font-medium leading-normal pb-2 font-display">Email Address</p>
                        <input name="email" type="email" required
                               class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-gray-800 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 h-14 placeholder:text-gray-400 dark:placeholder-gray-500 p-[15px] text-base font-normal leading-normal font-display"
                               placeholder="Enter your email address"/>
                    </label>

                    <!-- PASSWORD -->
                    <label class="flex flex-col">
                        <p class="text-gray-800 dark:text-white text-base font-medium leading-normal pb-2 font-display">Password</p>
                        <div class="flex w-full flex-1 items-stretch rounded-lg">
                            <input name="password" type="password" required
                                   class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-l-lg text-gray-800 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 h-14 placeholder:text-gray-400 dark:placeholder-gray-500 p-[15px] border-r-0 text-base font-normal leading-normal font-display"
                                   placeholder="Create a password"/>
                            <div class="text-gray-400 dark:text-gray-500 flex border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 items-center justify-center pr-[15px] rounded-r-lg border-l-0">
                                <span class="material-symbols-outlined" style="font-size: 24px;">visibility</span>
                            </div>
                        </div>
                    </label>

                    <!-- CONFIRM PASSWORD -->
                    <label class="flex flex-col">
                        <p class="text-gray-800 dark:text-white text-base font-medium leading-normal pb-2 font-display">Confirm Password</p>
                        <div class="flex w-full flex-1 items-stretch rounded-lg">
                            <input name="confirm_password" type="password" required
                                   class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-l-lg text-gray-800 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 h-14 placeholder:text-gray-400 dark:placeholder-gray-500 p-[15px] border-r-0 text-base font-normal leading-normal font-display"
                                   placeholder="Confirm your password"/>
                            <div class="text-gray-400 dark:text-gray-500 flex border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 items-center justify-center pr-[15px] rounded-r-lg border-l-0">
                                <span class="material-symbols-outlined" style="font-size: 24px;">visibility</span>
                            </div>
                        </div>
                    </label>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit"
                            class="flex items-center justify-center whitespace-nowrap h-14 px-8 rounded-lg w-full bg-primary text-white text-base font-bold leading-normal tracking-wide transition-colors duration-200 hover:bg-primary/90">
                        Create Account
                    </button>
                </form>

                <!-- LOGIN LINK -->
                <p class="text-center text-gray-500 dark:text-gray-400 text-sm font-normal">
                    Already have an account?
                    <a class="font-medium text-primary hover:underline" href="login.php">Log in</a>
                </p>
            </div>
        </main>

        <!-- FOOTER -->
        <footer class="mt-8 text-center">
            <p class="text-xs text-gray-400 dark:text-gray-500">
                By signing up, you agree to our
                <a class="underline hover:text-primary" href="#">Terms of Service</a> and
                <a class="underline hover:text-primary" href="#">Privacy Policy</a>.
            </p>
        </footer>
    </div>
</div>
</body>
</html>
