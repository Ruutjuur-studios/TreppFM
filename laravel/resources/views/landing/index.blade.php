


<!-- ____              _    _                  -->
<!--|  _ \ _   _ _   _| |_ (_)_   _ _   _ _ __ -->
<!--| |_) | | | | | | | __|| | | | | | | | '__|-->
<!--|  _ <| |_| | |_| | |_ | | |_| | |_| | |   -->
<!--|_| \_\\__,_|\__,_|\__|/ |\__,_|\__,_|_|   -->
<!-- ____  _             |__/                  -->
<!--/ ___|| |_ _   _  __| (_) ___  ___         -->
<!--\___ \| __| | | |/ _` | |/ _ \/ __|        -->
<!-- ___) | |_| |_| | (_| | | (_) \__ \        -->
<!--|____/ \__|\__,_|\__,_|_|\___/|___/        -->



<!-- tagi mind  -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tw-elements@1.0.0-beta13/dist/js/index.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/tw-elements@1.0.0-beta13/dist/css/index.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<script src=”https://cdn.tailwindcss.com”></script>


<!-- header -->

<header class="relative flex size-7xl items-center justify-center h-screen mb-0 overflow-hidden">
<div class="relative z-30">
    <div class="relative flex font-rubik font-black justify-center items-center text-7xl text-white">TreppFM</div>
    <div class="relative flex font-rubik font-black justify-center items-center z-30 text-7xl text-white" style="color: #FBED6D;">Muusika su kõrvadele</div>
    <div class="p-5"></div>
    <div class="p-5"></div>
    <div class="inset-0 flex items-center justify-center">
    <a href="{{ url('/queue') }}" class="bg-white hover:bg-gray-700 text-black hover:text-white font-bold py-3 px-6 text-md rounded-full">⚡️ Järjekord⚡️</a>
  </div>
  </div>
  

  <img
    src="{{url('/images/background/bg_trepp-24-24.svg')}}"
    alt="kui sa ei näe pilti siis on midagi pekkis :P "
    class="absolute z-10 w-auto min-w-full min-h-full max-w-none overflow-hidden"
  />

</header>



   <!-- footer -->

    <!-- footer end -->
    <footer class="bg-gray-800 text-white py-6">
    <div class="container mx-auto px-4 flex flex-col sm:flex-row items-center justify-between">
        <p class="text-sm">&copy; {{ date('Y') }} TreppFM. Kõik õigused kaitstud. Veebilahendus loodud ❤️'ga Harry poolt.</p>

        <div class="flex space-x-4 mt-4 sm:mt-0">
            <a href="https://www.instagram.com/treppbaar/" target="_blank" class="text-white hover:text-pink-500">
                <i class="fab fa-instagram text-2xl"></i>
            </a>
            <a href="https://www.facebook.com/Treppbaar" target="_blank" class="text-white hover:text-blue-500">
                <i class="fab fa-facebook text-2xl"></i>
            </a>
        </div>
    </div>
</footer>


<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/flowbite@1.4.0/dist/flowbite.js"></script> 

    


