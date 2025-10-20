<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body class="bg-gray-800">
    <div class="py-20 md:py-20 lg:py-20 flex  justify-center">


        <div class="px-5 md:px-10 py-3 rounded-lg border-gray-500 border-2 bg-gray-950/80 w-[250px] md:w-[550px] h-[350px] md:h-[400px]">
            <div class="relative rounded-sm shadow-md bg-gray-800/50  w-full h-full flex flex-col">

    <div class="absolute z-10 right-15 top-5">
        <h2 class="text-2xl  md:text-4xl text-gray-300 font-semibold ">Register</h2>
    </div>
    <div class="absolute left-3 top-25">
        
    </div>

    <form action="{{ route('register') }}" method="POST">
  @csrf
       <div class="flex flex-col gap-4 right-3 absolute top-30 md:top-30   h-full">    

        <div class="border-2 border-gray-600 absolute right-0  -top-8 rounded-md w-[80px] bg-gray-800/50">
            <h2 class="text-center text-gray-600/90">Customer</h2>
        </div>
<div>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="absolute left-1 top-1 w-6 h-6 text-gray-500" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5">
  <rect x="2.5" y="5" width="19" height="14" rx="2" ry="2"></rect>
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5l9 6 9-6"></path>
</svg>
<input name="email" class="pl-8 border-2 border-gray-600 text-start w-[182px] md:w-[240px]  text-gray-500 text-xl" type="text" placeholder="Email Address" />
</div>

<div>
    <svg id="togglePassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="absolute left-1 top-13 w-6 h-6 text-gray-500"><rect x="5" y="10" width="14" height="11" rx="2" ry="2" /><path d="M12 15v2" /><circle cx="12" cy="14" r="1" /><path d="M8 10V7a4 4 0 0 1 8 0v3" />
</svg>
<input name="password" id="passwordInput" class="pl-8 border-2 border-gray-600 text-start w-[182px] md:w-[240px]  text-gray-500 text-xl" type="password" placeholder="Password" />
</div>
<div>
    <svg  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="absolute left-1 top-25 w-6 h-6 text-gray-500"><rect x="5" y="10" width="14" height="11" rx="2" ry="2" /><path d="M12 15v2" /><circle cx="12" cy="14" r="1" /><path d="M8 10V7a4 4 0 0 1 8 0v3" />
</svg>
<input name="password_confirmation"  class=" pl-8 border-2 border-gray-600 text-start w-[182px] md:w-[240px]  text-gray-500 text-xl" type="password" placeholder="Confirm Password" />
</div>
<div class="gap-3 flex flex-row md:flex-col">
<div class="">
<button type="submit" class="md:mt-2 transition delay-75 duration-200 hover:bg-gray-800/50 hover:scale-95 p-1 border-2 border-gray-600 text-center w-[82px] md:w-[240px] text-gray-500 text-xl">Done</button>
</div>

<div class="">
<button class="relative bg-gray-100/70 transition delay-75 h-[40px] duration-200 p-1 border-2 border-gray-600 text-center w-[82px] md:w-[240px] text-gray-800 text-md" type="button">
    <img src="assets/svg/google-color-svgrepo-com.svg" class="w-5 h-5 md:w-6 md:h-6 absolute left-7 top-2 md:top-1" alt="">
    <h2 class="hidden md:inline-block  font-serif absolute right-5 top-1.5 ">Sign in With Google</h2></button>
</div>
</div>
        </div>
    </form>

        <div class="absolute bg-gray-400 h-[60px] w-[205px] md:w-[200px] md:h-[370px]">
            <img src="assets/photo/register.jpg" class="w-full h-full object-cover" alt="">
        </div>
</div>
        </div>

        
    </div>
    <div class="flex justify-center -translate-y-18">
            <h2 class="text-sm  md:text-lg text-gray-950/120 font-thin">© 2025 Jun. All rights reserved.</h2>
        </div>
  </body>

  <script>
  const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('passwordInput');

  togglePassword.addEventListener('click', () => {
    const isPassword = passwordInput.getAttribute('type') === 'password';
    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

    // Opsional: ubah warna ikon saat aktif
    togglePassword.classList.toggle('text-blue-500', isPassword);
  });
</script>
</html>