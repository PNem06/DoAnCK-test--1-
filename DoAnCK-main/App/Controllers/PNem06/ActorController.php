<?php
require_once __DIR__ . '/../../Models/PNem06/Actor.php';

class ActorController {
    private $actorModel;
    
    public function __construct() {  // ✅ CHỈ 1 CONSTRUCTOR - KHÔNG CẦN $db
        $this->actorModel = new Actor();  // Actor tự connect DB
    }
    
    public function index($page = 1) {
        $limit = 6;
        $offset = ($page - 1) * $limit;
        
        $actors = $this->actorModel->getActorsPaginated($offset, $limit);
        $totalActors = $this->actorModel->getTotalActors();
        $totalPages = ceil($totalActors / $limit);
        
        $GLOBALS['actors'] = $actors;
        $GLOBALS['actorModel'] = $this->actorModel;
        $GLOBALS['totalPages'] = $totalPages;
        $GLOBALS['currentPage'] = $page;
        $GLOBALS['pageTitle'] = 'Danh sách diễn viên';
        
        include __DIR__ . '/../../Views/member/actor/list.php';
    }
    
    public function showProfile($actor_id) {
        $actor = $this->getActorById($actor_id);
        
        if (!$actor) {
            $_SESSION['error'] = 'Diễn viên không tồn tại!';
            header('Location: index.php?controller=actor');
            exit;
        }
        
        $movies = $this->actorModel->getMoviesByActor($actor_id);
        
        $GLOBALS['actor'] = $actor;
        $GLOBALS['movies'] = $movies;
        $GLOBALS['pageTitle'] = $actor->Actor_Name;
        
        include __DIR__ . '/../../Views/member/actor/profile.php';
    }
    
    private function getActorById($actor_id) {
        try {
            $conn = Database::getInstance()->getConnection();
            $sql = "SELECT * FROM tbl_actor WHERE Actor_ID = :actor_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':actor_id', $actor_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }
}
?>