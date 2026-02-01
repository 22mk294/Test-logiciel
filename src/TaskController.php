<?php 
 
namespace TaskFlow; 
 
class TaskController 
{ 
    protected TaskRepository $taskRepository; 
 
    public function __construct(TaskRepository $taskRepository) { 
        $this->taskRepository = $taskRepository; 
    } 
 
    public function index(): array 
    { 
        $tasks = $this->taskRepository->getAll();
        return [
            'status' => 200,
            'data' => $this->taskRepository->getAll()
        ];
    } 
 
    public function store(array $requestData): array 
    { 
        try {
            $task = new Task($requestData['title'] ?? null);
            $this->taskRepository->save($task);
            return [
                'status' => 201,
                'title' => $task->getTitle(),
                'is_completed' => $task->isCompleted()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 422,
                'title' => $e->getMessage()
            ];
        }    
    } 
} 
