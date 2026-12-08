<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/build/main.css">
    <script src="/build/main.js"></script>
</head>
<body>
    <header class="bg-base-300 flex justify-between h-17.5 px-3 items-center">
        <h2 class="doing header">
            DOing
        </h2>
        <div>
            <p>
                
            </p>
        </div>
    </header>
    <div class="h-[calc(100dvh-70px)] flex">
        <aside class="h-full bg-base-200 layout-aside">
            <nav class="">
                <a href="/">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512">
                        <path d="M0 0h512v512H0z" fill="none" />
                        <path fill="currentColor" fill-rule="evenodd" d="m256 34.347l192 110.851v221.703L256 477.752L64 366.901V145.198zM106.666 192.001v150.266l128 73.9V265.902zm298.667.001l-128 73.9v150.265l128-73.9zM256 83.614l-125.867 72.67L256 228.952l125.867-72.67z" />
                    </svg>
                    Proyectos
                </a>
                <a href="/newProject">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512">
                        <path d="M0 0h512v512H0z" fill="none" />
                        <path fill="currentColor" fill-rule="evenodd" d="m256 34.347l192 110.851v132.135h-42.667v-85.331l-128 73.9v199.533L256 477.752L64 366.901V145.198zm149.333 264.32v64h64v42.667l-64-.001v64h-42.666l-.001-64h-64v-42.666h64v-64zM106.666 192.001v150.266l128 73.9V265.902zM256 83.614l-125.867 72.67L256 228.952l125.867-72.67z" />
                    </svg>
                    Crear Proyecto
                </a>
                <a href="" class="mt-auto bg-info-content">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <g fill="none">
                            <path fill="currentColor" d="M17.35 7.9a5.35 5.35 0 1 1-10.7 0a5.35 5.35 0 0 1 10.7 0" opacity=".2" />
                            <path fill="currentColor" d="M20.3 21.72H3.7a8.4 8.4 0 0 1 8.3-8.46c4.59 0 8.3 3.79 8.3 8.46" opacity=".2" />
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.35 7.9A5.33 5.33 0 0 1 12 13.27a5.35 5.35 0 1 1 5.35-5.35" />
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.3 21.56a8.3 8.3 0 0 0-16.6 0" />
                        </g>
                    </svg>

                    <?php echo Auth()::user()->name ?? '' ?>
                </a>
            </nav>
        </aside>
        <main class="h-full overflow-y-auto">
            <?php echo $content ?>
        </main>
    </div>
</body>
</html>