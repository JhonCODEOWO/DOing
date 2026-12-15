<h1 class="projects-title">Nuevo proyecto</h1>

<form action="/newProject" class="p-5" method="post">
    <fieldset class="fieldset">
        <legend class="fieldset-legend">ID Único</legend>
        <input 
            readonly
            class="input" 
            type="text" 
            name="url" 
            id="url" 
            placeholder="ID único para tu proyecto"
            value="<?php echo $url ?>"
        >
        <p class="text-error text-xs"><?php echo error("url") ?></p>
    </fieldset>
    <fieldset class="fieldset">
        <legend class="fieldset-legend">Título</legend>
        <input 
            class="input" 
            type="text" 
            name="title" 
            id="title" 
            placeholder="El título de tu proyecto">
        <p class="text-error text-xs"><?php echo error("title") ?></p>
    </fieldset>
    <fieldset class="fieldset">
        <legend class="fieldset-legend">Descripción</legend>
        <input 
            type="text" 
            class="input" 
            name="description" 
            id="description" 
            placeholder="Una breve descripción de tu proyecto">
        <p class="text-error text-xs"><?php echo error("description") ?></p>
    </fieldset>
    <button class="btn btn-success mt-4" type="submit">
        Guardar
    </button>
</form>