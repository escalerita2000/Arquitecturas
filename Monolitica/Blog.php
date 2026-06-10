<?php

class BlogApp {
    private PDO $db;

    public function __construct() {
        $this->db = new PDO(
            'mysql:host=localhost;dbname=blog',
            'user',
            'pass'
        );
    }

    // UI: renderiza HTML
    public function render($posts): void {
        foreach ($posts as $post) {
            echo "<h2>{$post['title']}</h2>";
            echo "<p>{$post['body']}</p>";
        }
    }

    // Lógica de negocio
    public function getPublishedPosts(): array {
        $posts = $this->fetchFromDb();
        return array_filter(
            $posts,
            fn($p) => $p['status'] === 'published'
        );
    }

    // Crear publicación
    public function createPost(string $title, string $body): void {

        // Validaciones
        if (empty(trim($title))) {
            throw new Exception("El título no puede estar vacío.");
        }

        if (strlen($title) >= 100) {
            throw new Exception(
                "El título debe tener menos de 100 caracteres."
            );
        }

        $sql = "INSERT INTO posts (title, body)
                VALUES (:title, :body)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'title' => $title,
            'body' => $body
        ]);
    }

    // Eliminar publicación
    public function deletePost(int $id): void {

        $sql = "DELETE FROM posts
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);
    }

    // Acceso a datos
    private function fetchFromDb(): array {
        return $this->db
            ->query("SELECT * FROM posts")
            ->fetchAll();
    }
}


// Uso

$app = new BlogApp();

$app->createPost(
    "Mi primer post",
    "Contenido del artículo"
);

$app->deletePost(3);

$app->render(
    $app->getPublishedPosts()
);

?>