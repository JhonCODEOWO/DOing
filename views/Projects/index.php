<h1 class="projects-title">Tus proyectos</h1>

<main class="mx-5 mt-5 md:mt-10 md:max-w-[50%] md:mx-auto md:my-0">
    <?php if($projects != null): ?>
        <ul class="flex flex-col gap-y-1">
            <?php foreach($projects as $key => $value): ?>
                <li class="justify-between bg-base-300 rounded-md flex gap-x-1 items-center overflow-hidden">
                    <a 
                        class="flex gap-x-3 items-center px-5 py-2 w-full hover:bg-base-200"
                        href="/project/<?php echo $value->url ?>"
                    >
                        <!-- Item -->
                        <span 
                            class="text-4xl tabular-nums opacity-70"
                        >
                            <?php echo $key+1 ?>
                        </span>
                        <span
                        >
                            <?php echo $value->title ?>
                        </span>
                    </a>
                    
                    
                    <!-- Actions -->
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>

    <?php if($projects == null): ?>
        <p>No hay proyectos para mostrar</p>
    <?php endif ?>
</main>