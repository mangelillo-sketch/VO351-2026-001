import type { Task } from '../types/task.ts'

interface TaskItemProps {
    task: Task;
    onToggle: (id: number) => void;
    onDelete: (id: number) => void;
}

function TaskItem ({ task, onToggle, onDelete}: TaskItemProps) {
    return (
        <div>
            <h2 style={{ textDecoration: task.completato ? 'line-through' : 'none'}}>{ task.testo }</h2>
            <p>{ task.priorita }</p>
            <button onClick={() => onToggle(task.id)}>Completa</button>
            <button onClick={() => onDelete(task.id)}>Elimina</button>
        </div>
    )
}

export default TaskItem