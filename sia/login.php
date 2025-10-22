<?php
// Optional: Start session for login handling later
session_start();
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>FastDrop Login</title>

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
                        display: ["Plus Jakarta Sans", "Noto Sans", "sans-serif"]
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

    <style>
        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display">
<div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
    <div class="layout-container flex h-full grow flex-col">
        <div class="flex flex-1 justify-center py-5">
            <div class="layout-content-container flex flex-col w-full max-w-2xl flex-1 px-4 md:px-0">
                <div class="flex flex-col lg:flex-row h-full w-full items-center">
                    <!-- LEFT SIDE FORM -->
                    <div class="w-full lg:w-1/2 flex justify-center p-4">
                        <div class="w-full max-w-sm">
                            <div class="flex items-center gap-2 mb-8">
                                <span class="material-symbols-outlined text-primary text-4xl">local_shipping</span>
                                <span class="text-2xl font-bold text-[#181411] dark:text-white">FastDrop</span>
                            </div>
                            <div class="flex flex-wrap justify-between gap-3 p-0 mb-6">
                                <p class="text-[#181411] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">
                                    Welcome back to FastDrop
                                </p>
                            </div>

                            <!-- LOGIN FORM -->
                            <form action="login_process.php" method="POST" class="flex flex-col gap-4">
                                <div class="flex flex-col min-w-40 flex-1">
                                    <p class="text-[#181411] dark:text-white text-base font-medium leading-normal pb-2">Username</p>
                                    <input name="username" type="text" required
                                           class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181411] focus:outline-0 focus:ring-0 border-none bg-[#f5f2f0] dark:bg-[#2e231b] dark:text-white focus:border-none h-14 placeholder:text-[#8a7160] p-4 text-base font-normal leading-normal"
                                           placeholder="Enter your username" />
                                </div>

                                <div class="flex flex-col min-w-40 flex-1">
                                    <p class="text-[#181411] dark:text-white text-base font-medium leading-normal pb-2">Password</p>
                                    <div class="flex w-full flex-1 items-stretch rounded-lg">
                                        <input name="password" type="password" required
                                               class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181411] focus:outline-0 focus:ring-0 border-none bg-[#f5f2f0] dark:bg-[#2e231b] dark:text-white focus:border-none h-14 placeholder:text-[#8a7160] p-4 rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal"
                                               placeholder="Enter your password" />
                                        <div class="text-[#8a7160] dark:text-gray-400 flex border-none bg-[#f5f2f0] dark:bg-[#2e231b] items-center justify-center pr-4 rounded-r-lg border-l-0">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-primary text-sm font-normal leading-normal pb-3 pt-4 px-0 underline cursor-pointer">
                                    Forgot Password?
                                </p>
                                <button type="submit"
                                        class="flex items-center justify-center w-full h-14 bg-primary text-white text-base font-bold rounded-lg mt-6 hover:bg-primary/90 transition-colors">
                                    Log In
                                </button>
                            </form>

                            <p class="text-center text-[#8a7160] dark:text-gray-400 text-sm mt-6">
                                Don't have an account? 
                                <a class="text-primary underline font-medium" href="#">Sign Up</a>
                            </p>
                        </div>
                    </div>

                    <!-- RIGHT SIDE IMAGE -->
                    <div class="w-full lg:w-1/2 hidden lg:flex">
                        <div class="w-full gap-1 overflow-hidden bg-white @[480px]:gap-2 aspect-[3/4] rounded-lg flex">
                            <div class="w-full bg-center bg-no-repeat bg-cover aspect-auto rounded-xl flex-1"
                                 data-alt="A smiling delivery person holding a package with a FastDrop logo."
                                 style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDhFl9gZZL27jioObTJCHDxDNC2HrhsN89wfYWcwHSZz4wTKJhYFgSGrNnEbuSpwS6KCqDJk4wsKkVcRda27FQhfNJZqlrnWowEIleBSVrNnR3TDu5OuMrToj5nj0gGxPeuolizGDnRXIymQ2XkyPYBSH3RCX2iNHUqQh80WCKsSOP9y_7oNfC3qpU-YhxDJ7oXrL1hwsLk268rl6QmxKIesYcjYe56LUQ37hAJ_DJpTrGrY-tHtS5Y7_XWO-wvNg3vH6Tks7NxH4c");'>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
