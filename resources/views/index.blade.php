<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cerita Rakyat</title>
</head>

<body class="h-full">
    <x-navbar></x-navbar>

    <div class="h-dvh content-center">
        <div class="mx-auto max-w-7xl py-20 sm:px-6 lg:px-8 justify-center ">

            <div class="m-10 p-2 text-center">
                <h1 class="text-6xl font-medium">Welcome to Cerita Rakyat Blog</h1>
                <p class="mt-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod blanditiis neque quasi natus quis tenetur tempora asperiores quos sequi?</p>
            </div>

            <form class="max-w-2xl mx-auto">
                <label for="search" class="block mb-2.5 text-lg font-medium text-heading sr-only ">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-6 h-6 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="search" id="search"
                        class="block w-full p-5 ps-10 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium shadow-xs placeholder:text-body"
                        placeholder="Search" required />
                    <button type="button"
                        class="absolute end-1.5 bottom-2.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-5 py-2.5 focus:outline-none">Search</button>
                </div>
            </form>

        </div>
    </div>

    <x-footer></x-footer>
</body>

</html>
