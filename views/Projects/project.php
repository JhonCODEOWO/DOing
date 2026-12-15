<div class="p-5">
    <h1><?php echo $project->title ?></h1>
    <p><?php echo $project->description ?></p>
</div>

<main class="m-5">
    <div class="flex gap-x-3 justify-center">
        <h2 class="text-center">Actividades</h2>
        <button id="addTask" class="btn btn-info">Añadir tarea</button>
    </div>
    <div id="addTaskModal">
        <h3>Añadir nueva tarea</h3>
        <form id="createTaskForm">
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Tarea</legend>
                <input 
                    class="input" 
                    type="text" 
                    name="name" 
                    id="name" 
                    placeholder="Nombre de la tarea"
                    value=""
                >
            </fieldset>
            <button type="submit" class="btn btn-success">Añadir</button>
        </form>
    </div>
</main>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        const createTaskForm = document.querySelector('#createTaskForm');
        const modal = new window.App.Modal({
            button: '#addTask',
            modal: '#addTaskModal',
        });
        const validator = new window.App.Validator({
            name: [
                    "", 
                    [
                        [window.App.Validations.required]
                    ]
                ],
        }, true);

        createTaskForm.addEventListener('submit', (e) => {
            e.preventDefault();

            validator.markAllAsTouched();

            if(validator.invalid()) return;
        })
    })
</script>
