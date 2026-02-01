<?php 
 
namespace TaskFlow; 
 
use PDO; 
 
class TaskRepository 
{ 
    protected PDO $pdo; 
 
    public function __construct(PDO $pdo) { 
        $this->pdo = $pdo; 
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS  
            tasks( 
                id INTEGER PRIMARY KEY AUTOINCREMENT, 
                title TEXT NO NULL, 
                is_completed INTEGER DEFAULT 0 
            ) 
        "); 
    } 
     
    public function save(Task $task): void 
    { 
        $stmt = $this->pdo->prepare("INSERT INTO tasks (title, is_completed) 
            VALUES (:title, :is_completed)");
        $stmt->execute([
            ':title' => $task->getTitle(),
            ':is_completed' => $task->isCompleted() ? 1 : 0
        ]);
    } 
 
    public function getAll(): array  
    { 
        $stmt = $this->pdo->query("SELECT * FROM tasks");
        $tasksData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $tasks = [];
        foreach ($tasksData as $data) {
            $task = new Task($data['title']);
            if ($data['is_completed']) {
                $task->complete();
            }
            $tasks[] = $task;
        }
        return $tasks;
    } 
} 
