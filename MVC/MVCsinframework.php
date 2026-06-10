<?php

// =====================
// MODEL
// =====================

class TaskModel {

    private array $tasks = [

        [
            'id' => 1,
            'title' => 'Estudiar PHP',
            'done' => false
        ],

        [
            'id' => 2,
            'title' => 'Hacer ejercicio',
            'done' => true
        ]

    ];

    public function all(): array {

        return $this->tasks;
    }

    public function create(array $data): void {

        $this->tasks[] = $data;
    }

    public function update(int $id, array $data): void {

        foreach ($this->tasks as &$task) {

            if ($task['id'] == $id) {

                $task = array_merge(
                    $task,
                    $data
                );
            }
        }
    }

    public function delete(int $id): void {

        foreach ($this->tasks as $key => $task) {

            if ($task['id'] == $id) {

                unset($this->tasks[$key]);
            }
        }
    }
}


// =====================
// VIEW
// =====================

class TaskView {

    public function renderList(
        array $tasks
    ): string {

        $html = "<h2>Tareas</h2><ul>";

        foreach ($tasks as $task) {

            $estado = $task['done']
                ? "✓"
                : "✗";

            $html .=
                "<li>$estado {$task['title']}</li>";
        }

        return $html . "</ul>";
    }


    public function renderForm(): string {

        return "
            <h2>Formulario</h2>

            <form>
                Título:
                <input type='text'>
                <button>Guardar</button>
            </form>
        ";
    }
}


// =====================
// CONTROLLER
// =====================

class TaskController {

    private TaskModel $model;
    private TaskView $view;

    public function __construct() {

        $this->model = new TaskModel();
        $this->view = new TaskView();
    }


    public function index(): string {

        return $this->view->renderList(
            $this->model->all()
        );
    }


    public function store(
        array $data
    ): void {

        if (empty($data['title'])) {

            throw new Exception(
                "El título no puede estar vacío"
            );
        }

        $this->model->create($data);
    }


    public function update(
        int $id,
        array $data
    ): void {

        $this->model->update(
            $id,
            $data
        );
    }


    public function destroy(
        int $id
    ): void {

        $this->model->delete(
            $id
        );
    }
}


// =====================
// PRUEBA
// =====================

$controller = new TaskController();

echo $controller->index();

echo "<hr>";

echo (new TaskView())->renderForm();

?>