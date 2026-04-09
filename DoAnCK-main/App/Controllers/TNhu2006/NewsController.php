<?php
require_once __DIR__ . '/../Models/News.php';
require_once __DIR__ . '/../Models/Comment.php';
require_once __DIR__ . '/../Config/database.php';

class NewsController {
    private $newsModel;
    private $commentModel;
    
    public function __construct() {
        $db = Database::getInstance()->getConnection();
        // Chuyển PDO sang mysqli cho Comment và News Model
        $mysqli = $this->convertPdoToMysqli();
        $this->newsModel = new News($mysqli);
        $this->commentModel = new Comment($mysqli);
    }
    
    /**
     * Hiển thị danh sách bài báo điện ảnh
     */
    public function index() {
        // Lấy danh sách bài báo
        $result = $this->newsModel->getAll();
        $newsList = [];
        while ($row = $result->fetch_assoc()) {
            $newsList[] = $row;
        }
        
        include_once __DIR__ . '/../Views/news/index.php';
    }
    
    /**
     * Hiển thị chi tiết bài báo theo ID
     * @param int $news_id
     */
    public function showDetail($news_id) {
        // Lấy thông tin bài báo
        $news = $this->getNewsById($news_id);
        
        if (!$news) {
            die('Bài báo không tồn tại');
        }
        
        // Lấy bình luận của bài báo
        $this->commentModel->setNews($news_id);
        $commentResult = $this->commentModel->getCommentsByNews();
        
        $comments = [];
        while ($row = $commentResult->fetch_assoc()) {
            $comments[] = $row;
        }
        
        include_once __DIR__ . '/../Views/news/detail.php';
    }
    
    /**
     * Lấy bài báo theo ID
     */
    private function getNewsById($news_id) {
        try {
            $conn = Database::getInstance()->getConnection();
            $sql = "SELECT * FROM tbl_new WHERE New_ID = :news_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':news_id', $news_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }
    
    /**
     * Chuyển đổi PDO connection sang mysqli (tạm thời)
     */
    private function convertPdoToMysqli() {
        $config = require __DIR__ . '/../../Config/config.php';
        $mysqli = new mysqli(
            $config['db']['host'],
            $config['db']['user'],
            $config['db']['pass'],
            $config['db']['name']
        );
        
        if ($mysqli->connect_error) {
            die("Kết nối MySQLi thất bại: " . $mysqli->connect_error);
        }
        
        return $mysqli;
    }
}
