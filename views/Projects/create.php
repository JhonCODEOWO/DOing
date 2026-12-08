<h1 class="projects-title">Nuevo proyecto</h1>

<form action="/newProject" class="p-5">
    <fieldset class="fieldset">
        <legend class="fieldset-legend">Título</legend>
        <input 
            class="input" 
            type="text" 
            name="title" 
            id="title" 
            placeholder="El título de tu proyecto">
    </fieldset>
    <fieldset class="fieldset">
        <legend class="fieldset-legend">Descripción</legend>
        <input 
            type="text" 
            class="input" 
            name="description" 
            id="description" 
            placeholder="Una breve descripción de tu proyecto">
    </fieldset>
    <button class="btn btn-success mt-4" type="submit">
        Guardar
    </button>
</form>