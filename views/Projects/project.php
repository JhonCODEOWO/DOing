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
            <input id="idProject" type="hidden" name="idProject" value="<?php echo $project->id ?>">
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
    <ul id="tasks">

    </ul>
</main>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        const idProjectElement = document.querySelector('#idProject');
        let tasks = [
            {title: 'Prueba', state: false},
            {title: 'Prueba2', state: true},
        ];
        const idProject = idProjectElement.value;
        const tasksUl = document.querySelector("#tasks");
        let prevDomTasks = [];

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

            tasks = [...tasks, {title: validator.getValue('name'), state: false}];

            removeDOMTasks();
            prevDomTasks = loadTasks(tasks);
        });

        prevDomTasks = loadTasks(tasks);

        function loadTasks(tasks){
            let DOM_TASKS = [];
            tasks.forEach((task) => {
                const domTask = renderTask(task);
                tasksUl.appendChild(domTask);
                DOM_TASKS.push(domTask);
            });
            return DOM_TASKS;
        }

        function renderTask(data){
            const task = document.createElement('li');
            const taskTitle = document.createElement('p')
            const taskState = document.createElement('input')

            taskState.type = 'checkbox';
            taskState.checked = data.state;
            taskState.onchange = handleCheck
            taskTitle.textContent = data.title;


            task.appendChild(taskTitle);
            task.appendChild(taskState);
            return task;
        }

        function removeDOMTasks(){
            prevDomTasks.forEach(element => {
                element.remove();
            })
        }

        function handleCheck(event){
            //Perform operation...
            const actualState = event.target.checked;

            
        }

        function checkTask(){
            return true;
        }
    })
</script>
